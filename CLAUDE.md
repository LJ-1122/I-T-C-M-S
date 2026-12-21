# ITCMS

TickLink is a multi-tenant SaaS for telecom contracting companies. Users only see the name TickLink; ITCMS is the repository name. Built with Laravel 13, Inertia 3, Vue 3, TypeScript and PostgreSQL 18. Setup is in `README.md`.

## Workflow

- Read `docs/ROADMAP.md` first. It holds the next task and the decisions already made.
- Read `docs/SPEC.md` before building a feature. It holds the product rules and the tests every feature needs.
- Before creating a table, show the planned schema and wait for approval.
- One task is one branch and one pull request. Follow `CONTRIBUTING.md`, and tick the task in the roadmap in the same pull request.
- Check the official documentation for the installed version before building. Do not rely on memory.

## Commands

- The database must be running: `docker compose up -d --wait`
- One test: `php artisan test --filter=RegistrationTest`
- Everything CI runs: `composer ci:check`
- Fix formatting: `npm run check:fix` and `composer lint`

## Rules

- Run `composer update` and `composer require` with `--no-scripts`, then `php artisan package:discover`. The update hook starts the starter kit installer, which can delete login features.
- Every business model uses the `BelongsToTenant` trait, and its table gets `unique(['tenant_id', 'id'])` and composite foreign keys to other company rows. Take the company from the signed-in user, never from the request, and test that one company cannot reach another's records. `Tests\Concerns\CreatesTenants` has the helpers.
- Validate IDs and unique values with `TenantRule::exists()` and `TenantRule::unique()`. Plain `exists` and `unique` rules skip the tenant scope.
- The `users` table has no global scope, because one breaks sign-in. List users with `User::query()->inCurrentTenant()`.
- Commands, seeders and queued jobs have no signed-in user: wrap tenant code in `app(CurrentTenant::class)->run($tenant, ...)`. Seeders that create business rows must not use `WithoutModelEvents`, because the trait fills `tenant_id` in a model event.
- `DB::table()` and raw queries skip the tenant scope: on business tables, add the `tenant_id` condition yourself. Use `withoutGlobalScope(TenantScope::class)` only in platform code, such as operator commands.
- Visibility within a company is decided by policies: return `Response::denyAsNotFound()` when the user may not see the record, such as another team's work order or one not assigned to the technician, and a normal deny (403) when they can see it but may not act.
- Call a job a work order: `WorkOrder` and `work_orders`. Laravel's queue already owns `jobs`.
- Store times in UTC and show them in Asia/Amman.
- Authorize on the server with middleware or policies. Hiding a button is not protection.
- Name roles with the `CompanyRole` enum, never as text such as `'company_admin'`.
- Add every text to both `resources/js/i18n/locales/en.ts` and `ar.ts`. Write `@` as `{'@'}` there, or the page breaks.
- Arabic is right to left: use logical classes such as `ms-4` and `text-start`, not `ml-4` and `text-left`.
- PostgreSQL compares text case-sensitively. Use `whereLike` for searches.
- Never edit a migration that is already in `main`.
- The repository is public. Keep secrets and unfixed security problems out of code, commits and pull requests.

## Do not read or edit

- `resources/js/actions`, `resources/js/routes` and `resources/js/wayfinder` are generated from the PHP routes.
- `resources/js/components/ui` comes from shadcn-vue. Add components with `npx shadcn-vue@latest add <name>`.
