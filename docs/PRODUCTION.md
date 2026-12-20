# Production environment settings

The environment variables that a public server needs, on Railway or anywhere else. `.env.example` holds the values for local development only.

This repository is public. Enter real values in the hosting provider's settings, and never in a file here.

## Required

| Variable                | Value                              | Why                                                                                                                                  |
| ----------------------- | ---------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------ |
| `APP_NAME`              | `ITCMS`                            | Page titles, the email sender name and the name of the session cookie. Changing it signs everyone out.                               |
| `APP_ENV`               | `production`                       | Turns on the strong password rules and blocks commands that wipe the database. Use it for staging too.                               |
| `APP_DEBUG`             | `false`                            | With `true`, an error page can show passwords and keys to any visitor.                                                               |
| `APP_KEY`               | A new key, different in each place | Encrypts cookies and two-factor secrets. Print one with `php artisan key:generate --show`, and keep a copy in a password manager.    |
| `APP_URL`               | `https://` and the real domain     | Links in emails, and the domain that passkeys belong to. No slash at the end. Passkeys stop working if the domain changes.           |
| `DB_CONNECTION`         | `pgsql`                            | The only engine that the app is tested on.                                                                                           |
| `DB_URL`                | `${{Postgres.DATABASE_URL}}`       | Railway fills this in from its `Postgres` service. Elsewhere, set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`. |
| `SESSION_SECURE_COOKIE` | `true`                             | Sends the session cookie over HTTPS only. Behind a proxy, Laravel may not detect HTTPS by itself.                                    |
| `LOG_CHANNEL`           | `stderr`                           | Sends logs to the host's log viewer. Log files inside a container are lost on every deployment.                                      |
| `LOG_STDERR_FORMATTER`  | `\Monolog\Formatter\JsonFormatter` | Keeps each error on one line, which Railway recommends.                                                                              |
| `LOG_LEVEL`             | `info`                             | `debug` also logs the full text of emails while `MAIL_MAILER` is `log`.                                                              |

Sessions, cache and the queue already use the database by default, so they need no variables.

## Not needed yet

| Variables                  | When                                                                                                                    |
| -------------------------- | ----------------------------------------------------------------------------------------------------------------------- |
| `MAIL_*`                   | Phase 3, with real email. See the next section.                                                                         |
| `FILESYSTEM_DISK`, `AWS_*` | Phase 4, with work order photos.                                                                                        |
| `VITE_APP_NAME`            | Only to change the name in page titles. It is read by `npm run build`, so setting it on a running server has no effect. |

## Email before phase 3

A new account must confirm its email address before it can open the dashboard, and no real email is sent yet. On the private staging server only, set `LOG_LEVEL` to `debug` and copy the confirmation link from the logs.

Never do this with real users. Password reset links are logged the same way, so anyone who can read the logs could take over an account.

## Changing a value

`php artisan optimize` stores the settings in a cache, and the app ignores later changes until it runs again. On Railway, deploy again after changing a variable.

Check the result on the server:

```bash
php artisan about --only=environment
```

It must show `production`, debug mode `OFF` and the real domain.

## Replacing `APP_KEY`

For a planned change, do all of this in one deployment. Nobody is signed out, and two-factor authentication keeps working:

1. Put the old key in `APP_PREVIOUS_KEYS`, so values encrypted with it can still be read.
2. Put the old key in `PASSKEYS_USER_HANDLE_SECRET`, so each user keeps the same passkey identity.
3. Put the new key in `APP_KEY`.

If the key leaked, skip step 1, because the app accepts anything encrypted with a key in that list. Everyone is then signed out, and two-factor authentication must be reset for every account that uses it.

## Sources

- [Laravel: Deployment](https://laravel.com/docs/13.x/deployment)
- [Laravel: Encryption](https://laravel.com/docs/13.x/encryption)
- [Railway: Deploy a Laravel app](https://railway.com/guides/laravel)
- [Railway: Variables](https://docs.railway.com/variables)
