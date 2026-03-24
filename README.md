# Cloud Delivery

Cloud Delivery is a secure PDF delivery app built with Laravel 12, Inertia, and Vue 3.

It lets an authenticated sender upload one PDF, send isolated links to multiple recipients, verify each recipient through a one-time email code, and deliver a personalized watermarked PDF per recipient.

## What This App Does

- Upload one PDF from the sender dashboard.
- Create one `secure_transfer_recipients` record per recipient email.
- Send each recipient a unique secure link.
- Require the recipient to request a 6-digit access code by email.
- Generate a watermarked PDF copy at download time.
- Track recipient verification and download timestamps.

## Main Flow

1. A logged-in user opens `/transfer`.
2. The sender uploads a PDF and enters one or more recipient emails.
3. The app stores the original file on the `private` disk.
4. The app creates one recipient row and one token per email address.
5. Each recipient receives an email with a personal secure link.
6. The recipient opens the link and requests a one-time access code.
7. The code is emailed to the same recipient address.
8. After the correct code is submitted, the app generates and downloads a watermarked PDF copy.

## Stack

- PHP 8.2
- Laravel 12
- Laravel Fortify
- Inertia.js 2
- Vue 3 + TypeScript
- Tailwind CSS 4
- SQLite by default
- TCPDF + FPDI for PDF watermarking

## Quick Start

### 1. Install dependencies

```bash
composer install
npm install
```

### 2. Prepare environment

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Create the database

If you want to use the default SQLite setup:

```bash
touch database/database.sqlite
php artisan migrate
```

### 4. Run the app

For local development with server, queue listener, logs, and Vite together:

```bash
composer run dev
```

If you prefer separate commands:

```bash
php artisan serve
php artisan queue:listen --tries=1 --timeout=0
npm run dev
```

## Mail Setup

The default `.env.example` uses:

```env
MAIL_MAILER=log
```

That means emails are written to the log instead of being delivered. For real testing, change the mail settings in `.env` to a working SMTP or local mail catcher.

Useful options:

- Local testing with logs: keep `MAIL_MAILER=log`
- Local inbox testing: use Mailpit, Mailhog, or SMTP
- Real delivery: configure your SMTP provider

## Important Commands

```bash
composer run dev
php artisan migrate
php artisan test --compact tests/Feature/SecureTransferTest.php
npm run build
npm run lint:check
npm run types:check
```

## Key Files

- `routes/web.php` - secure transfer routes
- `app/Http/Controllers/SecureTransferController.php` - upload, mail, code, and download flow
- `app/Mail/SecureTransferMail.php` - secure link email
- `app/Mail/SecureTransferAccessCodeMail.php` - one-time code email
- `app/Models/SecureTransfer.php` - transfer model
- `app/Models/SecureTransferRecipient.php` - per-recipient tracking model
- `resources/js/pages/SecureTransfer/Index.vue` - sender UI
- `resources/js/pages/SecureTransfer/Gate.vue` - recipient verification UI
- `tests/Feature/SecureTransferTest.php` - main feature coverage

## Data Model Overview

### `secure_transfers`

- `sender_id`
- `original_filename`
- `stored_filename`
- `message`

### `secure_transfer_recipients`

- `transfer_id`
- `recipient_email`
- `token`
- `access_code_hash`
- `access_code_sent_at`
- `access_code_expires_at`
- `verified_at`
- `expires_at`
- `downloaded`
- `downloaded_at`

## Notes And Limitations

- Only PDF uploads are accepted.
- Upload size is limited to 20 MB.
- Recipient links expire after 7 days.
- Access codes expire after 10 minutes.
- A new code cannot be requested more than once per minute.
- Original files are stored on the `private` disk.
- The personalized PDF is generated only when the recipient downloads it.

## Related Docs

- See [AGENT.md](AGENT.md) for future agent context and architecture notes.
- See [docs/PROJECT_GUIDE.md](docs/PROJECT_GUIDE.md) for a fuller English explanation.
- See [docs/PROJECT_GUIDE.ja.md](docs/PROJECT_GUIDE.ja.md) for the Japanese guide.
