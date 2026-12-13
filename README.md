# Mugo Alfred Karimi — Portfolio

A premium, fade-animated portfolio for **Mugo Alfred Karimi**, a full-stack software engineer. Built with Laravel, Blade, Tailwind CSS v4 and Alpine.js, with a complete admin studio for managing every piece of content.

## Highlights

- Dark-first design with a persisted light theme, glass surfaces, gradient glows and reduced-motion support
- Animated hero, scroll reveals, reading progress, sticky navigation and mobile drawer
- Projects with categories, galleries, technology tags and live/repository links
- Blog with categories, tags, search, related posts and previous/next navigation
- Markdown-free HTML posts, estimated reading time and SEO fields per entry
- Contact form with honeypot protection, rate limiting, database storage and email notification
- Printable résumé page with experience, education, certifications and skills
- Admin dashboard with full CRUD for projects, posts, skills, services, experience, education, certifications, testimonials, categories, tags and social links
- Profile and site-settings editors, message inbox, uploads and theme-aware admin UI
- Sitemap, robots.txt, Open Graph metadata and JSON-LD structured data

## Stack

- PHP 8.3+ / Laravel 13
- Blade + Tailwind CSS v4 + Alpine.js + Vite
- SQLite for local development; MySQL-ready Eloquent schema
- PHPUnit feature tests

## Getting started

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

Visit `http://localhost:8000`.

### Administrator access

The seeder creates an administrator:

- **Email:** `admin@mugoalfred.dev`
- **Password:** `password`

Sign in at `/login`. Change these credentials before deploying.

## Using MySQL

The application is fully MySQL-ready. Create a database, then update `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mugo_portfolio
DB_USERNAME=root
DB_PASSWORD=
```

Then run:

```bash
php artisan migrate:fresh --seed
```

No schema changes are required — migrations use portable Laravel schema builders.

## Common commands

```bash
php artisan migrate:fresh --seed   # rebuild local data
php artisan test                   # run the feature suite
npm run dev                        # Vite development server
npm run build                      # production assets
php artisan storage:link           # expose uploaded files
php artisan optimize:clear         # clear caches during development
```

## Content management

Everything on the public site is editable from `/admin`:

| Area | Route |
| --- | --- |
| Dashboard | `/admin` |
| Projects | `/admin/projects` |
| Blog posts | `/admin/posts` |
| Skills and services | `/admin/skills`, `/admin/services` |
| Experience and education | `/admin/experiences`, `/admin/educations` |
| Certifications and testimonials | `/admin/certifications`, `/admin/testimonials` |
| Categories and tags | `/admin/categories`, `/admin/post-categories`, `/admin/tags` |
| Social links | `/admin/social-links` |
| Inbox | `/admin/messages` |
| Profile | `/admin/profile` |
| Site settings | `/admin/settings` |

Uploaded files are stored on the `public` disk. Run `php artisan storage:link` once so they are web-accessible. Seeded demo images live in `public/images`.

## Mail

Local development writes mail to the log (`MAIL_MAILER=log`). Contact submissions are always stored in the database. To send real email, configure `MAIL_*` in `.env` and point `MAIL_FROM_ADDRESS` at a verified sender.

## Deployment

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan storage:link
npm ci && npm run build
php artisan optimize
```

Set `APP_ENV=production`, `APP_DEBUG=false`, the correct `APP_URL`, and production database and mail credentials. The seeded administrator password must be changed immediately.

## Project structure

```
app/Http/Controllers/Admin   Admin studio and generic resource CRUD
app/Http/Controllers         Public project, blog, contact and page controllers
app/Models                   Eloquent models, slug and image helpers
database/migrations          Portable schema for every content type
database/seeders             Demo content and administrator account
resources/css/app.css        Design system, animations, admin and print styles
resources/js/app.js          Theme, Alpine state, reveals and navigation
resources/views/pages        Public pages
resources/views/admin        Admin studio views
resources/views/components   Reusable UI components
public/images                Seeded covers, profile photo, favicon and OG image
tests/Feature                Public routes, contact flow and admin access
```

## License

Built for Mugo Alfred Karimi. Third-party packages retain their respective licenses.
