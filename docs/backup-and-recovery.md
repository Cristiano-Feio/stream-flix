# Backup and Recovery Plan — StreamFlix

## What is this about?

StreamFlix keeps all its important information in one database: user accounts, profiles, subscriptions, watch history and watchlists. If that database breaks, gets deleted by mistake, or the server dies, that information is gone, unless we have a copy.

This plan explains **how we make copies (backups)** and **how we get the data back (recovery)** when something goes wrong.

---

## 1. What do we back up?

| What | Why it matters | How it is protected |
| --- | --- | --- |
| **The database** (users, profiles, subscriptions, watch history, watchlists) | This exists nowhere else. Losing it means losing our customers' data. | Copied automatically every night and every 15 minutes (see section 3). |
| **Login keys** (the files the API uses to sign logins) | Without them, nobody can log in. | Stored safely in a password manager (vault). |
| **Passwords and settings** (database password, TMDB key) | Needed to set the system up again. | Stored in the same password manager. |
| **The program code** | Needed to run the app. | Already safe in GitHub. No extra backup needed. |
| **Movie ratings from TMDB** | Not ours: TMDB keeps them. | Not backed up. We can fetch them again at any time. |

---

## 2. Our promises

- **We never lose more than 15 minutes of data.** If something goes wrong at 14:30, everything up to at least 14:15 can be brought back.
- **The site is back online within 1 hour** after a serious problem.

---

## 3. When are backups made?

| Backup | When | How long we keep it |
| --- | --- | --- |
| **Full copy** of the whole database | Every night at 02:00, when few people are watching | 7 days of daily copies, 4 weekly copies, 12 monthly copies |
| **Small update copy** (only what changed) | Every 15 minutes | 8 days |
| **Safety copy before changes** | Every time a developer changes the database structure | Until the change has worked for 7 days |

**How the two types work together:** the nightly full copy is like a photo of the whole database. The 15‑minute copies are like a diary of every change made after that photo. To recover, we take the last photo and replay the diary up to the moment we want.

The backups run while the site stays online. Users notice nothing.

---

## 4. Where are the backups kept?

We follow the **3‑2‑1 rule**:

- **3 copies** of the data: the live database plus two backups.
- **2 different places to store them**: a backup disk on the server, and cloud storage.
- **1 copy in another location** (the cloud copy), so a fire, theft or broken server does not destroy everything.

The cloud copy is **locked**: nobody, not even an administrator or a virus, can change or delete it until its keep‑period is over.

---

## 5. Keeping backups safe

Backups contain personal data (emails, dates of birth), so:

- **They are encrypted** (scrambled) before they leave the server. Without the key they are unreadable.
- **The key is kept in the password manager**, never next to the backups.
- **Only administrators** can reach the backups, and every access is logged.
- The backup process uses its **own read‑only account**: it can copy data but can never change or delete it.
- **Privacy (GDPR):** if a customer asks us to delete their data, we write that down. If we ever restore an older backup, we delete that customer's data again before the site goes back online.

---

## 6. What do we do when something goes wrong?

### Situation A: the database is broken or gone

1. **Take the site offline** so nothing new is written while we repair.
2. **Pick the latest nightly copy** and check that the file is complete and not damaged.
3. **Load that copy** into the database.
4. **Replay the 15‑minute copies** made since that night, so we are up to date.
5. **Check that everything works** (section 7).
6. **Put the site back online.**

### Situation B: someone deleted or changed data by mistake

Example: at 14:32 someone accidentally deletes all watchlists.

1. Find out **exactly when** the mistake happened (14:32).
2. Load the **last nightly copy** from before that time.
3. Replay the 15‑minute copies **up to 14:31**, one minute before the mistake.
4. Check, and put the site back online.

The result: everything is back the way it was just before the mistake.

### Situation C: only a small piece of data is needed back

Example: one customer's profile was deleted.

1. Load the backup into a **separate, temporary database** (the live site keeps running).
2. Copy just that one profile back into the live database.
3. Delete the temporary database.

### Situation D: the whole server is lost

1. Set up a new server.
2. Download the code from GitHub.
3. Put the passwords and login keys back from the password manager.
4. Follow Situation A using the cloud copy.

---

## 7. Checks after every recovery

Before the site goes back online, we check that:

- the database structure matches what the app expects;
- the number of users, profiles and subscriptions looks right compared to before;
- the database reports no errors;
- we can log in with a test account, see profiles, open the watchlist and open a movie page (including its TMDB rating).

---

## 8. Practising

A backup is only useful if recovery really works, so we practise:

| How often | Practice |
| --- | --- |
| Every month | Restore the newest backup onto a test server and time how long it takes (must stay under 1 hour). |
| Every 3 months | Practise Situation B: bring the data back to a chosen moment. |
| Every year | Practise Situation D: rebuild everything from nothing. |

Every backup also sends a message saying whether it worked. If a backup fails or does not run, the administrator is told the same day.

---

## 9. Who does what?

| Person | Job |
| --- | --- |
| **Database administrator** | Makes sure backups run, watches the messages, does the monthly practice. |
| **Developer** | Makes a safety copy before changing the database structure. |
| **Product owner** | Decides whether to go back in time (Situation B), because changes made after that moment are lost. |

---

## Appendix: technical commands (for the administrator)

Turn on the 15‑minute "diary" (binary logs) in `docker-compose.yml`, under the `db` service:

```yaml
command: --log-bin=/var/lib/mysql/binlog --binlog-format=ROW --server-id=1 --expire-logs-days=8
```

Nightly full copy:

```bash
docker exec DataBase mariadb-dump -u backup_usr -p"$BACKUP_PWD" \
  --single-transaction --routines --triggers --events --master-data=2 \
  streamflixDB | gzip > streamflixDB_$(date +%F).sql.gz
gpg --encrypt -r backup@streamflix streamflixDB_$(date +%F).sql.gz
```

Load a copy back (Situation A, step 3):

```bash
gpg -d streamflixDB_<date>.sql.gz.gpg | gunzip | docker exec -i DataBase mariadb -u root -p streamflixDB
```

Replay changes up to just before a mistake (Situation B, step 3):

```bash
mariadb-binlog --stop-datetime="2026-12-10 14:31:59" binlog.0000NN \
  | docker exec -i DataBase mariadb -u root -p streamflixDB
```
