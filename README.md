# TickLink

[![tests](https://github.com/LJ-1122/I-T-C-M-S/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/LJ-1122/I-T-C-M-S/actions/workflows/tests.yml)

TickLink is a multi-tenant SaaS platform designed to help telecommunications contracting companies manage their operations, work orders, field technicians, and operational follow-up through a centralized system.

TickLink is the product name that users see. This repository is called ITCMS (Internal Telecom Contractor Management System).

The platform is being developed with a focus on operational control, role-based access, data isolation, and maintainable architecture.

## Project Status

Under active development.

## Core Objectives

- Manage multiple telecommunications contracting companies.
- Organize and track work orders.
- Assign and monitor field technicians.
- Support operational follow-up and work review.
- Provide company-level administration and access control.
- Maintain data isolation between companies.

## User Roles

Each company has three fixed roles. A team is one Follow-up and their technicians.

| Role          | Responsibility                                                                                      |
| ------------- | --------------------------------------------------------------------------------------------------- |
| Company Admin | Registers the company, creates staff accounts and teams, and can act on every work order.           |
| Follow-up     | Creates work orders for their team, assigns technicians, and approves, returns or cancels the work. |
| Technician    | Starts the work orders assigned to them and submits notes and photos.                               |

The platform owner issues the invitation link that a company needs to register, in a separate panel at `/platform`. The panel shows how many users and work orders each company has, and never a company's data.

## Diagrams

### Use Cases

Who can do what in TickLink.

![Use case diagram for the Platform Owner, Company Representative, Company Admin, Follow-up and Technician](docs/diagrams/use-cases.svg)

### Database

Every table in the shaded box belongs to a company through `tenant_id`. A blue line is a composite foreign key that includes `tenant_id`, so PostgreSQL itself refuses a link to a row of another company.

![Entity relationship diagram: tenants, users, roles, teams, job types and work orders, with the rounds, photos and events of each work order](docs/diagrams/database.svg)

### Work Order Life Cycle

Each arrow is a change of status, or a new technician. Blue arrows belong to the Company Admin and the team's Follow-up, and orange arrows to the assigned technician. APPROVED and CANCELLED are final, and the server refuses every other change of status.

![State diagram of a work order: from NEW through ASSIGNED, IN_PROGRESS and SUBMITTED to APPROVED, with RETURNED for corrections and CANCELLED](docs/diagrams/work-order-states.svg)

### Updating the Diagrams

Each image is drawn from the `.puml` file with the same name in [docs/diagrams](docs/diagrams). After changing one, generate the images again with Docker, in Git Bash on Windows:

```bash
for name in use-cases database work-order-states; do
  docker run --rm -i plantuml/plantuml -tsvg -pipe < docs/diagrams/$name.puml > docs/diagrams/$name.svg
done
```

## Technology Stack

### Backend

- PHP
- Laravel 13
- Inertia.js

### Frontend

- Vue 3
- TypeScript
- Tailwind CSS

### Database

- PostgreSQL 18, the same engine in development, tests and production

### Development and Quality Tools

- Vite
- Composer
- npm
- Laravel Pint
- PHPStan
- PHPUnit

## Architecture

TickLink follows a multi-tenant architecture.

Each company has its own tenant context, and each company user belongs to one company.

Company-level roles and permissions control access to operational functionality.

The application is structured around Laravel's application, configuration, database, routing, and testing conventions.

## Requirements

- PHP 8.4.1 or later
- Composer
- Node.js and npm
- The `pdo_pgsql` PHP extension. With XAMPP, remove the `;` before `extension=pdo_pgsql` in `php.ini`.
- Docker Desktop, which runs the local PostgreSQL database

## Local Development Setup

### 1. Clone the repository

```bash
git clone https://github.com/LJ-1122/I-T-C-M-S.git
cd I-T-C-M-S
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure environment

Copy `.env.example` to `.env`:

```bash
copy .env.example .env
```

The database values already match `compose.yaml`, so they need no changes for local work.

`GOOGLE_CLIENT_ID` and `GOOGLE_CLIENT_SECRET` are optional. Without both, "Sign in with Google" is hidden. To try it, create a web application client in [Google Cloud](https://console.cloud.google.com/auth/clients) with the authorized redirect URI `http://localhost:8000/auth/google/callback`, and open the app at `http://localhost:8000`, not at `127.0.0.1`.

Do not commit `.env` or expose its credentials.

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Prepare the database

Start Docker Desktop, then start PostgreSQL and create the tables:

```bash
docker compose up -d --wait
php artisan migrate
```

The migrations also create the three company roles.

The container also has a separate `testing` database. The tests wipe it on every run and never touch your own data.

### 6. Install frontend dependencies

```bash
npm install
```

### 7. Start development

```bash
npm run dev
```

For Laravel development services, use:

```bash
composer run dev
```

### 8. Open the owner panel

Create the platform owner's account. The command asks for a password:

```bash
php artisan platform-owner:save owner@example.com
```

Sign in at `/platform`. The first sign-in shows a QR code for an authenticator app, because the panel always requires a second step. Running the command again sets a new password and a new authenticator.

### 9. Register a company

Registration requires a single-use invitation link, issued for one email address. Create it in the owner panel, or with a command:

```bash
php artisan company-invitations:issue admin@example.com
```

The link is shown only once and lasts 7 days. Open it in a private window to register the company. The person who registers becomes its Company Admin, and the dashboard then lists the next steps: job types, staff, teams and the first work order.

Each staff account starts with a temporary password that is shown once and lasts 3 days.

### 10. Or try the demo companies

```bash
php artisan db:seed --class=DemoSeeder
```

It adds two invented companies with work orders in every status, and prints their accounts. The password of every account is `password`, so the seeder refuses to run in production.

## Inspecting the Database

| Command                        | Description                                  |
| ------------------------------ | -------------------------------------------- |
| `docker compose ps`            | Check that PostgreSQL is running.            |
| `php artisan db:show --counts` | List the tables and how many rows they have. |
| `php artisan db:table users`   | Show the columns and indexes of one table.   |
| `docker compose stop`          | Stop PostgreSQL and keep its data.           |

For a graphical client such as DBeaver, connect to `127.0.0.1:5432` with the database name, username and password from `.env`.

`docker compose down --volumes` deletes the local database permanently.

## Available Commands

### Frontend

| Command               | Description                                 |
| --------------------- | ------------------------------------------- |
| `npm run dev`         | Start the frontend development environment. |
| `npm run build`       | Build frontend assets.                      |
| `npm run check`       | Run frontend code checks.                   |
| `npm run types:check` | Check TypeScript types.                     |
| `npm run test`        | Run frontend tests.                         |

### Backend

| Command                    | Description                           |
| -------------------------- | ------------------------------------- |
| `composer run dev`         | Start Laravel development services.   |
| `composer run lint`        | Format PHP code using Pint.           |
| `composer run lint:check`  | Check PHP formatting.                 |
| `composer run types:check` | Run PHPStan analysis.                 |
| `composer run test`        | Run backend quality checks and tests. |
| `php artisan test`         | Run PHPUnit tests.                    |

### Combined Checks

```bash
composer run ci:check
```

Runs the configured frontend checks, type checks, frontend tests, and backend test workflow.

## Project Structure

```text
I-T-C-M-S/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── .github/
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
└── vite.config.ts
```

## Security Principles

- Tenant data isolation.
- Role-based access control.
- Secure environment configuration.
- Server-side validation and authorization.
- Controlled access to company resources.

## Development Guidelines

- Keep business logic maintainable and organized.
- Follow Laravel and Vue conventions.
- Validate changes before committing.
- Avoid committing generated files, dependencies, or secrets.
- Review database changes before applying migrations.

## License

License and distribution terms have not yet been finalized.
