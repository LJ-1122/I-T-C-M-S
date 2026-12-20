# Internal Telecom Contractor Management System (ITCMS)

[![tests](https://github.com/LJ-1122/I-T-C-M-S/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/LJ-1122/I-T-C-M-S/actions/workflows/tests.yml)

ITCMS is a multi-tenant SaaS platform designed to help telecommunications contracting companies manage their operations, work orders, field technicians, and operational follow-up through a centralized system.

The platform is being developed with a focus on operational control, role-based access, data isolation, and maintainable architecture.

## Project Status

Under active development. The order of work and the main decisions are in [docs/ROADMAP.md](docs/ROADMAP.md).

## Core Objectives

- Manage multiple telecommunications contracting companies.
- Organize and track work orders.
- Assign and monitor field technicians.
- Support operational follow-up and work review.
- Provide company-level administration and access control.
- Maintain data isolation between companies.

## User Roles

The initial company-level roles are:

| Role          | Responsibility                                                                             |
| ------------- | ------------------------------------------------------------------------------------------ |
| Company Admin | Manages company settings, users, and administrative operations.                            |
| Follow-up     | Supervises operations, assigns technicians, reviews submitted work, and manages follow-up. |
| Technician    | Performs assigned field work and submits completion details.                               |

Platform-level administration is planned separately from company-level accounts.

## Use Case Diagram

The diagram shows what each role can do in the system.

![Use case diagram for the Admin, Technician and Follow-up Officer roles](docs/images/use-case-diagram.jpg)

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

ITCMS follows a multi-tenant architecture.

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

Do not commit `.env` or expose its credentials. The values for a public server are described in [docs/PRODUCTION.md](docs/PRODUCTION.md).

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Prepare the database

Start Docker Desktop, then start PostgreSQL and create the tables:

```bash
docker compose up -d --wait
php artisan migrate
php artisan db:seed
```

The seeder creates the system roles. Registration does not work without them.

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

### 8. Register a company

Registration requires a single-use invitation code. Issue one with a future expiry date:

```bash
php artisan company-invitations:issue --expires="2027-01-31T23:59:00+03:00" --issued-by="Your name"
```

The code is shown only once. Enter it on the registration page.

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

See [CONTRIBUTING.md](CONTRIBUTING.md) for the branch, commit and pull request workflow.

- Keep business logic maintainable and organized.
- Follow Laravel and Vue conventions.
- Validate changes before committing.
- Avoid committing generated files, dependencies, or secrets.
- Review database changes before applying migrations.

## License

License and distribution terms have not yet been finalized.
