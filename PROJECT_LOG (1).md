# PROJECT LOG: SorSU ProfRate

Last updated: 2026-10-21
Status tags: [confirmed] seen in code/screenshot/user report | [prompted] given, not confirmed applied | [planned] | [issue] | [decision]

## Resume here
- Current state: Laravel is the canonical app. Local MySQL is running, the real campus roster is seeded and grouped, and the directory page has search and filters. The legacy static pages now render the same roster offline.
- In progress: Every person shows the generic avatar placeholder until a real photo is uploaded. The source list names no security guards, so the four guard entries are still placeholders.
- Very next step: Upload real photos through the admin people form (`/admin/people`), and replace the placeholder guard names with the real guard roster. Re-run `php artisan profrate:export-directory` after every roster change so the static pages stay in sync.
- Validation: `php artisan migrate:status` shows all migrations ran; `php artisan test` passes: 15 tests, 59 assertions. Home page and legacy `main.html` verified in a browser: 48 people, 2 professor group sections, 5 filter chips, search and chips working.
- Focus: Swap placeholder photos and guard names for real ones; then ratings, comments, and the professor detail panel.
- Waiting on the user for: Real security guard names, and real photos for faculty and staff.

## Project snapshot
- Purpose: Campus rating website for SorSU Bulan Campus. Students rate and comment on professors, staffs/registrar and security guards. Planned: anonymous and public accounts, star ratings, insights, student board.
- Stack: Laravel, Blade, PHP, JavaScript, and local MySQL. Laravel session auth and API endpoints handle data access.
- Run it with: Start MySQL in XAMPP, then run `php artisan serve` from `profrate`. Use the Laravel URL (normally `http://localhost:8000`); do not open the root static HTML files or use `file://`.

### Files
| File | What it does |
| --- | --- |
| profrate/routes/web.php | Login, registration, password reset, Socialite callbacks, protected pages, profile, logout, and admin routes |
| profrate/routes/api.php | Local API route declarations (people endpoint currently registered through web routes for session auth) |
| profrate/public/images/placeholder-person.png | Generic avatar used for every person until a real photo is uploaded |
| profrate/app/Http/Controllers | Laravel auth, profile, directory, and admin behavior |
| profrate/database/migrations | MySQL schema for users, people, social accounts, password resets, sessions, cache, and jobs |
| profrate/database/seeders | Sample directory records and environment-configured admin seeder |
| profrate/resources/views | Canonical Blade login, home, About, Courses, and admin pages |
| profrate/public/script.js | Laravel form/API requests, terms modal, profile updates, directory rendering, and header interactions |
| profrate/public/style.css, theme.js, images/ | Styles, theme toggle, and app assets served by Laravel |
| index.html, main.html, about.html, courses.html | Legacy static copies; not the canonical app and should not be opened directly |
| data/people.json | Offline export of the directory for the static pages; regenerate with `php artisan profrate:export-directory` |

