# TickLink specification

The product rules for TickLink. Treat every rule here as a requirement. The order of work is in [ROADMAP.md](ROADMAP.md).

To change a rule, agree on it as a team first, then update this file in the same pull request as the code.

## Names

- **TickLink** is the product name. Everything users see says TickLink: page titles, emails and the Welcome page.
- **ITCMS** is only the name of the repository and its folder. The two names are meant to differ. Keep both.
- The domain word is **work order**. In code it is `WorkOrder` and `work_orders`, because Laravel's queue already owns the `jobs` table and the `App\Jobs` folder.

## What TickLink is

TickLink is a SaaS for telecom contracting companies. Many companies use one installation.

1. The platform operator issues a single-use invitation code with `php artisan company-invitations:issue`.
2. A company representative registers the company with that code.
3. The person who registers becomes the company's **Company Admin**. Every other account in the company is created from there.

## Company isolation

- Companies are fully isolated. No user, screen, query or validation may show or change another company's data.
- Every user belongs to exactly one company.
- The company always comes from the signed-in user, never from the request.

How the code enforces it:

| Part               | Rule                                                                                                                                                                                                                                          |
| ------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Business tables    | Every business model uses the `BelongsToTenant` trait. Its global scope filters by the current company, it fills `tenant_id` on create, and it refuses a row for another company or a move to another company. `tenant_id` is never fillable. |
| No signed-in user  | `CurrentTenant` fails closed: it throws an error when no company is set. Commands, queued work and seeders set a company with `CurrentTenant::run()`.                                                                                         |
| The `users` table  | No global scope, because one on the sign-in model breaks loading the signed-in user. Lists use `User::query()->inCurrentTenant()`, and a user in a URL gives 404 outside the company. Test every user lookup, such as choosing a technician.  |
| Validation         | `exists` and `unique` rules skip the global scope. Use `TenantRule::exists()` and `TenantRule::unique()`, which add the `tenant_id` condition.                                                                                                |
| Links between rows | A table that points to another company-owned row uses a composite foreign key, such as `(tenant_id, team_id)` to `teams (tenant_id, id)`. PostgreSQL then refuses a link to another company's row, even if the PHP has a bug.                 |
| Photos             | Private storage, never public: the local disk in development, and a private Railway Bucket in production. A route serves each photo only after checking that the user may see its work order.                                                 |

One accepted exception: an email address is unique across the whole platform, because sign-in has no company field. A neutral "email taken" message is planned so that it does not reveal that the address exists in another company.

## Roles

There are three fixed roles: **Company Admin**, **Follow-up** and **Technician**. The server checks them with middleware and policies. Hiding a button is not protection.

The `permissions` and `role_permissions` tables stay unused until a customer needs custom permissions.

| Action                                       | Company Admin                        | Follow-up                     | Technician                   |
| -------------------------------------------- | ------------------------------------ | ----------------------------- | ---------------------------- |
| See work orders                              | All in the company                   | Their own team's only         | Only those assigned to them  |
| Create work orders                           | For any team                         | For their own team            | No                           |
| Edit work order details (NEW or ASSIGNED)    | Yes                                  | Their own team's              | No                           |
| Assign or reassign a technician              | Technicians of the work order's team | Technicians of their own team | No                           |
| Change a work order's team (NEW or ASSIGNED) | Yes                                  | No                            | No                           |
| Approve, return or cancel                    | Can step in                          | Main reviewer for their team  | No                           |
| Start, submit and resubmit                   | No                                   | No                            | Work orders assigned to them |
| Create staff accounts                        | Follow-up and Technician             | No                            | No                           |
| Manage teams                                 | Yes                                  | No                            | No                           |
| Manage job types                             | Yes                                  | No                            | No                           |

## Visibility: 404 and 403

- **404** for any record outside the user's visibility: another company's record, another team's work order for a Follow-up, or a work order not assigned to the technician.
- **403** when the user can see the record but may not perform the action.

The tenant scope gives the 404 for another company. Within a company, policies give it: they return `Response::denyAsNotFound()` for a record the user may not see, and a normal deny for an action they may not take.

## Staff accounts

- The Company Admin creates Follow-up and Technician accounts with a temporary password.
- The user must change the password at first sign-in, before anything else.
- No email is sent, so an account the Company Admin creates counts as verified.
- A user cannot delete their own account. A full deactivation system comes later.

