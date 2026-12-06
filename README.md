# Kalakar Bharat

A Laravel 12 marketplace where **brands** post kaam (creative briefs), **creators** apply and deliver,
and the **platform** holds the budget in escrow and releases it after the brand approves the work.
Money moves through Razorpay; withdrawals are paid out manually by the platform team.

## Stack

- PHP 8.2 · Laravel 12 · Blade + Tailwind 4 / hand-written dashboard CSS
- MySQL (MariaDB works) · database queue, cache and sessions
- Razorpay Orders + webhook (escrow funding, top-ups)
- PHPUnit feature tests on SQLite in memory

## Roles & permissions

| Role | What they do |
| --- | --- |
| **Creator** | Build a public card, browse funded kaam, apply, deliver milestones/files, message the brand, request withdrawals |
| **Brand** | Post kaam, fund it, review proposals, hire one creator, manage milestones, approve work, review the creator |
| **Admin** | Dashboard, users, reports, categories, escrow payouts, payout requests, KYC review, settings |

Admins have an `admin_role` (`super_admin`, `manager`, `finance`, `support`) plus optional per-page
overrides set by a super admin. Every admin route is gated by `admin.can:<section>`.

## Main flows

1. **Post → fund → hire.** A brand posts a kaam (unfunded kaam is invisible to creators), pays the
   budget through Razorpay, then reviews proposals. The first proposal holds the kaam for one hour.
   Accepting a creator opens a conversation and can require a top-up when the agreed rate exceeds the
   funded budget.
2. **Deliver → approve → release.** The creator updates milestones and uploads work (private storage).
   The brand approves the finished work; the platform releases escrow, which credits the creator.
3. **Withdraw.** A creator saves verified UPI/bank details, requests at least ₹1,000, and the platform
   approves and marks it paid with a UTR reference. Creators receive the full requested amount.
4. **Messaging.** One thread per brand/creator/campaign, opened automatically on hire. Participants only;
   admins with `user-details` may read but never write. Unread counts appear in the sidebar.
5. **Notifications.** In-app bell + page, per-event preferences (in-app/email), optional daily digest.

## Local setup

```bash
composer install
cp .env.example .env            # remove the leading [TEMPLATE] line if your editor keeps it
php artisan key:generate
# create the database named in .env, then:
php artisan migrate --seed
npm install && npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Seeded logins (password `password`): `admin@example.com`, `finleap@example.com` (brand),
`codecraft@example.com` (brand), `priya@example.com` / `ritu@example.com` (creators).

Local mail uses `MAIL_MAILER=log`, so verification, reset and notification emails are written to
`storage/logs/laravel.log`. **Email verification is required** for posting kaam, applying, funding and
withdrawals — seeded accounts are pre-verified.

## Environment variables

See `.env.example` for the full annotated list. The ones that matter:

| Key | Purpose |
| --- | --- |
| `APP_URL` | Used in signed verification links, emails and redirects |
| `DB_*` | MySQL connection |
| `QUEUE_CONNECTION=database` | Queued mail and digest jobs |
| `MAIL_*` | SMTP in production; `log` locally |
| `RAZORPAY_KEY_ID` / `RAZORPAY_KEY_SECRET` | Live/test API keys |
| `RAZORPAY_WEBHOOK_SECRET` | HMAC secret for `/razorpay/webhook` |
| `RAZORPAY_FEE_PERCENT` | Platform commission (default 20%) |

## Razorpay setup

1. Create keys in Razorpay → Settings → API Keys and put them in `.env`.
2. Add the webhook `https://your-domain/razorpay/webhook` with the `payment.captured` event and copy
   its secret to `RAZORPAY_WEBHOOK_SECRET`.
3. Run `php artisan razorpay:check` to verify keys and reachability.

## Queue & scheduler

All mail is queued. Run a worker in production:

```bash
php artisan queue:work --tries=3 --timeout=90
```

Scheduled work (`routes/console.php`):

| Command | Cadence | What it does |
| --- | --- | --- |
| `campaigns:expire-claims` | every 5 min | reopens kaam whose one-hour proposal window lapsed |
| `campaigns:deadline-reminders --days=3` | daily 09:00 | warns brand + creator about close deadlines |
| `notifications:digest` | daily 08:00 | one email summary for people who opted in |
| `campaigns:cleanup --days=30` | daily 02:00 | closes kaam that was never funded |

One cron entry drives all of it:

```
* * * * * cd /path/to/kalakar-laravel && php artisan schedule:run >> /dev/null 2>&1
```

## Private files

Delivery and milestone uploads are stored on the private `local` disk and streamed through
`/downloads/deliveries/{id}` and `/downloads/milestones/{id}`. Only the uploading creator, the brand
running the kaam and permitted admins can download. Avatars stay public.

Existing installs should move old public files once:

```bash
php artisan files:privatise --dry-run
php artisan files:privatise
```

## Payout details & KYC

Creators save UPI or bank details plus an optional PAN. Bank account numbers and PANs are encrypted at
rest; screens show masked numbers except on the admin payout/KYC screens. Saving or changing details
resets verification and marks the profile `submitted`. Admins with the **KYC Review** permission verify
or reject with a note.

## Testing

```bash
php artisan test
vendor/bin/pint
```

Feature tests cover funding/escrow, messaging, verification, KYC, private downloads, scheduler commands,
notification preferences, digests, reviews, payouts and password reset. CI runs the suite on SQLite via
`.github/workflows/tests.yml`.

## Docker

```bash
cp .env.example .env && php artisan key:generate   # once, to create APP_KEY
docker compose up --build
```

`app` (port 8000), `mysql`, `queue` and `scheduler` use the same image; storage is a shared volume.
Migrations run when the app container starts. For real deployments read
[`docs/PRODUCTION_CHECKLIST.md`](docs/PRODUCTION_CHECKLIST.md).

## Project layout

```
app/Http/Controllers/{Admin,Brand,Creator}  role dashboards and money desk
app/Http/Controllers/                       shared flows, auth, messaging, uploads, downloads
app/Models/                                 Campaign, Application, Payment, PayoutRequest, Notification…
app/Policies/                               campaign, application, milestone, delivery, conversation access
app/Mail/                                   queued transactional mail
app/Console/Commands/                       scheduled jobs and one-off maintenance
resources/views/pages/                      Blade screens per role
routes/web.php · routes/console.php         HTTP routes and the schedule
```

## Not included

Refunds, escrow returns, chargebacks and disputes are intentionally out of scope. Escrow money is only
released to the creator after the brand approves the work.