## Decisions
- 2026-10-12 [decision] Login page uses a bright SorSU gate photo, a frosted-glass card on the right, and a pill navbar top-left with the seal.
- 2026-10-13 [decision] HOME / ABOUT / COURSES (Contact renamed to Courses) do not appear on the login page. They appear only after login.
- 2026-10-13 [decision] Every hover is maroon (#800000). Orange is kept only for star ratings.
- 2026-10-13 [decision] Terms checkbox is required before any login. It lists rules to follow and risks of using the site.
- 2026-10-13 [decision] First page after login is a scrollable list of SorSU Bulan professors, with a staffs and security guards section on top. Profile at top-left, settings at top-right with the day/night toggle beside it.
- 2026-10-13 [decision] Clicking a professor card slides to the left and shows the full professor detail. Planned after the database.
- 2026-10-13 [decision] Google and Facebook login originally used Supabase Auth; superseded on 2026-10-15 by local Laravel/Socialite integration.
- 2026-10-13 [decision] Cloud database was originally Supabase (Postgres); superseded on 2026-10-15 by a local-first Laravel/MySQL setup.
- 2026-10-14 [decision] Terms of Service and Policies & Regulations must show different content.
- 2026-10-14 [decision] Focus on the front end first, backend later. (Superseded the same day by the next line.)
- 2026-10-14 [decision] Current focus is login and saving user data.
- 2026-10-14 [decision] Use a local database first, then consider moving to cloud.
- 2026-10-14 [decision] Owner (Mark Andrew C. Catamora) wants an admin login. Admin credentials live only in .env, never in this log or in prompts.
- Working style: user wants prompts to paste into another AI tool, communicates tersely, wants other programming languages (SQL, PHP, Python) included in prompts when a feature needs them.

## Change history (newest first)

### 2026-10-21, Neater directory layout
- [confirmed] Section titles now sit on white plates (`Staffs & Security Guards`, `Professors of SorSU Bulan Campus`) and the strip labels (`STAFFS / REGISTRAR`, `SECURITY GUARDS`) are white pills, so all headings stay readable over the campus photo.
- [confirmed] The directory toolbar is one compact white bar: a rounded search field and outlined filter chips, with the active chip in maroon. A `--control-border` variable was added so controls read clearly on white.
- [confirmed] Staff and guard cards are now full white rows (avatar on the left, text on the right) and names wrap to two lines instead of being cut off with an ellipsis. Strip columns widened to 225-265px.
- [confirmed] Group titles are pills that hug their text and carry a maroon count badge (for example `COMPUTER SCIENCE AND ICT 20`).
- [confirmed] Night mode was checked: the plates switch to a dark surface with light text.
- [confirmed] Root `style.css` and `script.js` re-synced with `profrate/public/`. The legacy `main.html` renders the same layout. `php artisan test` passes: 15 tests, 59 assertions.

### 2026-10-21, Grouping, search, offline static pages, readable name bars
- [confirmed] Added `people.group_label` (migration `2026_10_21_000001`) so every person carries a section: Computer Science and ICT, Math and General Education, Administration & Coordinators, Security Guards. The seeder sets it, `/api/people` returns it, and the admin people form has a Group field with suggestions.
- [confirmed] The professor grid is now split into group sections rendered by the browser. The staff and guard strips stay on top.
- [confirmed] Added a directory toolbar: a search box that matches name, role and group, plus filter chips (Everyone, Computer Science and ICT, Math and General Education, Administration & Coordinators, Security Guards). Empty groups and rows hide, and a "No one matches that search" notice appears. Verified in the browser.
- [confirmed] Name, role and star rows now sit on a solid white plate (`--name-bar-bg`) so the text is readable over the campus photo. Night mode uses a dark plate instead.
- [confirmed] The static pages at the project root now work without Laravel: `data/people.json` is written by `php artisan profrate:export-directory`, and the browser falls back to it when `/api/people` is unavailable. Verified with a local static server: 48 people, groups, chips and search all render.
- [confirmed] Root `script.js` and `style.css` are now in sync with `profrate/public/`, and `main.html` carries the same toolbar and group container.
- [confirmed] `php artisan test` passes: 15 tests, 59 assertions. New `DirectoryGroupingTest` covers the group label in the API, the group filter, the admin people page, and saving a group.
- [issue] The dev server was not running during the first review, so the roster change looked like it had not applied. Always confirm `php artisan serve` is up before checking the page.

### 2026-10-21, Real faculty roster with placeholder photos
- [confirmed] MySQL is running at `127.0.0.1:3306`; `php artisan migrate:status` shows all seven migrations ran.
- [confirmed] Replaced the invented sample records with the real roster from "SorSU Bulan Campus: Active Faculty and Staff" (compiled 2026-10-21): 29 professors (Computer Science and ICT, Math and General Education) and 15 staff (Administration, Other Colleges, and Coordinators). The seeder deletes the old sample names so only real people remain.
- [confirmed] Every seeded person points at `images/placeholder-person.png`, a generic gray avatar drawn to match the picture supplied by the owner. No real photos are stored.
- [confirmed] `/api/people` now returns `is_placeholder` so the browser can render the avatar uncropped in the wide professor cards (`object-fit: contain` on `.person-image.placeholder-image`).
- [confirmed] `script.js` fallback for missing images now points at the avatar instead of the campus logo. The legacy root `script.js` and `style.css` were updated to match.
- [issue] The source list names no security guards, so the four guard entries (Noel R. Fernandez, Danilo S. Perez, Arnel B. Torres, Joel M. Aquino) are still invented placeholders and must be replaced with the real roster.
- [issue] The list is partial per the source document. AY 2025-2026 hires are missing, and adviser roles from AY 2023-2024 may be outdated.
- [confirmed] `php artisan test` passes: 11 tests, 46 assertions. Home page verified in a browser with a temporary account that was deleted afterwards.

### 2026-10-15, Local database migration
- [confirmed] Removed Supabase browser client initialization and Supabase CDN/script references from the static HTML pages; deleted the root `supabase.js`.
- [confirmed] The canonical Laravel frontend uses session-based login/registration, profile update requests, and the local `/api/people` directory endpoint. Directory cards no longer silently fall back to hard-coded sample data.
- [confirmed] Updated the terms/policies copy to describe storage in the local MySQL database.
- [confirmed] Laravel route list is valid; `php artisan test` passes: 11 tests, 46 assertions.
- [issue] `php artisan migrate:status` could not connect to MySQL at `127.0.0.1:3306` (connection refused). Migrations have not been confirmed applied.
- [note] Root-level static HTML is legacy. Use Laravel Blade pages from `profrate` and run with `php artisan serve`.

### 2026-10-14, Session 1 (login and user data)
- [decision] User will try a local database before moving to cloud. Supabase project stays created but unused until then.
- [prompted] Laravel + local MySQL conversion prompt (#12): migrations for users, social_accounts, people; register, login, reset, Google/Facebook via Socialite, profile saving, /api/people, Blade views. Role cannot be mass-assigned.
- [prompted] SQL script for a `profiles` table: auto-created row on signup, RLS so users read and update only their own row, column-level grants so users cannot change their own role, updated_at trigger.
- [prompted] Front-end prompt to wire email sign up, login, password reset, profile loading and saving (display name, account type public/anonymous, terms acceptance time).
- [prompted] Supabase dashboard checklist: email provider and confirmation setting, redirect URLs for Live Server, Google then Facebook, test steps.
- [prompted] Admin login prompt (#13): seeded admin from .env, separate /admin/login, admin middleware, small dashboard (users list, people management). Social login must never sign into or link to an admin account.
- [issue] Owner posted an admin password in the chat. Advised to use a different, stronger one and to remove ADMIN_PASSWORD from .env after seeding.
- [confirmed] Screenshot (17:26): VS Code terminal reports php and composer not recognized. A `profrate` folder and a XAMPP installer file are inside the reyt project folder. The Copilot agent said it could not run Laravel commands because PHP and Composer were unavailable, so the generated Laravel files are untested and probably need `composer install`.
- [issue] PHP and Composer not on PATH. Stray XAMPP installer file should be moved out of the project folder.
- [confirmed] 18:17 screenshot: `php -v` works in a new terminal; `composer` still not recognized. The profrate/app folder now shows only Http/Middleware, Models and Providers. The Controllers and Console/Commands folders seen in the earlier 17:26 screenshot are gone, possibly because Copilot changes were undone. Verify before running anything.
- [resolved] Generated Laravel files were NOT lost. 19:04 screenshot: app/Http/Controllers contains Admin, Auth, PeopleController.php and ProfileController.php. The VS Code Explorer panel was stale.

- [confirmed] 18:28 screenshot: Composer works; `composer install` in profrate locked 113 packages and wrote composer.lock, then failed because the PHP zip extension is disabled.
- [issue] zip extension disabled in C:\xampp\php\php.ini. Enable it and rerun composer install.

- [confirmed] 19:02 screenshot: composer install finished downloading; vendor folder exists. `php artisan package:discover` failed. The visible trace shows DashboardController (extends Controller) being autoloaded at the failure point. Top of the error not seen.
- [confirmed] Cause of the package:discover failure: `Class "App\Http\Controllers\Controller" not found` (19:04 screenshot). Fix: create app/Http/Controllers/Controller.php (abstract class Controller) in VS Code, not through PowerShell (avoids a BOM). Then composer dump-autoload, copy .env.example .env, php artisan key:generate. Fallback if more files are missing: fresh composer create-project and copy the custom files.

- [confirmed] 19:11 screenshot: Controller.php created; `composer dump-autoload` ran package:discover successfully (laravel/pail, socialite, carbon, collision, termwind); `php artisan key:generate` succeeded; .env created. 6765 classes in the autoload.


### 2026-10-14, Session 1 (continued)
- [confirmed] Reviewed uploaded script.js, style.css, index.html, main.html, about.html, courses.html, supabase.js, theme.js. Findings are under Known issues.
- [confirmed] Screenshot showed both "Terms of Service" and "Policies & Regulations" opening the same modal text.
- [prompted] Prompt to split the modal into two tabs with different content (Terms of Service, Policies & Regulations).
- [prompted] Optional front-end fixes prompt: Sign up and Reset password views (UI only), remove defer from theme.js, profile dropdown on About and Courses, file:// notice.
- [confirmed] Skill "website-project-log" created and this log started.

### 2026-10-13 to 2026-10-14, Session 1
- [confirmed] Supabase project "profrate" created and Healthy (Mumbai, free plan). Publishable key is set in supabase.js (seen in uploaded file).
- [confirmed] Supabase config warning ("Configure SUPABASE_CONFIG...") appeared on the login page because the placeholder was empty. Fixed by filling supabase.js.
- [prompted] Master prompt merging: stack line, nav correction, maroon hovers, terms checkbox and modal, main page layout, day/night mode, session guards, SQL for profiles and people.
- [prompted] Connection-fix prompt and Google/Facebook OAuth prompt.
- [confirmed] Built front end seen in uploaded files and screenshots (see Files table).

### 2026-10-12 to 2026-10-13, Session 1
- [confirmed] Login page built from the Figma design (screenshots of 13/10 and 14/10).
- [prompted] Orange hover on LOGIN button, later superseded by the maroon hover decision.
- [prompted] Visual redesign prompt: heading, stronger glass, input icons, show/hide password, social buttons, filled navbar.
- [prompted] Main page prompt based on Figma "Page 5" (tabs for Professors, Staffs/Registrar, Security Guards with star and comment cards). Later replaced by the sections layout.
- [prompted] Professor detail view prompt (slide left, ratings breakdown, comments, rate form). Postponed until the database exists.

## Prompts given
| # | Title | Purpose | Files touched | Status |
| --- | --- | --- | --- | --- |
| 1 | Login page from Figma | Glass login page | index.html, style.css | [confirmed] |
| 2 | Login hover | Orange hover (superseded) | style.css | [prompted] |
| 3 | Appealing login redesign | Heading, icons, social buttons | index.html, style.css | [confirmed] |
| 4 | Main page tabs | Tabbed card grid | main.html, style.css, script.js | [prompted] |
| 5 | Professor detail view | Slide-left detail panel | main.html, style.css, script.js | [planned] |
| 6 | Master prompt | Terms, maroon, main page, day/night, SQL | all files | [confirmed] front end, SQL not seen |
| 7 | Supabase connection fix + OAuth | One db client, Google/Facebook buttons | supabase.js, script.js | [confirmed] |
| 8 | Terms split (two tabs) | Different Terms vs Policies content | index.html, style.css, script.js | [confirmed] |
| 9 | Front-end fixes (optional) | Sign up/reset views, theme flash, profile on About/Courses | several | [prompted] |
| 10 | Profiles SQL | profiles table, trigger, RLS, grants | Supabase SQL Editor | [prompted] |
| 11 | Auth and profile saving | signUp, signIn, reset, load/save profile | index.html, main.html, script.js, new reset-password.html | [prompted] (superseded by #12 if Laravel is used) |
| 12 | Laravel + local MySQL conversion | Replace Supabase with Laravel auth, Socialite, migrations, API | whole project | [confirmed] code implemented; DB migrations still pending |
| 13 | Admin login | Seeded admin, /admin/login, admin middleware, dashboard | Laravel routes, controllers, views, seeder | [confirmed] code implemented; DB seeding not verified |

## Setup and config (names only, never secrets)
| Service | State | Notes |
| --- | --- | --- |
| Supabase project "profrate" | Previously created; app no longer uses it | Historical service; no Supabase browser integration remains in the app |
| Local MySQL (XAMPP) | Running | `.env` uses MySQL at `127.0.0.1:3306`, database `profrate`; connection confirmed 2026-10-21 |
| Migrations and seeds | Applied | All seven migrations ran; `DatabaseSeeder` seeded the real roster (48 people). `AdminUserSeeder` status not re-verified |
| Email/password registration and login | Implemented in Laravel | Uses Laravel session auth; validate manually against the running local MySQL database |
| Password reset | Implemented in Laravel | Current mail configuration defaults to the log mailer; check `storage/logs/laravel.log` for local reset messages during testing |
| Google/Facebook sign-in | Laravel Socialite routes implemented; provider setup unverified | Configure provider client IDs/secrets and callback URLs in `.env`; credentials must remain private |
| People directory | Laravel model, endpoint, and seeder implemented | Holds the real SorSU Bulan roster in MySQL; every photo is the generic avatar until a real image is uploaded |
| Ratings, comments, likes | Not implemented | Planned feature work; current directory cards do not represent persisted ratings/comments |
| Admin account | Seeder implemented; account creation not confirmed | Set `ADMIN_NAME`, `ADMIN_EMAIL`, and a new strong `ADMIN_PASSWORD` in `.env` before running the admin seeder; never record values here |
| PHP and Composer | Installed and working per project history | Composer dependencies are present; tests and Artisan route listing run successfully |
| Hosting | None | Local development only |

## Known issues and risks
- [issue] The standalone static HTML pages at the repository root are legacy copies, not served by Laravel. Use the Blade app under `profrate` and `php artisan serve`. They now fall back to `data/people.json`, so they can be previewed with any static server, but the Blade app stays canonical.
- [issue] Google/Facebook OAuth requires valid credentials and callback configuration in `.env`; provider login has not been end-to-end verified.
- [issue] Password reset uses Laravel's log mailer by default, not live email delivery. Configure SMTP for real email.
- [issue] No ratings/comments/likes tables or workflows exist yet; directory cards currently display no persisted rating data.
- [issue] Frontend app JavaScript syntax checking was not run because Node.js is not installed/available in this environment; editor diagnostics reported no errors and Laravel tests passed.
- [issue] Terms and policies text is a draft and needs adviser review. Replace the admin email placeholder before launch.
- [issue] `images/banner.png.jpg` has a double extension; verify filename if the banner asset is used.

## Next steps
1. Upload real faculty and staff photos via `/admin/people` (each upload replaces the avatar automatically). Run `php artisan storage:link` first if public admin-uploaded images are needed.
2. Replace the four placeholder security guard names with the real guard roster.
3. Manually test registration, login/logout, profile update, directory listing, password reset via the log mailer, and `/admin/login`.
4. If enabling social login, add Google/Facebook credentials and callback URLs to `.env`, then test each provider end to end.
5. Replace the admin email placeholder and have the terms/policies reviewed before launch.
6. Later: implement ratings, comments, likes, professor details, and moderation workflows; consider cloud hosting only after local behavior is stable.

## Open questions
- Does the local MySQL server have a `profrate` database, and have migrations/seeders been applied after MySQL is started?
- Will Google and Facebook OAuth be enabled for local development, and are provider credentials available?
- What SMTP service should be configured for real password-reset email delivery?
- Where will the site be hosted at launch?
