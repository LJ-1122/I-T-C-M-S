# Production environment settings

The environment variables that a public server needs, on Railway or anywhere else, and how TickLink runs on Railway. `.env.example` holds the values for local development only.

This repository is public. Enter real values in the hosting provider's settings, and never in a file here.

## Required

| Variable                | Value                              | Why                                                                                                                                  |
| ----------------------- | ---------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------ |
| `APP_NAME`              | `TickLink`                         | Page titles, the email sender name and the name of the session cookie. Changing it signs everyone out.                               |
| `APP_ENV`               | `production`                       | Turns on the strong password rules and blocks commands that wipe the database. Use it for staging too.                               |
| `APP_DEBUG`             | `false`                            | With `true`, an error page can show passwords and keys to any visitor.                                                               |
| `APP_KEY`               | A new key, different in each place | Encrypts cookies and two-factor secrets. Print one with `php artisan key:generate --show`, and keep a copy in a password manager.    |
| `APP_URL`               | `https://` and the real domain     | Links in emails, and the domain that passkeys belong to. No slash at the end. Passkeys stop working if the domain changes.           |
| `DB_CONNECTION`         | `pgsql`                            | The only engine that the app is tested on.                                                                                           |
| `DB_URL`                | `${{Postgres.DATABASE_URL}}`       | Railway fills this in from its `Postgres` service. Elsewhere, set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`. |
| `SESSION_SECURE_COOKIE` | `true`                             | Sends the session cookie over HTTPS only, even if HTTPS detection fails.                                                             |
| `LOG_CHANNEL`           | `stderr`                           | Sends logs to the host's log viewer. Log files inside a container are lost on every deployment.                                      |
| `LOG_STDERR_FORMATTER`  | `\Monolog\Formatter\JsonFormatter` | Keeps each error on one line, which Railway recommends.                                                                              |
| `LOG_LEVEL`             | `info`                             | `debug` also logs the full text of emails while `MAIL_MAILER` is `log`.                                                              |

Sessions, cache and the queue already use the database by default, so they need no variables.

## Not needed yet

| Variables       | When                                                                                                                    |
| --------------- | ----------------------------------------------------------------------------------------------------------------------- |
| `MAIL_*`        | Phase 7, with real email. See the next section.                                                                         |
| `AWS_*`         | Phase 5, with work order photos. They hold the credentials of the private Railway Bucket.                               |
| `VITE_APP_NAME` | Only to change the name in page titles. It is read by `npm run build`, so setting it on a running server has no effect. |

## Email before phase 7

A company that registers must confirm the Company Admin's email address before it can open the dashboard, and no real email is sent yet. Accounts that the Company Admin creates count as verified. While only the team and the project reviewers use the server, set `LOG_LEVEL` to `debug` for a registration and copy the confirmation link from the logs, then set it back to `info`.

Never do this with real users. Password reset links are logged the same way, so anyone who can read the logs could take over an account.

## Railway Free plan

The app starts on the Free plan. Its limits shape the setup:

| Limit          | Free plan                                                                                                                    | What it means for TickLink                                                                             |
| -------------- | ---------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------ |
| Memory         | 0.5 GB per service                                                                                                           | The Docker image is tested locally with 512 MB.                                                        |
| Usage          | $5 of credit a month, which does not roll over                                                                               | When it runs out, Railway stops the app. Check the usage every week.                                   |
| Volumes        | One volume of 0.5 GB per project                                                                                             | PostgreSQL keeps its data on it, so photos go to a bucket.                                             |
| Buckets        | Private and S3-compatible, 10 GB-month included, free downloads                                                              | Work order photos. A photo route checks access, then redirects to a link that expires after 5 minutes. |
| Sleeping       | A service sleeps 5 to 10 minutes after its last outbound traffic. The first request wakes it, and it may get a 502 response. | The first visit after a quiet period is slow.                                                          |
| Health checks  | A sleeping service is checked only during a deployment                                                                       | An external uptime check covers the rest of the time.                                                  |
| Logs           | Kept for 3 days                                                                                                              | Copy any log you need to keep longer.                                                                  |
| Custom domains | None                                                                                                                         | `APP_URL` is the Railway domain.                                                                       |
| Uploads        | A request body must finish uploading within 5 minutes. The docs state no size limit.                                         | PHP's limits in the Docker image decide the size: each photo can be up to 10 MB.                       |

For the submission and demo week, upgrade to the Hobby plan, so the app does not sleep and no usage limit can stop it. Go back to the Free plan afterwards.

## Deploying

- Railway deploys from `main` only. In the service settings, turn on **Wait for CI**: Railway then waits for the GitHub Actions `tests` workflow, which runs on every push to `main`, and skips the deployment if it fails.
- Set the health check path to `/up`, which Laravel provides. Railway makes a new deployment live only after `/up` returns a 2xx response. The checks come from `healthcheck.railway.app`.
- A service with a volume has a short downtime on every deployment, even with a health check.

## HTTPS behind the proxy

Railway's proxy receives the HTTPS request and passes it to the app over plain HTTP. Without trusting the proxy, Laravel generates `http://` links, and the browser blocks the JS and CSS files as mixed content. `bootstrap/app.php` therefore trusts it:

