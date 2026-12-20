# Contributing

`main` is protected. Every change goes through a branch and a pull request, and the `ci` check must pass before merging.

## Workflow

1. Start from an up-to-date `main`:

    ```bash
    git switch main
    git pull
    git switch -c feat/work-orders
    ```

2. Make the change in small commits.
3. Run the same checks as CI. The tests need PostgreSQL:

    ```bash
    docker compose up -d --wait
    composer ci:check
    ```

    If formatting fails, run `npm run check:fix` for the frontend and `composer lint` for PHP.

4. Push the branch and open a pull request:

    ```bash
    git push -u origin HEAD
    gh pr create
    ```

5. Merge with **Create a merge commit** once `ci` passes. GitHub deletes the remote branch automatically.
6. Clean up locally:

    ```bash
    git switch main
    git pull --prune
    git branch -d feat/work-orders
    ```

## Branch names and commit messages

Use one branch per topic. Branches and commits share the same prefixes:

| Prefix     | Use for                           | Branch example           | Commit example                     |
| ---------- | --------------------------------- | ------------------------ | ---------------------------------- |
| `feat`     | New functionality                 | `feat/work-orders`       | `feat: add work order list`        |
| `fix`      | Bug fixes                         | `fix/login-redirect`     | `fix: correct login redirect`      |
| `refactor` | Code changes without new behavior | `refactor/tenant-scopes` | `refactor: simplify tenant scopes` |
| `docs`     | Documentation                     | `docs/setup-guide`       | `docs: clarify database setup`     |
| `chore`    | Tooling and maintenance           | `chore/ci-cache`         | `chore: cache npm packages in CI`  |

## Database changes

- Do not edit a migration that has been merged into `main`. Add a new one.
- Mention in the pull request if existing data needs a backfill.
