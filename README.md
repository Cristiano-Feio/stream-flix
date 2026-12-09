# Streamflix

## Starting the project

The only thing you need is **Docker Desktop** (https://www.docker.com/products/docker-desktop). Make sure it is running.

```
git clone <repository-url>
cd streamflix
docker compose up --build
```

That's it. The first start takes a few minutes: Docker downloads the images, installs the PHP and Node packages, creates the login (JWT) keys, runs the migrations and loads the test data. Wait until the log shows `Starting Apache` and Vite's `Local: http://localhost:5173`.

| What | Where |
| --- | --- |
| Application (frontend) | http://localhost:5173 |
| API | http://localhost:8081/api |
| API documentation | http://localhost:8081/api/openapi.json |
| phpMyAdmin | http://localhost:8080 (user `SDB_usr`, password `SDB_secretpwd`) |
| Database for DataGrip / DBeaver | host `localhost`, port `3307`, database `streamflixDB`, user `SDB_usr`, password `SDB_secretpwd` |

### Project structure

| Folder | What is in it |
| --- | --- |
| `api/` | Symfony API: `src/Controller`, `src/Service`, `src/Repository`, `src/Entity`, `migrations/`, `tests/`, `database/seed.sql` |
| `frontend/` | React app: `src/pages`, `src/components`, `src/api`, `src/context` |
| `docs/` | Diagrams, ERD, backup plan and other documentation |
| `docker-compose.yml` | Starts database, API, frontend and phpMyAdmin |

### Test accounts

| Email | Password | Notes |
| --- | --- | --- |
| alice@streamflix.com | password123 | regular user |
| henry@streamflix.com | (any) | blocked account, login should be refused |

### Starting over with a clean database

```
docker compose down -v
docker compose up --build
```

`-v` removes the database volume, so the test data is loaded again on the next start.

### Assignment Testing Checklist

After completing the setup, test the following features to verify the assignment requirements:

#### 1. User Authentication

**Registration:**
- Register a new account with email, password, and date of birth
- Verify password requirements (minimum 12 characters, uppercase, number, special character)
- Check that email validation works correctly
- Verify that registration creates a default profile

**Login:**
- Login with existing test accounts (use email: alice@streamflix.com, password: password123)
- Verify that invalid credentials are rejected
- Check that login returns a JWT token
- Test that blocked accounts cannot login (henry@streamflix.com is blocked in test data)

**Email Verification:**
- Test email verification flow (if implemented)
- Verify that unverified accounts have limited access

**Password Recovery:**
- Test password recovery request
- Verify password reset functionality

#### 2. Profile Management

**Profile Selection:**
- After login, verify profile selection screen appears
- Select a profile and verify navigation to home page
- Test switching between profiles

**Profile Creation:**
- Create a new profile from account settings
- Set profile name and age category
- Verify profile password protection (if implemented)

**Profile Management:**
- Edit existing profile details
- Delete profiles (verify you cannot delete the last profile)
- Verify profiles are associated with the correct account

#### 3. Content Browsing

**Home Page:**
- Verify home page displays content rows
- Check that content is organized by categories
- Test navigation between different sections

**Movies Page:**
- Browse all movies
- Verify movie listings display correctly
- Test filtering and sorting (if implemented)

**TV Shows Page:**
- Browse all TV shows
- Verify TV show listings display correctly
- Test filtering and sorting (if implemented)

**New and Popular Page:**
- Verify new releases are displayed
- Check popular content section
- Test content recommendations

**Title Details:**
- Click on a title to view details
- Verify title information displays (description, cast, ratings, etc.)
- Check external ratings integration (IMDB, Rotten Tomatoes)
- Verify genre information
- Test episode listing for TV shows

#### 4. Watchlist Functionality

**Adding to Watchlist:**
- Add titles to watchlist
- Verify titles appear in "My List" page
- Test adding both movies and TV shows

**Removing from Watchlist:**
- Remove titles from watchlist
- Verify titles are removed from "My List"
- Test removal from both detail page and list page

**My List Page:**
- Navigate to "My List" page
- Verify all saved titles are displayed
- Test that watchlist is profile-specific

#### 5. Watch History

**Tracking Viewing:**
- Play or mark a title as watched
- Verify it appears in watch history
- Check that progress is saved for TV show episodes

**Watch History Display:**
- View watch history for current profile
- Verify history shows correct titles and timestamps
- Test that history is profile-specific

#### 6. Subscriptions

**Subscription Types:**
- View available subscription plans (Basic, Standard, Premium)
- Verify pricing information is correct
- Check subscription features

**Subscription Management:**
- Create a subscription for an account
- Verify subscription status
- Test subscription renewal and cancellation

#### 7. Account Settings

**Account Information:**
- View account details
- Update account information
- Change email address (if implemented)
- Change password

**Account Security:**
- Verify account verification status
- Test account blocking functionality
- Check password change requirements

#### 8. Additional Features

**Genres:**
- Browse titles by genre
- Verify genre filtering works
- Check genre pages display correctly

**Invitations:**
- Send invitations to other users
- Accept invitations
- Verify invitation system works

**Search Functionality:**
- Test search for titles
- Verify search results are accurate
- Check search filters (if implemented)

**Age Restrictions:**
- Test that age-appropriate content is shown based on profile age category
- Verify kids profiles only show appropriate content
- Check that adult content is restricted for younger profiles

#### 9. API Testing

**API Endpoints:**
- Test authentication endpoints (register, login)
- Verify profile endpoints work correctly
- Test title endpoints return proper data
- Check watchlist and watch history endpoints
- Verify subscription endpoints
- Test error handling (404, 401, 400 responses)

**API Documentation:**
- Access OpenAPI documentation at http://localhost:8081/api/openapi.json
- Verify all endpoints are documented
- Test endpoints using the API documentation

#### 10. Database Verification

**Using phpMyAdmin:**
- Login to phpMyAdmin at http://localhost:8080
- Username: SDB_usr
- Password: SDB_secretpwd
- Verify test data is loaded correctly
- Check that user actions create proper database records
- Verify relationships between tables are maintained

**Test Accounts:**
The following test accounts are available in the seed data:
- alice@streamflix.com (password: password123) - Verified, 3 profiles
- bob@streamflix.com (password: password123) - Verified, 2 profiles
- charlie@streamflix.com (password: password123) - Verified, 2 profiles
- diana@streamflix.com (password: password123) - Verified, 2 profiles
- eve@streamflix.com (password: password123) - Unverified, 1 profile
- frank@streamflix.com (password: password123) - Verified, 2 profiles
- grace@streamflix.com (password: password123) - Verified, 2 profiles
- henry@streamflix.com (password: password123) - Verified but blocked, no profiles

#### 11. Error Handling and Edge Cases

**Error Scenarios:**
- Test invalid login credentials
- Try accessing protected routes without authentication
- Test with expired or invalid JWT tokens
- Verify proper error messages are displayed
- Test form validation errors

**Edge Cases:**
- Test with empty watchlist
- Verify behavior when no content is available
- Test profile switching during active session
- Check behavior when database connection fails
- Verify CORS handling for API requests

#### 12. User Interface and Experience

**Navigation:**
- Test all navigation links work correctly
- Verify breadcrumbs and back buttons
- Check responsive design on different screen sizes

**Forms:**
- Test all form submissions
- Verify form validation messages
- Check loading states and feedback

**Content Display:**
- Verify images load correctly
- Check that content cards display properly
- Test pagination (if implemented)
- Verify loading indicators work

### Quick Verification Script

You can run a quick verification script to check basic functionality:

```
./quick-test.sh
```

This script checks:
- Docker containers are running
- Database has seed data loaded
- API is responding
- Titles are available

### Test Data Summary

The seed data includes:
- 8 user accounts (7 verified, 1 unverified, 1 blocked)
- 14 user profiles across all accounts
- 3 subscription types (Basic, Standard, Premium)
- 10 genres
- 3 age categories (Kids, Teens, Adults)
- 25 titles (movies and TV shows)
- Sample watchlists and watch history

### Stopping the Services

When you are done testing:

1. Stop the frontend server by pressing `Ctrl+C` in the terminal where it's running
2. Stop the Docker containers by running (from the project root):

```
docker-compose down
```

To also remove the database data (start fresh next time):

```
docker-compose down -v
```

### Troubleshooting

**Docker containers won't start:**
- Make sure Docker Desktop is running
- Check if ports 3306, 8080, or 8081 are already in use by other applications
- Try restarting Docker Desktop

**Frontend won't start:**
- Make sure you ran `npm install` in the frontend directory
- Check that Node.js is installed correctly by running `node --version`

**API errors:**
- Make sure you generated the JWT keys (Step 4)
- Check container logs: `docker-compose logs PHP`
- Verify the database is running: `docker-compose ps`

**Database connection issues:**
- Wait a bit longer for the database container to fully start
- Check database logs: `docker-compose logs db`

### Additional Notes

- The database password and credentials are set in the docker-compose.yml file
- The API uses port 8081 to avoid conflicts with other services
- All database migrations run automatically when the PHP container starts
- Test data is loaded automatically if the database is empty
