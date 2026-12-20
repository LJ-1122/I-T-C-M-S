# Roadmap

The order of work for ITCMS. Each task is one branch and one pull request, and the pull request that finishes a task also ticks it here.

## Phase 1: Foundation

- [x] Send each user to the dashboard of their role (#9)
- [x] Use PostgreSQL in development, tests and CI (#10)
- [x] Document the production environment settings and set the application name
- [ ] Remove the starter kit installer, demo data and unused components
- [ ] Generate HTTPS links behind a hosting proxy
- [ ] Show only the user's own role in the sidebar, and define role names in one enum

## Phase 2: Private staging

- [ ] Build a production Docker image and test it locally with 512 MB of memory
- [ ] Deploy it to Railway with its own PostgreSQL database, for the team only

## Phase 3: Accounts

- [ ] Let the Company Admin add Follow-up and Technician accounts
- [ ] Apply the company status and account deletion rules
- [ ] Share only the user fields that the pages need
- [ ] Send real email from our own domain

## Phase 4: Work orders

- [ ] Create a work order, with each company's data isolated from the first table
- [ ] Assign it to a technician
- [ ] Submit the completed work, with photos in object storage
- [ ] Review it: approve or return

## Phase 5: Pilot and production

- [ ] Prepare a test account for each role and collect feedback from a first company
- [ ] Move to a paid plan with automatic backups and error monitoring

Nobody outside the team tests the app before phase 4 is complete, because until then there is no full job to try.

## Decisions

| Topic            | Decision                                                                         | Reason                                                                                         |
| ---------------- | -------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| Database         | PostgreSQL 18 everywhere                                                         | A failed migration rolls back completely. It also needs little memory and most hosts offer it. |
| Docker           | Only the database locally, and an image of the whole app for deployment          | PHP and Vite stay fast and simple on Windows.                                                  |
| Hosting          | Railway, with the app and its database in one project                            | They talk over a private network, and there is one service to manage.                          |
| Folder structure | The default Laravel and Vue starter kit layout, with pages grouped by feature    | It is documented and familiar to every Laravel developer.                                      |
| Authorization    | Three fixed roles, checked on the server with middleware and policies            | The permission tables stay unused until a customer needs custom permissions.                   |
| Company data     | One database. Every business table has a `tenant_id`, filtered by a global scope | It is the simplest model that keeps companies apart, and tests can prove it.                   |
