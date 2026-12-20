# NexaCore Technologies Ltd

Company website and client portal built on Laravel 13 (PHP 8.4), Blade, Tailwind and Alpine.

- **Public site:** services, portfolio, blog with moderated comments, contact form and quote requests.
- **Client portal:** projects, documents, invoices with M-Pesa STK Push payment, and real-time chat.
- **Admin panel:** clients, projects, invoices (PDF + email), quotes, contact inbox, blog, portfolio, team, settings.

## Local development

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed      # admin: ADMIN_EMAIL / ADMIN_PASSWORD (default Admin@123!)
php artisan storage:link
composer run dev                # serves the app, queue worker and Vite together
```

Run the tests with `php artisan test`.

## Deploying to production

### 1. Environment

Copy `.env.example` to `.env` on the server, then set:

| Setting | Value |
| --- | --- |
| `APP_ENV` / `APP_DEBUG` | `production` / `false` |
| `APP_URL` | `https://your-domain` (HTTPS is required by M-Pesa) |
| `LOG_LEVEL` | `error` |
| `DB_*` | Production MySQL credentials |
| `MAIL_*` | Real SMTP credentials (for Gmail, use an app password) |
| `PUSHER_*` | Keys from a Pusher Channels app, for live chat |
| `MPESA_*` | Live Daraja keys, `MPESA_ENVIRONMENT=production`, and a random `MPESA_CALLBACK_SECRET` |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD` | The first admin account |

### 2. Install and build

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan key:generate          # first deploy only
php artisan migrate --force
php artisan db:seed --force       # first deploy only; run before caching config
php artisan storage:link
php artisan optimize              # caches config, routes, views and events
```

After any `.env` change, run `php artisan optimize` again. Cached config ignores the `.env` file.

Point the web server's document root at `public/`. Make `storage/` and `bootstrap/cache/` writable by the web server user.

### 3. Queue worker (required)

Emails, invoice PDFs and chat broadcasts are sent via the queue. Without a worker, nothing gets sent.

Example Supervisor config, saved as `/etc/supervisor/conf.d/nexacore-worker.conf`:

```ini
[program:nexacore-worker]
command=php /var/www/nexacore/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/nexacore/storage/logs/worker.log
stopwaitsecs=3600
```

After each deploy, run `php artisan queue:restart` so the workers load the new code.

On shared hosting without Supervisor, use this cron entry instead:
`* * * * * php /path/to/artisan queue:work --stop-when-empty`

### 4. Scheduler

```
* * * * * cd /var/www/nexacore && php artisan schedule:run >> /dev/null 2>&1
```

### 5. M-Pesa

- The callback URL is `MPESA_CALLBACK_URL`, which defaults to `${APP_URL}/api/mpesa/callback`. The app appends `?token=MPESA_CALLBACK_SECRET` to it automatically, and any callback without the correct token is rejected.
- A callback marks an invoice paid only when the amount paid covers the invoice total. Repeated callbacks are ignored.
- Test end to end in sandbox before switching `MPESA_ENVIRONMENT` to `production`.

### 6. Final checks

- `robots.txt` and the sitemap (`/sitemap.xml`) assume the domain `nexacoretech.co.ke`. Update `public/robots.txt` if yours is different.
- Log in as admin, open **Settings** and fill in the contact details and social links.
- The **Maintenance mode** toggle in Settings shows visitors a 503 page. Admins can still use the whole site, and `/login` stays reachable.
- Uploaded documents and chat attachments are stored privately in `storage/app/private`. Include that folder in your backups along with the database.
