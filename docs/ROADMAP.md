# Roadmap

The order of work for TickLink. The product rules are in [SPEC.md](SPEC.md). Each task is one branch and one pull request, and the pull request that finishes a task also ticks it here.

**Deadline: 28 December 2026.** Phases 1 to 4 must be done by then. The phases after the deadline wait until it has passed.

## Phase 1: Foundation

- [x] Send each user to the dashboard of their role (#9)
- [x] Use PostgreSQL in development, tests and CI (#10)
- [x] Document the production environment settings and set the application name (#12)
- [x] Write the product specification and the use case diagram (#14)

## Phase 2: Clean base

Finish this phase before any feature.

- [x] Name the product TickLink in everything users see, including `docs/PRODUCTION.md` (#16)
- [ ] Remove `/demo` with its fake data and components, and replace the Welcome page with a minimal TickLink one
- [ ] Insert the three roles in a migration, define their names in a `CompanyRole` enum, and show only the user's own role in the sidebar
- [ ] Filter every business table by company with a global scope, and add tenant-aware `exists` and `unique` validation rules
- [ ] Save email addresses in lowercase, and make them unique regardless of case
- [ ] Stop users from deleting their own account

## Phase 3: Accounts and teams

- [ ] Let the Company Admin create Follow-up and Technician accounts with a temporary password, which the user changes at first sign-in
- [ ] Let the Company Admin manage teams: one Follow-up and their technicians

## Phase 4: Work orders

Every new table gets a `tenant_id` and composite foreign keys, as described in SPEC.md.

- [ ] Create, list and view work orders, and edit their details in NEW and ASSIGNED with every edit logged
- [ ] Assign and reassign a technician, and block moving a technician who has open work orders to another team
- [ ] Start a work order and submit it with notes and photos, kept on a private disk and served through an authorized route
- [ ] Review a submitted work order: approve it, or return it with a reason for a new submission round
- [ ] Cancel a work order with a reason
- [ ] Add a demo seeder with two invented companies

Nobody outside the team tests the app before phase 4 is complete, because until then there is no full work order to try.

## Phase 5: Private staging (after the deadline)

- [ ] Generate HTTPS links behind a hosting proxy
- [ ] Build a production Docker image that accepts phone photos, and test it locally with 512 MB of memory
- [ ] Keep photos in S3-compatible storage, because Railway wipes the local disk on every deployment
- [ ] Deploy it to Railway with its own PostgreSQL database, for the team only

## Phase 6: Cleanup (after the deadline)

- [ ] Pin the Node version in `package.json` and the Docker image
- [ ] Remove the starter kit installer, and then the `--no-scripts` rule in CLAUDE.md
- [ ] Delete the `Permission` model and `Role::permissions()`, and keep the tables
- [ ] Show a neutral message when an email address is already taken
- [ ] Share only the user fields that the pages need
- [ ] Remove the unused Redis and Memcached settings from `.env.example`

## Phase 7: Accounts, continued (after the deadline)

- [ ] Deactivate accounts instead of deleting them
- [ ] Apply the company status rules
- [ ] Send real email from our own domain

## Phase 8: Pilot and production (after the deadline)

- [ ] Prepare a test account for each role and collect feedback from a first company
- [ ] Move to a paid plan with automatic backups and error monitoring

Features planned for later are listed under "Future work" in SPEC.md.

## Decisions

| Topic            | Decision                                                                                                                | Reason                                                                                                                           |
| ---------------- | ----------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| Database         | PostgreSQL 18 everywhere                                                                                                | A failed migration rolls back completely. It also needs little memory and most hosts offer it.                                   |
| Docker           | Only the database locally, and an image of the whole app for deployment                                                 | PHP and Vite stay fast and simple on Windows.                                                                                    |
| Hosting          | Railway, with the app and its database in one project                                                                   | They talk over a private network, and there is one service to manage.                                                            |
| Folder structure | The default Laravel and Vue starter kit layout, with pages grouped by feature                                           | It is documented and familiar to every Laravel developer.                                                                        |
| Authorization    | Three fixed roles, checked on the server with middleware and policies                                                   | The permission tables stay unused until a customer needs custom permissions.                                                     |
| Company data     | One database. Every business table has a `tenant_id`, filtered by a global scope and linked with composite foreign keys | It is the simplest model that keeps companies apart, and tests can prove it. PostgreSQL refuses a link to another company's row. |
| Photos           | A private local disk until the deadline, then S3-compatible storage                                                     | The local disk needs no account or setup. Railway's disk does not survive a deployment.                                          |
