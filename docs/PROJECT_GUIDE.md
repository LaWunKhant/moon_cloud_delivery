# Project Guide

## Overview

Cloud Delivery is a secure PDF delivery workflow for sending one source document to multiple recipients without sharing one reusable download link.

The design goal is simple:

- sender uploads once
- each recipient gets a different token
- the real download requires inbox verification
- the final PDF is personalized to the recipient

## End-To-End Flow

### Sender side

1. User signs in through Laravel Fortify authentication.
2. User opens the transfer page.
3. User uploads a PDF, enters recipient email addresses, and optionally adds a message.
4. The app stores the original PDF on the `private` disk.
5. The app creates one `SecureTransfer` row.
6. The app creates one `SecureTransferRecipient` row per recipient.
7. Each recipient gets a unique link by email.

### Recipient side

1. Recipient opens the unique link.
2. The app confirms the token is still active.
3. Recipient requests a one-time verification code.
4. The app generates a 6-digit code, hashes it, stores its expiry, and emails it.
5. Recipient enters the code.
6. The app verifies the code and expiry.
7. The app generates a watermarked PDF with the recipient email on every page.
8. The personalized file is downloaded.

## Why The Flow Is Safer Than A Shared Link

- Every recipient receives a different token.
- The download step requires access to the recipient mailbox.
- The final PDF is marked with the recipient email address.
- Download activity is tracked per recipient.
- Access codes expire quickly.

## Routing Summary

### Sender routes

- `GET /transfer`
- `POST /transfer/send`

These require authentication.

### Recipient routes

- `GET /transfer/{token}`
- `POST /transfer/{token}/request-code`
- `POST /transfer/{token}/download`

These are public, but real access still depends on the emailed verification code.

## Important Files By Responsibility

### Request handling

- `app/Http/Controllers/SecureTransferController.php`

### Email delivery

- `app/Mail/SecureTransferMail.php`
- `app/Mail/SecureTransferAccessCodeMail.php`
- `resources/views/emails/secure_transfer.blade.php`
- `resources/views/emails/secure_transfer_access_code.blade.php`

### Data models

- `app/Models/SecureTransfer.php`
- `app/Models/SecureTransferRecipient.php`

### Frontend pages

- `resources/js/pages/SecureTransfer/Index.vue`
- `resources/js/pages/SecureTransfer/Gate.vue`

### Database

- `database/migrations/2026_03_12_024242_create_secure_transfers_table.php`
- `database/migrations/2026_03_12_024243_create_secure_transfer_recipients_table.php`
- `database/migrations/2026_03_12_120000_add_access_code_columns_to_secure_transfer_recipients_table.php`

### Test coverage

- `tests/Feature/SecureTransferTest.php`

## Setup Notes

### Database

The default `.env.example` is configured for SQLite.

Typical local setup:

```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
```

### Development

The easiest local command is:

```bash
composer run dev
```

This starts:

- Laravel app server
- queue listener
- log tailing
- Vite dev server

### Email

By default, mail is logged instead of delivered:

```env
MAIL_MAILER=log
```

If you need real testing, configure SMTP or a local mail catcher.

## Operational Notes

- Upload limit is `max:20480`, which is 20 MB.
- Upload type is PDF only.
- Recipient token expiry is 7 days.
- Verification code expiry is 10 minutes.
- Code resend is rate-limited to once per minute.
- Watermarked files are generated dynamically into `storage/app/temp`.

## Common Development Tasks

### Run the secure transfer tests

```bash
php artisan test --compact tests/Feature/SecureTransferTest.php
```

### Run all Laravel tests

```bash
php artisan test
```

### Run frontend checks

```bash
npm run lint:check
npm run types:check
```

### Build production assets

```bash
npm run build
```

## Recommended First Read For New Contributors

1. `README.md`
2. `AGENT.md`
3. `tests/Feature/SecureTransferTest.php`
4. `app/Http/Controllers/SecureTransferController.php`
5. `resources/js/pages/SecureTransfer/Index.vue`
6. `resources/js/pages/SecureTransfer/Gate.vue`
