# Writeup Vault

```text
 __        __   _ _                        __     __          _ _
 \ \      / / __(_) |_ ___ _   _ _ __      \ \   / /_ _ _   _| | |_
  \ \ /\ / / '__| | __/ _ \ | | | '_ \ ____\ \ / / _` | | | | | __|
   \ V  V /| |  | | ||  __/ |_| | |_) |_____\ V / (_| | |_| | | |_
    \_/\_/ |_|  |_|\__\___|\__,_| .__/       \_/ \__,_|\__,_|_|\__|
                                |_|
   $ every CTF you solve, locked in one vault_
```

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=flat&logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?style=flat&logo=alpinedotjs&logoColor=black)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=flat&logo=sqlite&logoColor=white)

**Writeup Vault** is a Laravel web application where hackers write, share and discover
CTF writeups from TryHackMe, HackTheBox, picoCTF and more. Authors publish their own
writeups, readers browse, filter, comment on and swipe through writeups from other people,
and everyone manages their own records from a personal dashboard.

Built as the final project for the **Web Programming** course.

---

## Screenshots

| Landing | Home |
|---------|------|
| ![Landing](docs/screenshots/landing.png) | ![Home](docs/screenshots/home.png) |

| Writeup | Discover |
|---------|----------|
| ![Writeup](docs/screenshots/writeup.png) | ![Discover](docs/screenshots/discover.png) |

| Login |
|-------|
| ![Login](docs/screenshots/login.png) |

---

## Table of Contents

- [Features](#features)
- [Quick Tour](#quick-tour)
- [Tech Stack](#tech-stack)
- [Assignment Checklist](#assignment-checklist)
- [Data Model](#data-model)
- [Routes](#routes)
- [Project Structure](#project-structure)
- [How to Run](#how-to-run)
- [Test Accounts](#test-accounts)
- [Author](#author)

---

## Features

### Reading and discovering
- **Browse writeups** with search and filters by category, difficulty and platform, with pagination that keeps the filters.
- **Discover (swipe) page**: swipe cards right to save a writeup or left to skip it, using a finger, the mouse or the arrow keys.
- **Bookmarks**: save writeups from the swipe page or from the writeup page, and manage them on the dashboard.
- **Ctrl+K command palette**: search writeups and jump to any page from anywhere on the site.
- **Public hacker profiles** with stats and a writeups-per-category breakdown.
- **Top hackers leaderboard** on the home page.

### Writing and discussing
- **Full CRUD** for writeups: create, read, update and delete, with validation and flash messages.
- **Comments**: logged-in users can comment on writeups, and only the author of a comment can delete it (a second policy).
- **Spoiler-protected flags**: flags such as `THM{...}`, `HTB{...}` or `picoCTF{...}` are blurred until clicked, with a copy button.
- **Reading time** calculated for every writeup.

### Accounts and security
- **Authentication** written by hand (no starter kit): register, login and logout.
- **Authorization**: only the author can edit or delete a writeup, and only the author of a comment can delete it (policies, `@can` and controller checks).
- **Guest preview**: visitors see only a short preview of each writeup, with flags removed **on the server**. The full text is never sent to a guest. Creating a free account unlocks it.
- **Output escaping**: user text (including comments) is printed with Blade's `{{ }}`, so HTML and scripts are escaped and stored XSS does not work.
- **Dashboard** with your own writeups and your saved writeups.
- **Profile page** to update name, email and password.

### Design
- Terminal / hacker theme: matrix rain canvas background, CRT scanlines, glow effects.
- Landing page for visitors with a boot sequence animation and a locked-content preview.
- Split-screen login and register with a typing terminal.
- Themed 403 and 404 error pages and custom pagination.
- Fully responsive, with a mobile menu.
- Animations respect the `prefers-reduced-motion` setting.

---

## Quick Tour

For a fast look at everything (after [running the project](#how-to-run)):

1. Open the home page while logged out: the boot sequence, the locked preview and the stats.
2. Open any writeup as a guest: only a preview is shown, and the rest is locked.
3. Log in as `test@example.com` (password `password`) and open the same writeup: the full text appears, and the flag is blurred until you click it.
4. Scroll to the **comments** section under the writeup, post a comment, then delete it with the **delete** link that only appears on your own comments.
5. Open **discover** in the menu and swipe a few cards, then check the **Saved** section on the dashboard.
6. Press **Ctrl+K** and search for a writeup title.
7. Open a writeup written by another user and notice there are no Edit or Delete buttons. Try its `/edit` URL by hand and you get a **403** page.

---

## Tech Stack

| Layer | Technology |
|-------|------------|
| Backend | Laravel, PHP |
| Database | SQLite (Eloquent ORM, migrations, factories, seeders) |
| Templates | Blade (layout component with slots, reusable components with props) |
| Styling | Tailwind CSS |
| Interactivity | Alpine.js (mobile menu, alerts, flag reveal, swipe, command palette, terminal animations) |
| Build tool | Vite |

---

## Assignment Checklist

| Requirement | Where it is implemented |
|-------------|-------------------------|
| **Routing**: named routes, route parameters, route groups | `routes/web.php` |
| **Resource controller** and the **Request object** | `app/Http/Controllers/WriteupController.php` |
| **Blade directives** | `@auth`, `@guest`, `@can`, `@forelse`, `@error`, `@selected` across `resources/views/` |
| **Layout component with slots** | `resources/views/components/layout.blade.php` (`{{ $slot }}` and the named `title` slot) |
| **Reusable components with props** | `writeup-card`, `difficulty-badge`, `flag`, `error-page`, `auth-split` in `resources/views/components/` |
| **Tailwind CSS and Alpine.js** | All views, plus `resources/js/app.js` (mobile menu, dismissible alert, swipe, palette) |
| **Migrations**, including one that **updates an existing table** | `database/migrations/` (`create_writeups_table`, `add_platform_to_writeups_table`, `create_bookmarks_table`, `create_comments_table`) |
| **Eloquent models**, one-to-many | `User` has many `Writeup`, `User` has many `Comment`, `Writeup` has many `Comment` (`app/Models/`) |
| **Many-to-many** (extra) | `User` and `Writeup` through the `bookmarks` pivot table |
| **Factories and seeders** | `database/factories/` (`WriteupFactory`, `CommentFactory`), `database/seeders/DatabaseSeeder.php` |
| **CRUD** with route model binding, validation, flash messages | `WriteupController`, `resources/views/writeups/` |
| **Authentication**: register, login, logout | `app/Http/Controllers/AuthController.php`, `resources/views/auth/` |
| **Middleware**: `auth` and `guest` | Route groups in `routes/web.php` |
| **Authorization**: policy, `@can`, controller checks | `app/Policies/WriteupPolicy.php`, `$this->authorize()` in `WriteupController`, `@can` in `resources/views/writeups/show.blade.php` |
| **Second model and policy** (extra) | `Comment` model, `app/Policies/CommentPolicy.php`, `CommentController`, comments section in `resources/views/writeups/show.blade.php` |
| **Dashboard and profile** | `DashboardController`, `ProfileController`, `resources/views/dashboard.blade.php`, `resources/views/profile/edit.blade.php` |
| **Pagination** | Writeups list, dashboard and hacker profiles, with a custom view in `resources/views/pagination/terminal.blade.php` |

---

## Data Model

```text
users                     writeups                       comments                    bookmarks (pivot)
-----                     --------                       --------                    -----------------
id                        id                             id                          id
name                      user_id  -> users.id           user_id    -> users.id      user_id    -> users.id
email (unique)            title                          writeup_id -> writeups.id   writeup_id -> writeups.id
password (hashed)         category                       body                        created_at / updated_at
created_at / updated_at   difficulty                     created_at / updated_at     unique (user_id, writeup_id)
                          platform (2nd migration)
                          body
                          created_at / updated_at
```

- A **user has many writeups** (one-to-many): `User::writeups()` and `Writeup::user()`.
- A **user has many comments**, and a **writeup has many comments** (one-to-many): `User::comments()`, `Writeup::comments()`, `Comment::user()` and `Comment::writeup()`.
- A **user bookmarks many writeups, and a writeup is bookmarked by many users** (many-to-many): `User::bookmarks()` and `Writeup::bookmarkedBy()`.
- Deleting a user or a writeup also deletes their comments and bookmarks (`cascadeOnDelete`).

---

## Routes

| Method | URL | Name | Access |
|--------|-----|------|--------|
| GET | `/` | `home` | Everyone (guests see the landing page, logged-in users go to the list) |
| GET | `/writeups` | `writeups.index` | Everyone |
| GET | `/writeups/{writeup}` | `writeups.show` | Everyone (guests get a preview, logged-in users also see comments) |
| GET | `/hackers/{user}` | `hackers.show` | Everyone |
| GET | `/search` | `search` | Everyone (JSON for the command palette) |
| GET, POST | `/register`, `/login` | `register`, `login` | Guests only |
| POST | `/logout` | `logout` | Logged in |
| GET | `/dashboard` | `dashboard` | Logged in |
| GET, PUT | `/profile` | `profile.edit`, `profile.update` | Logged in |
| GET | `/discover` | `discover` | Logged in |
| POST, DELETE | `/writeups/{writeup}/bookmark` | `bookmarks.store`, `bookmarks.destroy` | Logged in |
| POST, DELETE | `/writeups/{writeup}/comments`, `/comments/{comment}` | `comments.store`, `comments.destroy` | Logged in (delete only for the comment's author) |
| GET, POST, PUT, DELETE | `/writeups/create`, `/writeups`, `/writeups/{writeup}/edit`, ... | `writeups.create`, `writeups.store`, `writeups.edit`, `writeups.update`, `writeups.destroy` | Logged in (edit and delete only for the author) |

Run `php artisan route:list` to see all of them.

---

## Project Structure

```text
app/
  Http/Controllers/    Writeup, Auth, Dashboard, Profile, Discover, Bookmark, Comment, Hacker, Search, Landing
  Models/              User, Writeup, Comment
  Policies/            WriteupPolicy, CommentPolicy
database/
  factories/           WriteupFactory, CommentFactory
  migrations/          writeups, platform column, bookmarks, comments
  seeders/             DatabaseSeeder (5 users, 14 hand-written writeups)
docs/screenshots/      Images used in this README
resources/
  css/app.css          Tailwind, scanlines, glow effects
  js/app.js            Alpine components (terminal, palette, swipe, boot, typer)
  views/
    components/        layout, writeup-card, difficulty-badge, flag, nav-links, matrix-rain, ...
    writeups/          index, show (with comments), create, edit, _form
    auth/              login, register
    errors/            403, 404
    pagination/        terminal
routes/web.php         All routes
```

---

## How to Run

**Requirements:** PHP 8.3 or higher, Composer, Node.js and npm.

```bash
# 1. Clone the repository
git clone https://github.com/maidejakupi/writeup-vault.git
cd writeup-vault

# 2. Install dependencies
composer install
npm install

# 3. Set up the environment
cp .env.example .env            # Windows PowerShell: copy .env.example .env
php artisan key:generate

# 4. Create the SQLite database file
touch database/database.sqlite  # Windows PowerShell: New-Item database/database.sqlite

# 5. Create the tables and add the demo data
php artisan migrate --seed

# 6. Build the assets and start the app
npm run build
php artisan serve
```

Then open **http://127.0.0.1:8000**.

- **While developing:** use `npm run dev` (in a second terminal) instead of `npm run build`, so style changes update live.
- **With Laravel Herd:** the project is served automatically at `http://writeup-vault.test`.
- **Reset the demo data at any time:** `php artisan migrate:fresh --seed` (this deletes everything, including accounts you registered and comments you posted).

---

## Test Accounts

The seeder creates 5 demo users and 14 writeups. The password for all of them is **`password`**.

| Name | Email | Writeups |
|------|-------|----------|
| Test User | `test@example.com` | 7 |
| Arben Krasniqi | `arben@example.com` | 3 |
| Elira Dauti | `elira@example.com` | 2 |
| Blerim Selimi | `blerim@example.com` | 1 |
| Mira Petrovska | `mira@example.com` | 1 |

Log in as `test@example.com` to try everything. Because the other accounts own other writeups, you can also check that a user **cannot edit or delete someone else's writeup**, and that the **delete** link on a comment only appears on your own comments.

All names and emails are fictional.

---

## Author

**Maide Jakupi** - [@maidejakupi](https://github.com/maidejakupi)
