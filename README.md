# Personal Portfolio with an Admin Dashboard

IT 110 Web Systems and Technologies final project by Cindy A. Francas (FGNOW1), Caraga State University.

The public portfolio shows a profile, skills, and the latest saved projects. The portfolio owner signs in to a private dashboard to add, edit, and delete those projects.

## Features

- **Public portfolio:** profile, skills, projects, education, and a contact form. The sections from the earlier HTML and CSS portfolio are now Vue components.
- **Manage Projects:** the owner adds, edits, and deletes projects from a page in the starter kit sidebar.
- **Owner access:** one owner account. Signed-out visitors go to the sign-in page, and other signed-in users get a 403 page. Public registration is turned off.
- **Contact and Inbox (bonus):** visitors send messages, and the owner reads them in a private inbox and marks them as read.

## Technology

Laravel 12, the Laravel Vue Starter Kit, Inertia, Vue 3, FormKit, Tailwind CSS, and SQLite.

## Setup

You need PHP 8.2 or newer, Composer, and Node.js 20 or newer. In `php.ini`, the `pdo_sqlite` and `zip` extensions must be on. XAMPP turns `zip` off by default, which makes `composer install` very slow: remove the `;` before `extension=zip`.

1. Install the packages.

    ```
    composer install
    npm install
    ```

2. Create the `.env` file and the app key.

    ```
    copy .env.example .env
    php artisan key:generate
    ```

    On macOS or Linux, use `cp` instead of `copy`.

3. Create the database, the demo accounts, and the starting projects. Answer **yes** if Laravel asks to create the SQLite file.

    ```
    php artisan migrate --seed
    ```

4. Build the frontend and start the app.

    ```
    npm run build
    php artisan serve
    ```

5. Open <http://localhost:8000>.

While changing the code, run `npm run dev` in a second terminal instead of `npm run build`.

## Database

The app uses **SQLite**, so no database server is needed. The data is in `database/database.sqlite`, which is not committed. The tables come from `database/migrations`:

| Table | Purpose |
| --- | --- |
| `users` | Sign-in accounts. `is_owner` marks the portfolio owner. |
| `projects` | `title`, `description`, `category`, `technologies`, `project_url`, `image` |
| `contact_messages` | Messages from the contact form. `read_at` is empty until the owner marks a message as read. |

To start over with the demo data, run `php artisan migrate:fresh --seed`. This deletes all saved data.

## Demo owner account

`php artisan migrate --seed` creates these accounts for local use:

| Account | Email | Password |
| --- | --- | --- |
| Portfolio owner | `owner@example.com` | `password` |
| Non-owner, for the access check | `visitor@example.com` | `password` |

To use different owner details, change `OWNER_NAME`, `OWNER_EMAIL`, and `OWNER_PASSWORD` in `.env` before seeding. With `APP_ENV=production`, the seeder refuses the demo password and does not create the non-owner account.

Use an Incognito window to sign in with the demo accounts. In a normal window, Chrome may show a warning about the demo password that blocks clicks.

## Where the code is

| Part | File |
| --- | --- |
| Routes | `routes/web.php` |
| Controllers | `app/Http/Controllers` |
| Validation | `app/Http/Requests` |
| Owner check | `app/Http/Middleware/EnsureUserIsOwner.php` |
| Public portfolio | `resources/js/pages/Portfolio.vue`, `resources/js/components/portfolio` |
| Manage Projects | `resources/js/pages/projects/Index.vue`, `resources/js/components/projects` |
| Inbox | `resources/js/pages/messages/Index.vue` |

## Screenshots

### Public portfolio

![Public portfolio](docs/screenshots/portfolio-desktop.png)

![Skills](docs/screenshots/portfolio-skills.png)

![Saved projects](docs/screenshots/portfolio-projects.png)

### Dashboard

![Dashboard](docs/screenshots/dashboard.png)

![Manage Projects](docs/screenshots/manage-projects.png)

![Inbox](docs/screenshots/inbox.png)

### Phone width

<img src="docs/screenshots/portfolio-phone.png" alt="Public portfolio on a phone" width="280"> <img src="docs/screenshots/manage-projects-phone.png" alt="Manage Projects on a phone" width="280">

## Browser checks

| Check | Result |
| --- | --- |
| Add, edit, and delete a project | Passed. Each change appears on the public portfolio after a refresh. |
| Submit a project without a title | Passed. The form shows "Please enter a project title." and saves no record. ([screenshot](docs/screenshots/validation.png)) |
| Open Manage Projects while signed out | Passed. The app opens the sign-in page. |
| Open Manage Projects as a non-owner | Passed. The app shows an "Access denied" (403) page. ([screenshot](docs/screenshots/non-owner-denied.png)) |
| Phone and desktop widths | Passed at 375 px and 1280 px, with no sideways scrolling. |
| Contact form and inbox | Passed. The message is saved, appears in the inbox, and can be marked as read. |

The same rules are covered by automated tests. Run them with `php artisan test`.
