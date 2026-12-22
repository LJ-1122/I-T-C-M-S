# Roadmap

The order of work for TickLink. The product rules are in [SPEC.md](SPEC.md). Each task is one branch and one pull request, and the pull request that finishes a task also ticks it here.

**Deadline: 28 December 2026.** Phases 1 to 5 must be done by then, with the app live on Railway. The phases after the deadline wait until it has passed.

## Phase 1: Foundation

- [x] Send each user to the dashboard of their role (#9)
- [x] Use PostgreSQL in development, tests and CI (#10)
- [x] Document the production environment settings and set the application name (#12)
- [x] Write the product specification and the use case diagram (#14)

## Phase 2: Clean base

Finish this phase before any feature.

- [x] Name the product TickLink in everything users see, including `docs/PRODUCTION.md` (#16)
- [x] Remove `/demo` with its fake data and components, and replace the Welcome page with a minimal TickLink one (#18)
- [x] Insert the three roles in a migration, define their names in a `CompanyRole` enum, and show only the user's own role in the sidebar (#19)
- [x] Translate the login page into English and Arabic (#20)
- [x] Filter every business table by company with a global scope, and add tenant-aware `exists` and `unique` validation rules (#21)
- [x] Save email addresses in lowercase, and make them unique regardless of case (#22)
- [x] Stop users from deleting their own account (#23)
- [x] Apply the TickLink brand to every existing page: the logo, the colors and the sidebar (#28)

## Phase 3: Live deployment

Deploy before any feature, so that every later feature goes live as it merges. The settings and the plan limits are in [PRODUCTION.md](PRODUCTION.md).

- [x] Generate HTTPS links behind Railway's proxy (#26)
- [x] Read the client IP address from the `X-Real-IP` header (#27)
- [ ] Build a production Docker image with PHP upload limits for phone photos, and test it locally with 512 MB of memory
- [ ] Deploy it to Railway with PostgreSQL, from `main` only after CI passes, with the `/up` health check
- [ ] Set up database backups and minimal monitoring: Railway logs, the health check and an external uptime check

## Phase 4: Accounts, teams and job types

- [ ] Let the Company Admin create Follow-up and Technician accounts with a temporary password, which the user changes at first sign-in
- [ ] Let the Company Admin manage teams: one Follow-up and their technicians
- [ ] Let the Company Admin manage job types

## Phase 5: Work orders

Every new table gets a `tenant_id` and composite foreign keys, as described in SPEC.md.

- [ ] Create, list and view work orders, and edit their details and team in NEW and ASSIGNED with every change logged
- [ ] Assign and reassign a technician of the work order's team, and block moving a technician to another team while they have unfinished work orders
- [ ] Start a work order and submit it with notes and photos, kept in a private Railway Bucket and served through an authorized route
- [ ] Review a submitted work order: approve it, or return it with a reason for a new submission round
- [ ] Cancel a work order with a reason
- [ ] Add a demo seeder with two invented companies
- [ ] Upgrade Railway to the Hobby plan for the submission and demo week

Nobody outside the team tests the app before phase 5 is complete, because until then there is no full work order to try.

## Phase 6: Cleanup (after the deadline)

- [ ] Pin the Node version in `package.json` and the Docker image
- [ ] Remove the starter kit installer, and then the `--no-scripts` rule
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

| Topic            | Decision                                                                                                                                                     | Reason                                                                                                                                                                                                      |
| ---------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Database         | PostgreSQL 18 everywhere                                                                                                                                     | A failed migration rolls back completely. It also needs little memory and most hosts offer it.                                                                                                              |
| Docker           | Only the database locally, and an image of the whole app for deployment                                                                                      | PHP and Vite stay fast and simple on Windows.                                                                                                                                                               |
| Hosting          | Railway, with the app and its database in one project, starting on the Free plan                                                                             | They talk over a private network, and there is one service to manage. Hobby for the submission and demo week, so the app does not sleep and no usage limit can stop it, then back to Free.                  |
| Folder structure | The default Laravel and Vue starter kit layout, with pages grouped by feature                                                                                | It is documented and familiar to every Laravel developer.                                                                                                                                                   |
| Authorization    | Three fixed roles, checked on the server with middleware and policies                                                                                        | The permission tables stay unused until a customer needs custom permissions.                                                                                                                                |
| Company data     | One database. Every business table has a `tenant_id`, filtered by a global scope and linked with composite foreign keys                                      | It is the simplest model that keeps companies apart, and tests can prove it. PostgreSQL refuses a link to another company's row.                                                                            |
| Photos           | The local disk in development. In production, a private Railway Bucket: the photo route checks access, then redirects to a link that expires after 5 minutes | On the Free plan, PostgreSQL uses the project's only volume (0.5 GB). A bucket survives deployments, works with Laravel's S3 driver, includes 10 GB-month on the Free plan, and downloads from it are free. |