## Teams

- A team is one Follow-up and their technicians.
- Every team has exactly one Follow-up. A Follow-up leads at most one team. A technician belongs to at most one team.
- A Follow-up or technician without a team is allowed. A technician without a team cannot be given work orders.
- Each work order belongs to a team. It stores the team, not the Follow-up. When a team's Follow-up is replaced, the team's open work orders go to the new Follow-up without moving any data.
- A technician cannot move to another team while they have work orders in ASSIGNED, IN_PROGRESS or RETURNED, which the Company Admin must reassign first, or in SUBMITTED, which the Follow-up must review first. The error lists both groups.

## Job types

- Each company has its own job types. A job type has only a name.
- Every work order requires a job type.
- The Company Admin manages job types.

## Work order life cycle

| From                                 | To          | Who                                        | Condition                                                |
| ------------------------------------ | ----------- | ------------------------------------------ | -------------------------------------------------------- |
| NEW                                  | ASSIGNED    | Company Admin, or the team's Follow-up     | Assign a technician                                      |
| ASSIGNED, IN_PROGRESS                | ASSIGNED    | Company Admin, or the team's Follow-up     | Reassign to another technician                           |
| ASSIGNED                             | IN_PROGRESS | The assigned technician                    | Presses Start                                            |
| IN_PROGRESS                          | SUBMITTED   | The assigned technician                    | Notes and at least one photo in the current round        |
| SUBMITTED                            | APPROVED    | The team's Follow-up, or the Company Admin | Final                                                    |
| SUBMITTED                            | RETURNED    | The team's Follow-up, or the Company Admin | Reason required                                          |
| RETURNED                             | SUBMITTED   | The assigned technician                    | Notes and at least one photo in the new round            |
| RETURNED                             | RETURNED    | Company Admin, or the team's Follow-up     | Reassign to another technician, who starts a fresh round |
| NEW, ASSIGNED, IN_PROGRESS, RETURNED | CANCELLED   | Company Admin, or the team's Follow-up     | Final, reason required                                   |

- The server refuses every other transition.
- A work order has one technician. Several technicians is future work.
- The technician must belong to the work order's team. To use a technician of another team, the Company Admin first changes the work order's team, then assigns. The team can change only in NEW and ASSIGNED. In ASSIGNED, the Company Admin picks a technician of the new team in the same step, and the status stays ASSIGNED. One history entry records both the team and the technician change.
- Every transition and reassignment writes a history row: from, to, user, time and reason. A reassignment also records the previous and the new technician.
- Two people acting on the same work order at once cannot both succeed: each transition locks the row and checks the current status.

## Editing work order details

- Details can be edited only in NEW and ASSIGNED, by the Company Admin or the team's Follow-up.
- Every edit is logged: who, when, and each changed field with its old and new value.
- From IN_PROGRESS on, details are locked.

## Photos and submission rounds

- Notes and photos belong to a submission round. Start opens round 1, and RETURNED opens the next round.
- Reassigning in IN_PROGRESS or RETURNED closes the previous technician's unsubmitted round as **abandoned**. Its photos are kept and shown to the Company Admin and the Follow-up in the work order's history, and it never counts as a submission. The new technician starts a fresh, empty round.
- The technician may add and delete photos of the current round until it is submitted.
- A submitted round is frozen. Earlier rounds, with their notes and photos, stay visible.
- Photos are never deleted automatically.
- Each photo is an image of up to 10 MB, so that phone photos of 3 to 8 MB fit.

## Settings

- The default language is English. Arabic is also available, and it is right to left.
- Times are stored in UTC and shown in Asia/Amman.
- A demo seeder creates two invented companies. Never use real company names, because the repository is public. Each company has teams, a technician without a team, and work orders in every status with their history. The seeder refuses to run in production.

## Tests every feature needs

- Each role, including the cases it is refused.
- A user from another company who changes an ID in the URL gets 404.
- Assigning a technician from another company is refused.
- A Follow-up assigning a technician from another team in the same company is refused.

## Future work

- Several technicians per work order, each with their own result.
- Approval levels per job type, with a snapshot saved on each work order when it is created.
- Invitation links for staff accounts, which need real email.
- Deactivating accounts instead of deleting them.

## Use case diagram

[docs/diagrams/use-cases.svg](diagrams/use-cases.svg) summarizes these rules. Where the two differ, this file wins.
