# ITCMS

Multi-tenant SaaS for telecom contracting companies: Laravel 13, Inertia 3, Vue 3, TypeScript and PostgreSQL 18. Setup is in `README.md`.

## Workflow

- Read `docs/ROADMAP.md` first. It holds the next task and the decisions already made.
- One task is one branch and one pull request. Follow `CONTRIBUTING.md`, and tick the task in the roadmap in the same pull request.
- Check the official documentation for the installed version before building. Do not rely on memory.

## Commands

- The database must be running: `docker compose up -d --wait`
- One test: `php artisan test --filter=RegistrationTest`
- Everything CI runs: `composer ci:check`
- Fix formatting: `npm run check:fix` and `composer lint`

## Rules

- Run `composer update` and `composer require` with `--no-scripts`, then `php artisan package:discover`. The update hook starts the starter kit installer, which can delete login features.
- Every business table gets a `tenant_id`. Take the company from the signed-in user, never from the request, and test that one company cannot reach another's records.
- Authorize on the server with middleware or policies. Hiding a button is not protection.
- Add every text to both `resources/js/i18n/locales/en.ts` and `ar.ts`. Write `@` as `{'@'}` there, or the page breaks.
- Arabic is right to left: use logical classes such as `ms-4` and `text-start`, not `ml-4` and `text-left`.
- PostgreSQL compares text case-sensitively. Use `whereLike` for searches.
- Never edit a migration that is already in `main`.
- The repository is public. Keep secrets and unfixed security problems out of code, commits and pull requests.

## Do not read or edit

- `resources/js/actions`, `resources/js/routes` and `resources/js/wayfinder` are generated from the PHP routes.
- `resources/js/components/ui` comes from shadcn-vue. Add components with `npx shadcn-vue@latest add <name>`.
