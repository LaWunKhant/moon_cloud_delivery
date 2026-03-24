# AGENT.md

## Purpose

This file is a fast orientation guide for future coding agents working in this repository.

Read this first, then read:

1. `README.md`
2. `docs/PROJECT_GUIDE.md`
3. `app/Http/Controllers/SecureTransferController.php`
4. `tests/Feature/SecureTransferTest.php`

## Project Summary

This repository is a Laravel 12 secure document delivery app.

Core behavior:

- Sender must be authenticated.
- Sender uploads a PDF.
- Each recipient gets an isolated record and unique token.
- Recipient must request a one-time code through the same email inbox.
- Correct code unlocks a personalized watermarked PDF.

## Tech Stack

- Laravel 12
- PHP 8.2
- Inertia.js 2
- Vue 3 + TypeScript
- Tailwind CSS 4
- Laravel Fortify authentication
- SQLite default local database
- TCPDF + FPDI for PDF processing

## Where The Main Logic Lives

### Backend

- `routes/web.php`
  - Authenticated sender routes:
    - `GET /transfer`
    - `POST /transfer/send`
  - Public recipient routes:
    - `GET /transfer/{token}`
    - `POST /transfer/{token}/request-code`
    - `POST /transfer/{token}/download`

- `app/Http/Controllers/SecureTransferController.php`
  - `index()` renders sender page
  - `send()` validates upload and creates recipient-specific deliveries
  - `gate()` renders recipient verification page
  - `requestCode()` generates and mails a 6-digit code
  - `download()` verifies code and returns personalized PDF
  - `watermarkPdf()` stamps recipient email on every page

- `app/Mail/SecureTransferMail.php`
  - Sends the initial secure link email

- `app/Mail/SecureTransferAccessCodeMail.php`
  - Sends the 6-digit access code

### Frontend

- `resources/js/pages/SecureTransfer/Index.vue`
  - Sender upload form
  - Multiple recipient inputs
  - Flash/success/error display

- `resources/js/pages/SecureTransfer/Gate.vue`
  - Recipient verification UI
  - Requests verification code
  - Submits code
  - Downloads final PDF through `fetch`

### Tests

- `tests/Feature/SecureTransferTest.php`
  - Best first file to read before changing the secure transfer flow
  - Covers send, code request, invalid code, and valid download flow

## Data Model

### `SecureTransfer`

Represents one uploaded source file from one sender.

Fields:

- `sender_id`
- `original_filename`
- `stored_filename`
- `message`

### `SecureTransferRecipient`

Represents one recipient-specific delivery path.

Fields:

- `recipient_email`
- `token`
- `access_code_hash`
- `access_code_sent_at`
- `access_code_expires_at`
- `verified_at`
- `expires_at`
- `downloaded`
- `downloaded_at`

Important concept:

- One uploaded PDF can create many `SecureTransferRecipient` rows.
- Security state is isolated per recipient.

## Local Runbook

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
composer run dev
```

## Mail Behavior

Default local config writes mail to logs.

If testing end-to-end email behavior, check `.env` and confirm:

- `MAIL_MAILER`
- `MAIL_HOST`
- `MAIL_PORT`
- `MAIL_USERNAME`
- `MAIL_PASSWORD`
- `MAIL_FROM_ADDRESS`

## Important Security Behavior

- Upload is limited to PDF only.
- Link expiry is enforced in `activeRecipient()`.
- Access code expiry is enforced in `download()`.
- Access code is stored as a hash, not plain text.
- Successful download clears the code hash and expiry fields.
- Watermark uses recipient email to identify the delivered copy.

## Known Implementation Notes

- `send()` uses inline request validation, not a Form Request.
- Mail sending is synchronous in the controller right now.
- Watermarked files are created under `storage/app/temp`.
- Download response deletes the generated temporary file after send.
- Recipient access is public by token, but still protected by emailed access code.

## Recommended Read Order For Changes

1. `tests/Feature/SecureTransferTest.php`
2. `routes/web.php`
3. `app/Http/Controllers/SecureTransferController.php`
4. Mail classes and Blade mail views
5. Sender and recipient Vue pages

## Safe Change Areas

- UI polish in sender or recipient pages
- Email wording and templates
- Validation messages
- Additional tests
- Operational docs

## Higher-Risk Change Areas

- Token generation and recipient lookup
- Access code validation
- Download response handling
- PDF watermark generation
- Mail delivery timing and queue behavior

## Before Finishing A Change

Run the smallest relevant tests first:

```bash
php artisan test --compact tests/Feature/SecureTransferTest.php
```

Then, if frontend behavior changed, also consider:

```bash
npm run lint:check
npm run types:check
```
