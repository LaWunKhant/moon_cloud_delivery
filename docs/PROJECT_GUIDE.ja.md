# Cloud Delivery プロジェクト説明

## 概要

Cloud Delivery は、1 つの PDF を複数の宛先へ安全に配布するための Laravel アプリです。

このアプリでは、送信者が PDF を 1 回アップロードすると、受信者ごとに別々のリンクが発行されます。さらに、受信者はメールで届く 6 桁の認証コードを入力しないと最終ファイルをダウンロードできません。

最終的に配布される PDF には、受信者のメールアドレスを透かしとして入れる仕組みがあります。

## このアプリの目的

- 1 つの共有リンクを複数人で使い回さない
- 宛先ごとにアクセス状態を分離する
- 本当にそのメール受信者が開いているか確認する
- ダウンロード後の PDF を受信者単位で識別できるようにする

## 処理の流れ

### 送信者側

1. ログイン済みユーザーが `/transfer` を開く
2. PDF をアップロードする
3. 宛先メールアドレスを 1 件以上入力する
4. 必要ならメッセージも入力する
5. アプリが元 PDF を `private` ディスクに保存する
6. `secure_transfers` に 1 件作成する
7. 宛先ごとに `secure_transfer_recipients` を作成する
8. 宛先ごとに別々の安全なリンクをメール送信する

### 受信者側

1. メール内の専用リンクを開く
2. トークンが有効期限内か確認する
3. 認証コード送信ボタンを押す
4. アプリが 6 桁コードを生成し、ハッシュ化して保存する
5. 同じメールアドレスに認証コードを送る
6. 受信者がコードを入力する
7. 正しい場合だけ PDF を受信者向けに透かし入りで生成する
8. その受信者専用の PDF をダウンロードする

## 主な技術スタック

- PHP 8.2
- Laravel 12
- Laravel Fortify
- Inertia.js 2
- Vue 3 + TypeScript
- Tailwind CSS 4
- SQLite
- TCPDF / FPDI

## 重要ファイル

### ルーティング

- `routes/web.php`

### メイン処理

- `app/Http/Controllers/SecureTransferController.php`

### メール送信

- `app/Mail/SecureTransferMail.php`
- `app/Mail/SecureTransferAccessCodeMail.php`
- `resources/views/emails/secure_transfer.blade.php`
- `resources/views/emails/secure_transfer_access_code.blade.php`

### モデル

- `app/Models/SecureTransfer.php`
- `app/Models/SecureTransferRecipient.php`

### 画面

- `resources/js/pages/SecureTransfer/Index.vue`
- `resources/js/pages/SecureTransfer/Gate.vue`

### テスト

- `tests/Feature/SecureTransferTest.php`

## ローカル起動手順

### 1. 依存関係を入れる

```bash
composer install
npm install
```

### 2. `.env` を作る

```bash
cp .env.example .env
php artisan key:generate
```

### 3. SQLite を使う場合

```bash
touch database/database.sqlite
php artisan migrate
```

### 4. 開発サーバーを起動する

```bash
composer run dev
```

このコマンドで次がまとめて起動します。

- Laravel サーバー
- queue listener
- log tail
- Vite 開発サーバー

## メール設定

初期状態では `.env.example` に以下が入っています。

```env
MAIL_MAILER=log
```

この状態では本当にメール送信されず、ログに書かれるだけです。

実際に受信確認したい場合は、`.env` で SMTP または Mailpit / Mailhog などを設定してください。

## DB の考え方

### `secure_transfers`

送信者がアップロードした元ファイルを表します。

主な項目:

- `sender_id`
- `original_filename`
- `stored_filename`
- `message`

### `secure_transfer_recipients`

受信者ごとの配布状態を表します。

主な項目:

- `recipient_email`
- `token`
- `access_code_hash`
- `access_code_sent_at`
- `access_code_expires_at`
- `verified_at`
- `expires_at`
- `downloaded`
- `downloaded_at`

ポイント:

- 1 つの PDF に対して複数の受信者レコードが作られます
- 認証状態は受信者ごとに完全に分かれています

## セキュリティ上のポイント

- PDF のみアップロード可能
- ファイルサイズ上限は 20MB
- 受信者リンクは 7 日で期限切れ
- 認証コードは 10 分で期限切れ
- コード再送は 1 分に 1 回まで
- コードは平文ではなくハッシュで保存
- ダウンロード成功後はコード情報をクリア
- 配布 PDF には受信者メールアドレスの透かしを入れる

## よく使うコマンド

```bash
composer run dev
php artisan migrate
php artisan test --compact tests/Feature/SecureTransferTest.php
npm run lint:check
npm run types:check
npm run build
```

## 次回すぐ理解するためのおすすめ読書順

1. `README.md`
2. `AGENT.md`
3. `docs/PROJECT_GUIDE.md`
4. `tests/Feature/SecureTransferTest.php`
5. `app/Http/Controllers/SecureTransferController.php`
