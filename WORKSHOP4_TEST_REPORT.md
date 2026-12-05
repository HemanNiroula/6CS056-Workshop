# 6CS056 Workshop 4 test report

## Project overview

The Training Institute Laravel application manages courses and students. Workshop 4 adds session-based authentication and course ownership. Signed-in users share the student directory.

Workshop 4 starts from commit 47af5b9 on Workshop2 in HemanNiroula/6CS056-Workshop. The transfer retains its Blade components, Course and Student CRUD behavior, validation limits, and Composer lockfile. Laravel Boost was already part of Workshop2.

## Implementation

- Guests can register and log in. Registration validates input and hashes the submitted text before storing it in the User model. This also protects passwords that resemble an encoded bcrypt hash. The application assigns the default `user` role. The database also defaults to `user`.
- Successful registration and login replace the session ID. Logout is a CSRF-protected POST that invalidates the old session and rotates the CSRF token.
- Authentication middleware protects every Course and Student route. The public landing page links to registration and login for guests and the course list for signed-in users.
- The course foreign key requires an owner. Course creation uses the signed-in user's relationship. Course validation accepts course fields and excludes ownership fields.
- Regular users see their own courses. The `manage-course` Gate allows the owner or an administrator to view, edit, update, or delete an existing course. Access denied by the Gate returns HTTP 403.
- The administrator seeder identifies the account by email and runs in local and testing environments. Repeated seeding keeps one administrator account.

## Verification

`php artisan test` ran on Laravel 13.44.1 with an isolated in-memory SQLite database. **24 tests passed with 263 assertions**, including all 12 mandatory cases, the existing CRUD tests, and a regression test for hash-shaped passwords.

All seven migrations ran on the separate local database at database/workshop4.sqlite. The administrator seeded successfully on both runs, application caches cleared, and the route listing showed the expected middleware. Composer reported no known advisories for the existing lockfile. The existing database and its data were preserved. The ownership migration stops with a clear message if an older database has courses without an ownership mapping.

All twelve screenshots were regenerated from this repository. Eight show the running local application in Edge and four show the output of individually filtered PHPUnit runs. The PHPUnit images omit raw session IDs, password hashes, and credentials. TC06 shows the login page after a guest requests Courses. TC07 shows the logout confirmation, and the browser run separately confirmed that a subsequent request to Students returned to Login.

| Case | Objective | Procedure | Expected result | Actual observed result | Status | Screenshot |
| --- | --- | --- | --- | --- | --- | --- |
| TC01 | Register successfully | Submit valid registration details and visit Courses. | Laravel creates the account, signs the user in, and redirects to Courses. | The account was created. Courses displayed the registration confirmation and authenticated navigation. | Pass | [Browser](evidence/TC01-successful-registration.png) |
| TC02 | Reject invalid registration | Submit missing or malformed fields, a duplicate email, mismatched passwords, and passwords outside bcrypt input limits. | Each invalid request reports field errors and creates no account. | All requests returned validation errors. The user count stayed at one. Edge displayed the duplicate and mismatch errors together. | Pass | [Browser](evidence/TC02-registration-validation.png) |
| TC03 | Prevent assignment of the admin role | Include `role=admin` in an otherwise valid registration and inspect the stored user's role. | Both the active user and database row have role `user`. | Both role assertions passed. | Pass | [PHPUnit](evidence/TC03-default-role.png) |
| TC04 | Accept valid credentials | Open Students as a guest, then log in with valid credentials. | The account is authenticated and redirected to the intended page. | The test redirected to Students and authenticated the expected user. The browser run also verified the default Courses destination. | Pass | [Browser](evidence/TC04-successful-login.png) |
| TC05 | Reject invalid credentials consistently | Submit a wrong password for an existing account and for an unknown email. | Both attempts show the same generic error and leave the visitor signed out. | The error matched for both attempts. The password was absent from flashed input. | Pass | [Browser](evidence/TC05-invalid-login.png) |
| TC06 | Protect Course and Student routes | As a guest, request every resource action for both resources and POST to Logout. | Each protected request redirects to Login. The landing page is public. | All routes redirected as expected and the landing page returned HTTP 200. Edge redirected when opening Courses. | Pass | [Browser](evidence/TC06-protected-routes.png) |
| TC07 | End the session on logout | Sign in, POST to Logout, and request Courses and Students again. | The user becomes a guest, session state is removed, and protected routes redirect. | The old session marker cleared, the session ID and CSRF token changed, GET Logout returned HTTP 405, and both resource lists redirected. | Pass | [Browser](evidence/TC07-logout.png) |
| TC08 | Rotate the session ID at login | Capture the guest ID in memory, submit valid credentials, and compare it with the signed-in session ID. | The IDs differ. | The session ID and CSRF token changed, and the existing session marker survived. The test prints neither identifier. | Pass | [PHPUnit](evidence/TC08-session-regeneration.png) |
| TC09 | Store a password hash | Register a user, compare the stored password with the submitted password, and call `Hash::check`. | The stored password differs from the input and verifies using the hasher. | Both assertions passed. | Pass | [PHPUnit](evidence/TC09-password-hashing.png) |
| TC10 | Isolate courses by owner | Sign in as a second user and try to list, view, edit, update, and delete the first user's course. | The list omits the foreign course. Each direct operation returns HTTP 403. | The regular user could not see Big Data in the list. All four direct operations returned HTTP 403, and the row retained its owner and name. | Pass | [Browser](evidence/TC10-owner-isolation.png) |
| TC11 | Allow admins to manage all courses | Seed twice, sign in as admin, list courses from two owners, then view, edit, update, delete, and create courses. | One seeded administrator can perform those actions across owners. | The seeder produced one administrator. The browser list showed Big Data and Web Development from different owners, and the automated test verified all management operations. | Pass | [Browser](evidence/TC11-admin-access.png) |
| TC12 | Assign ownership from the session | Submit a valid course creation request with another user's ID in `user_id`. | The course belongs to the signed-in user. | The row and Eloquent relationship both pointed to the signed-in user. | Pass | [PHPUnit](evidence/TC12-correct-owner-id.png) |

## Demonstration data

The local Workshop 4 database includes Big Data, AFSD, Cyber Security, Artificial Intelligence, Software Engineering, Database Management, and Web Development. Courses have durations from 8 to 12 weeks, fees from 260 to 450, and a mix of difficulty levels and statuses. The shared student list includes Aisha Khan and Oliver Bennett with fictional example addresses. The screenshot run used a separate Workshop 4 database with fictional accounts so it could exercise registration from a clean state.

## Run locally

Run the application from the project root in WSL using the separate Workshop 4 database.

```sh
APP_ENV=local DB_CONNECTION=sqlite DB_DATABASE="$PWD/database/workshop4.sqlite" DB_URL= php artisan serve
```

On a new checkout, install Composer dependencies, set up the local application environment from the example, and generate an application key. Create an empty database/workshop4.sqlite and run the same environment-prefixed command with php artisan migrate --seed in place of php artisan serve. Use the administrator credentials supplied in the workshop brief.

Run the complete suite with `php artisan test`. To reproduce a single case, use `php artisan test --filter=test_tc08` and substitute the relevant case number.
