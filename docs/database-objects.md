# StreamFlix: database objects and their justification

This document describes the database objects added on top of the StreamFlix tables, and explains why each one exists and why it is built the way it is.

| Object | Where |
| --- | --- |
| Views, triggers, stored procedure, discount columns | `api/database/migrations/Version20261210000000.php` |
| Roles, rights and example employee accounts | `api/database/roles.sql` |

Both run automatically on `docker compose up`. The migration runs when the API container starts. `roles.sql` runs afterwards through the one-off `db-init` service.

---

## 1. Roles and rights (least privilege)

### The principle

Every employee gets the **smallest set of rights needed for their job, and nothing more**. That limits the damage from a mistake, a curious employee or a stolen password, and it keeps personal and financial data visible only to people who need it (GDPR: data minimisation and purpose limitation).

These rules apply to all three roles:

1. **No role has any right on a base table.** Employees never touch `user_account`, `subscription` or the other tables directly. Each role works only through views, and the senior role also through one stored procedure.
2. **Views and the procedure use `SQL SECURITY DEFINER`.** They run with their creator's rights on the tables, not the employee's. An employee who may read `vw_junior_accounts` still cannot read `user_account`, and so never sees `password_hash` or `roles`.
3. **The roles build on each other.** `streamflix_senior` contains `streamflix_mid`, which contains `streamflix_junior`. Each right is granted in exactly one place, and a higher level never has fewer rights than a lower one.
4. **Writes are kept to the bare minimum.** In the whole design there are only two write rights:
   - mid-level: `UPDATE (is_blocked)` on one view, for that one column only;
   - senior: `EXECUTE` on one procedure.
5. **Employees log in with a database role, not with the application user.** The API user `SDB_usr` keeps full rights on its own database, because Doctrine needs them for migrations. It never gets `CREATE USER` or any other global right, so roles and users are created by root.

### Rights per role

| Right | Junior | Mid-level | Senior |
| --- | :---: | :---: | :---: |
| `SELECT vw_junior_accounts` (account status, number of profiles, has a subscription yes/no) | ✅ | ✅ | ✅ |
| `SELECT vw_junior_catalogue` (titles and genres) | ✅ | ✅ | ✅ |
| `SELECT vw_mid_account_status` | ❌ | ✅ | ✅ |
| `UPDATE (is_blocked)` on `vw_mid_account_status` (block or unblock an account) | ❌ | ✅ | ✅ |
| `SELECT vw_mid_profiles`, `vw_mid_watch_activity`, `vw_mid_watchlist` | ❌ | ✅ | ✅ |
| `SELECT vw_mid_subscriptions` (plan name and dates, **no price**) | ❌ | ✅ | ✅ |
| `SELECT vw_mid_invitations` (who invited whom, status, **no discount**) | ❌ | ✅ | ✅ |
| `SELECT vw_senior_subscription_finance` (price, discount, amount to pay) | ❌ | ❌ | ✅ |
| `SELECT vw_senior_invitation_discounts` | ❌ | ❌ | ✅ |
| `SELECT vw_senior_revenue_per_plan` | ❌ | ❌ | ✅ |
| `EXECUTE sp_activate_invitation_discount` | ❌ | ❌ | ✅ |
| Any right on a base table | ❌ | ❌ | ❌ |

### Why each level gets what it gets

**Junior (first-line helpdesk).** Answers simple questions such as "is my account blocked?", "is my email verified?", "do I have a subscription?" and "do you have this film?". That needs a lookup by email plus a few yes/no fields. The role is read-only. A junior sees no viewing history (personal behaviour), no profile details and no money. They do not even see the plan name: "has an active subscription" is enough to help a customer.

**Mid-level (second-line support).** Solves real problems: a title that won't play, a watch list that looks wrong, an invitation that didn't arrive, an account that has to be blocked. That needs profiles, viewing activity, watch lists, subscription dates and invitations. **There is no financial data**: no view a mid-level employee can read has a price, discount percentage or discount date. Subscriptions are shown by plan name and dates; the price stays in `subscription_type.fixed_price`, which these views leave out. Invitations are shown without `discount_valid_until`, because that date is part of the discount. The one write right is blocking or unblocking an account (`is_blocked`), because second-line support has to be able to stop abuse straight away. MariaDB's column-level grant blocks every other column: an attempt to change `email` through the same view fails with `UPDATE command denied ... for column 'email'`.

**Senior (team lead / finance).** Handles complaints about invoices, checks discounts and needs revenue figures, so this role gets the financial views. A senior can also activate an invitation discount by hand, for example when the customer flow failed. This happens **only through the stored procedure**, so all business rules still apply (see section 4). Even a senior cannot run `UPDATE user_account SET discount_percentage = 50`: they have no right on the table.

### Example accounts (development only)

| User | Password | Role |
| --- | --- | --- |
| `emp_junior` | `Junior_pwd1` | `streamflix_junior` |
| `emp_mid` | `Mid_pwd1` | `streamflix_mid` |
| `emp_senior` | `Senior_pwd1` | `streamflix_senior` |

