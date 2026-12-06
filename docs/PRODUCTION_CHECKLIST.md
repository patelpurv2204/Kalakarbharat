# Production checklist

## Before the first deploy

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain`
- [ ] `php artisan key:generate` once and keep `APP_KEY` safe (encryption of bank details/PAN depends on it)
- [ ] MySQL database created; `php artisan migrate --force` run
- [ ] `php artisan storage:link` (avatars are public; work files are private and served by route)
- [ ] SMTP credentials set (`MAIL_MAILER=smtp`, host, port, username, password, `MAIL_FROM_ADDRESS`)
- [ ] Queue worker running: `php artisan queue:work --tries=3 --timeout=90` under supervisor/systemd
- [ ] One cron entry: `* * * * * php artisan schedule:run`
- [ ] Razorpay **live** keys in `.env`; `php artisan razorpay:check` shows LIVE
- [ ] Webhook `https://your-domain/razorpay/webhook` registered for `payment.captured`; secret set
- [ ] `php artisan files:privatise` run on an existing install (then re-check a delivery download)
- [ ] HTTPS enforced; cookies `Secure`; `SESSION_SECURE_COOKIE=true`

## Cache & optimisation

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --no-dev --optimize-autoloader
npm ci && npm run build
```

After changing `.env` or routes: `php artisan optimize:clear`.

## Security

- [ ] Admin accounts use strong passwords; only `super_admin` can promote/demote
- [ ] Review each admin's page permissions (`/admin/users` → Edit pages)
- [ ] Uploads throttled (10/min), messages 30/min, login 5/min, reset 3/min
- [ ] Verify `/downloads/*` returns 403 for unrelated accounts
- [ ] Bank numbers/PAN masked outside admin payout + KYC screens
- [ ] Logs (`storage/logs`) not publicly served; database backups encrypted

## Operations

- [ ] Nightly MySQL backups + restore drill
- [ ] Queue failed-job monitoring (`php artisan queue:failed`, `queue:retry`)
- [ ] Uptime check on `/up` (health endpoint)
- [ ] Keep `docs/` and `README` with the deployed commit