- **Any proxy address (`*`)**: Railway's docs give no fixed address range for the proxy. This is safe only while visitors cannot reach the app without passing through it.
- **`X-Forwarded-Proto`**: tells Laravel that the visitor used HTTPS.
- **`X-Real-IP`**: holds the visitor's IP address, which the registration and sign-in rate limits and the `sessions` table use. Laravel does not read this header, so the `UseRealIpHeader` middleware copies a valid address from it to `X-Forwarded-For`.
- **`X-Forwarded-For`**: the header that Laravel reads the visitor's IP address from. Without a valid `X-Real-IP`, it is used as it arrives.
- **Not `X-Forwarded-Host`**: the app does not need it, and trusting it could let a visitor change the domain in generated links.

Using `X-Real-IP` is safe only behind a proxy that overwrites the value a visitor sends. Railway's docs list the header but do not promise to overwrite a forged value. Check it after the first deployment, and again whenever the hosting or the proxy changes, for example when a CDN is added in front of Railway: send a request to `/login` with a fake `X-Real-IP`, then read `ip_address` in the newest row of the `sessions` table. It must be your own public IP address, not the fake one.

## Backups

- PostgreSQL keeps its data on a volume. Railway can back up a volume manually or on a daily, weekly or monthly schedule. A daily backup is kept for 6 days.
- Railway's docs do not say whether the Free plan can schedule backups. Check the database's **Backups** tab when deploying. If it can, turn on the daily schedule. If it cannot, take a manual backup before every deployment that runs a migration.
- Restore one backup into a test database once, to prove that it works.
- Keep backups on Railway or on a team member's computer, never in the repository or in GitHub Actions artifacts: the repository is public.

## Monitoring

- **Logs**: Railway's log viewer, with `LOG_CHANNEL=stderr`.
- **Health check**: `/up` at every deployment.
- **Uptime**: an external service requests `/up` every 5 minutes and emails the team when it fails.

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

- [Railway: Pricing](https://railway.com/pricing)
- [Railway: Free plan](https://docs.railway.com/reference/pricing/free-trial)
- [Railway: Volumes](https://docs.railway.com/reference/volumes)
- [Railway: Backups](https://docs.railway.com/reference/backups)
- [Railway: Buckets](https://docs.railway.com/guides/storage-buckets)
- [Railway: Serverless](https://docs.railway.com/reference/app-sleeping)
- [Railway: Health checks](https://docs.railway.com/guides/healthchecks)
- [Railway: GitHub autodeploys](https://docs.railway.com/guides/github-autodeploys)
- [Railway: Specs and limits](https://docs.railway.com/networking/public-networking/specs-and-limits)
- [Laravel: Trusted proxies](https://laravel.com/docs/13.x/requests#configuring-trusted-proxies)
- [Laravel: Deployment](https://laravel.com/docs/13.x/deployment)
- [Laravel: Encryption](https://laravel.com/docs/13.x/encryption)
- [Railway: Deploy a Laravel app](https://railway.com/guides/laravel)
- [Railway: Variables](https://docs.railway.com/variables)