The role is set as the **default role**, so it is active right after login. In production every employee gets a personal account, so actions can be traced back to a person; these three exist only for testing.

---

## 2. Views

### Why views?

- **Security.** A view is the unit of access: it exposes chosen columns and rows of one or more tables, and the employee gets rights on the view only. Sensitive columns (`password_hash`, `roles`, prices, discounts) are simply absent.
- **One definition of a business concept.** For example, "active subscription" means `expires_at > NOW()`. The views define such rules once, so employees don't each write their own slightly different query.
- **Simplicity.** Employees get ready-made joins (watch activity already shows the title name and account id), so fewer mistakes are made.
- **Independence from the tables.** If a table changes, only the view has to change, not every employee's query or report.

### The views

| View | Level | Contents | Why |
| --- | --- | --- | --- |
| `vw_junior_accounts` | junior | id, email, verified, blocked, member since, number of profiles, has active subscription | Look up a customer and answer status questions. The email is needed to find the customer. |
| `vw_junior_catalogue` | junior | title, type, minimum age, genre | Answer "do you have X?" and age-rating questions. |
| `vw_mid_account_status` | mid | id, email, verified, blocked | **Updatable** (one table, no joins or aggregates, `ALGORITHM = MERGE`), so blocking works through the view. Combined with the column grant, only `is_blocked` can change. |
| `vw_mid_profiles` | mid | profile name, account, age category | Support on profiles. `password_hash` (profile PIN) and image are left out. |
| `vw_mid_watch_activity` | mid | what was watched, when, how far, finished or not | Investigate playback and "continue watching" problems. |
| `vw_mid_watchlist` | mid | watch list per profile with title names | Investigate watch list complaints (for example "the title disappeared": see section 3). |
| `vw_mid_subscriptions` | mid | plan, start, end, active | Subscription questions **without price**. |
| `vw_mid_invitations` | mid | inviter, invitee, status | Invitation questions **without discount**. |
| `vw_senior_subscription_finance` | senior | list price, active discount, amount to pay | Invoice and discount complaints. The amount to pay is calculated in one place. |
| `vw_senior_invitation_discounts` | senior | invitation with the discount of both accounts | Check that both accounts got the discount. |
| `vw_senior_revenue_per_plan` | senior | active subscriptions, gross revenue, discount given, net revenue per plan | Management figures. Built on `vw_senior_subscription_finance`, so "amount to pay" is never calculated twice. |

---

## 3. Trigger: remove a title from the watch list once it is fully watched

```
trg_watch_history_finished_update   AFTER UPDATE ON watch_history
trg_watch_history_finished_insert   AFTER INSERT ON watch_history
```

When a `watch_history` row becomes `is_finished = 1`, the trigger deletes that title from **that profile's** watch list. Other profiles, including profiles on the same account, keep their watch list.

### Why a trigger, and not application code?

- **The rule always holds, whoever writes the data.** Before, the PHP API did this in `WatchHistoryService`. Changes through phpMyAdmin, an import, a future mobile back-end or a second service would skip the rule. A trigger runs on every change to `watch_history`, whatever the source.
- **Same transaction.** The delete runs inside the same statement and transaction as the update to `watch_history`. Either both happen or neither does, so there is never a state where a title is finished but still on the list.
- **One place.** The PHP code was removed, so the rule now exists only in the trigger. Two copies could drift apart.

### Design choices

- **Two triggers (UPDATE and INSERT).** Progress usually arrives as an update (from 0 to 1), but a row can also be inserted as finished straight away, for example by an import or for a very short title. MariaDB needs a separate trigger per event.
- **`AFTER`, not `BEFORE`.** Only remove the title once the history row has really been written. If the write fails, the watch list stays as it was.
- **Only on the 0 → 1 transition (`OLD.is_finished = 0`).** A later update to a finished row, such as a corrected position, does not delete anything again. This matters if the user deliberately adds the title back to rewatch it.
- **No conflict with the trigger's own table.** MariaDB does not allow a trigger to change the table that fired it. This trigger changes `watchlist`, not `watch_history`, so that limit does not apply.

---

## 4. Stored procedure and transaction: activate the invitation discount for both accounts

```sql
CALL sp_activate_invitation_discount(p_invitation_id, p_invitee_account_id);
```

The business rule: when an invited person accepts an invitation, **both** the inviter and the invitee get 10% discount for 2 months.

The procedure performs these steps:

1. Locks the invitation row (`SELECT ... FOR UPDATE`).
2. Checks the rules. The invitation must exist, be `PENDING` and not be expired. The invitee must not be the inviter. Both accounts must exist. The account's email must match the invitation email. The invitee must not be blocked. If any check fails, `SIGNAL SQLSTATE '45000'` stops the procedure with a clear message.
3. Locks both account rows.
4. Sets the invitation to `ACCEPTED`, links the invitee and sets the end date of the discount.
5. Gives **both** accounts `discount_percentage = 10.00` until that date. An existing, longer discount from an earlier invitation is not shortened (`GREATEST(...)`).
6. `COMMIT`. On **any** error, the `EXIT HANDLER FOR SQLEXCEPTION` runs `ROLLBACK` and passes the error on with `RESIGNAL`.

The API calls this procedure in `InvitationService::acceptInvitation()`.

### Why a stored procedure?

- **All-or-nothing in one place.** Three rows in two tables must change together. In the procedure, the transaction, the checks and the writes form one unit that cannot be half executed. Any client gets the same behaviour: the API, a senior employee by hand, or a batch job.
- **Least privilege.** The senior role gets `EXECUTE` on the procedure, not `UPDATE` on `user_account` and `invitation`. A senior can give a discount only in the allowed way (10%, 2 months, both accounts, valid invitation), and cannot set an arbitrary percentage on an arbitrary account.
- **Rules close to the data.** The checks run inside the transaction on locked rows. A check in PHP and a write a few milliseconds later leave a gap in which another request can change the data.

### Why a transaction?

Without a transaction, a crash, lost connection or failed `UPDATE` halfway through can leave:

- the invitation `ACCEPTED`, but no discount for anyone (the customer was promised something they did not get); or
- the discount for one account but not the other (unfair, and a bug that is hard to find).

The transaction guarantees **atomicity**: all three changes are saved, or none are. It also gives **isolation** from other requests running at the same time, through the locks.

Because the procedure starts and commits its own transaction, it refuses to run when the caller already has one open (`@@in_transaction = 1`). In MariaDB, `START TRANSACTION` would silently commit the caller's open transaction, which would break the caller's own all-or-nothing guarantee.

### Chosen isolation level: `REPEATABLE READ`, with locking reads

The procedure sets `SET TRANSACTION ISOLATION LEVEL REPEATABLE READ` explicitly. It does not rely on the server default, so its behaviour does not change if someone changes the server setting.

**The danger is concurrency.** The invitee clicks "accept" twice, or on two devices at the same moment. Both requests read `status = 'PENDING'`, both pass the check, and both activate the discount. This is a *lost update*, or more precisely a *write skew*: a business rule is broken, even if the data looks valid.

**How it is prevented.** The invitation and both accounts are read with `SELECT ... FOR UPDATE`. That places an exclusive lock on those rows until `COMMIT` or `ROLLBACK`. The second request waits at the first `SELECT`, then reads the **committed** status `ACCEPTED`, and stops with "Invitation is no longer pending". Both accounts are locked in one statement, in primary-key order, so two calls can never lock them in opposite order and deadlock.

**Why `REPEATABLE READ` and not another level:**

| Level | Assessment |
| --- | --- |
| `READ UNCOMMITTED` | ❌ Allows *dirty reads*. A transaction could act on the `ACCEPTED` status of another transaction that is later rolled back. Not acceptable for money. |
| `READ COMMITTED` | ⚠️ Would also work here, because every important read is a locking read. But each statement takes a new snapshot, so two plain reads in the same procedure can see different data (*non-repeatable read*). That is a trap for anyone who later adds a non-locking check. |
| **`REPEATABLE READ`** ✅ | InnoDB's default and well tested. It gives a consistent snapshot for the whole transaction, so no non-repeatable reads, and InnoDB's *next-key locks* also prevent phantoms for locking reads. Combined with `FOR UPDATE` on exactly the rows the procedure changes, it gives full protection at the lowest cost. |
| `SERIALIZABLE` | ❌ Gives no extra protection here, because the procedure already locks exactly the rows it needs. It turns **every** plain `SELECT` into a locking read, so readers block writers across the whole application, and deadlocks become more likely. That costs throughput for no gain. |

**Conclusion:** `REPEATABLE READ` plus explicit `SELECT ... FOR UPDATE` on the three rows involved. This is the lowest isolation level that does not allow the double activation, and it locks no more than needed.

### Tested behaviour

| Scenario | Result |
| --- | --- |
| Valid invitation | Invitation `ACCEPTED`; inviter and invitee both 10% for 2 months |
| Two calls at the same moment for the same invitation | One succeeds; the other waits for the lock, then gets "Invitation is no longer pending" |
| Expired invitation, blocked invitee, wrong email, unknown invitation | Error message; nothing changed (rollback) |
| Called inside an already open transaction | Refused, so the caller's transaction is not silently committed |
| Called as `emp_mid` | `execute command denied` |

---

## 5. Changes to the tables

`user_account` gets two columns:

| Column | Type | Meaning |
| --- | --- | --- |
| `discount_percentage` | `DECIMAL(5,2) NOT NULL DEFAULT 0.00` | Discount percentage of the account |
| `discount_valid_until` | `DATETIME NULL` | Discount is active until this moment; `NULL` = never had a discount |

**Why:** before, no table stored a discount at all. The API worked it out each time from the invitation rows, with a hard-coded 10%. The rule "both accounts get the discount" can only be enforced in one transaction if the discount is actually stored for each account. `DECIMAL` and not `FLOAT`/`DOUBLE`, because money percentages must be exact. The Doctrine entity `UserAccount` has getters for both columns but no setters, because only the procedure writes them.
