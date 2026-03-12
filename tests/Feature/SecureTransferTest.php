<?php

use App\Mail\SecureTransferAccessCodeMail;
use App\Mail\SecureTransferMail;
use App\Models\SecureTransfer;
use App\Models\SecureTransferRecipient;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

test('sending a secure transfer creates a unique recipient token for each email', function () {
    Storage::fake('private');
    Mail::fake();

    $sender = User::factory()->create();

    $response = $this
        ->actingAs($sender)
        ->post(route('transfer.send'), [
            'file' => UploadedFile::fake()->create('contract.pdf', 50, 'application/pdf'),
            'recipients' => ['mra@example.com', 'mrb@example.com'],
            'message' => 'Please review.',
        ]);

    $response->assertRedirect();

    $transfer = SecureTransfer::first();

    expect($transfer)->not->toBeNull();
    expect($transfer->recipients)->toHaveCount(2);
    expect($transfer->recipients->pluck('token')->unique())->toHaveCount(2);

    Mail::assertSent(SecureTransferMail::class, 2);
});

test('secure transfer mail renders recipient-specific content and attaches a generated notice pdf', function () {
    Storage::fake('private');

    $recipient = createSecureTransferRecipient([
        'recipient_email' => 'mra@example.com',
        'token' => 'recipient-token-a',
    ]);

    createSamplePdfForTransfer($recipient->transfer->stored_filename);

    $mailable = new SecureTransferMail(
        $recipient->transfer,
        $recipient,
        route('transfer.gate', $recipient->token),
    );

    $html = $mailable->render();

    expect($html)->toContain('mra@example.com');
    expect($html)->toContain(route('transfer.gate', $recipient->token));
    expect($html)->toContain('contract.pdf');

    $mailable->build();

    $reflection = new ReflectionMethod($mailable, 'buildNoticePdf');
    $reflection->setAccessible(true);
    $noticePdf = $reflection->invoke($mailable);

    expect($mailable->hasAttachedData($noticePdf, 'secure_transfer_notice.pdf', ['mime' => 'application/pdf']))->toBeTrue();
});

test('requesting an access code sends it only to the intended recipient email', function () {
    Mail::fake();

    $recipient = createSecureTransferRecipient();

    $response = $this->post(route('transfer.request-code', $recipient->token));

    $response->assertRedirect();

    $recipient->refresh();

    expect($recipient->access_code_hash)->not->toBeNull();
    expect($recipient->access_code_expires_at)->not->toBeNull();

    Mail::assertSent(SecureTransferAccessCodeMail::class, function (SecureTransferAccessCodeMail $mail) use ($recipient) {
        return $mail->hasTo($recipient->recipient_email)
            && $mail->recipient->is($recipient)
            && strlen($mail->accessCode) === 6;
    });
});

test('download is rejected when the verification code does not match the recipient token', function () {
    $recipient = createSecureTransferRecipient([
        'access_code_hash' => Hash::make('123456'),
        'access_code_sent_at' => now(),
        'access_code_expires_at' => now()->addMinutes(10),
    ]);

    $response = $this->from(route('transfer.gate', $recipient->token))
        ->post(route('transfer.download', $recipient->token), [
            'code' => '654321',
        ]);

    $response->assertRedirect(route('transfer.gate', $recipient->token));
    $response->assertSessionHasErrors('code');

    expect($recipient->fresh()->downloaded)->toBeFalse();
});

test('download returns a personalized pdf when the correct recipient code is provided', function () {
    $this->withoutExceptionHandling();

    Storage::fake('private');

    $recipient = createSecureTransferRecipient([
        'access_code_hash' => Hash::make('123456'),
        'access_code_sent_at' => now(),
        'access_code_expires_at' => now()->addMinutes(10),
    ]);

    createSamplePdfForTransfer($recipient->transfer->stored_filename);

    $response = $this->post(route('transfer.download', $recipient->token), [
        'code' => '123456',
    ]);

    $response->assertDownload('contract.pdf');

    $recipient->refresh();

    expect($recipient->downloaded)->toBeTrue();
    expect($recipient->downloaded_at)->not->toBeNull();
    expect($recipient->verified_at)->not->toBeNull();
    expect($recipient->access_code_hash)->toBeNull();
});

function createSecureTransferRecipient(array $recipientAttributes = []): SecureTransferRecipient
{
    $sender = User::factory()->create();

    $transfer = SecureTransfer::create([
        'sender_id' => $sender->id,
        'original_filename' => 'contract.pdf',
        'stored_filename' => 'contract-source.pdf',
        'message' => 'Secure contract',
    ]);

    return SecureTransferRecipient::create(array_merge([
        'transfer_id' => $transfer->id,
        'recipient_email' => 'mra@example.com',
        'token' => 'recipient-token-123',
        'expires_at' => now()->addDays(7),
        'downloaded' => false,
    ], $recipientAttributes));
}

function createSamplePdfForTransfer(string $storedFilename): void
{
    $path = Storage::disk('private')->path("secure_transfers/{$storedFilename}");

    if (! is_dir(dirname($path))) {
        mkdir(dirname($path), 0755, true);
    }

    $pdf = new TCPDF;
    $pdf->SetCreator('Pest');
    $pdf->SetAuthor('Tests');
    $pdf->SetTitle('Sample');
    $pdf->AddPage();
    $pdf->SetFont('helvetica', '', 12);
    $pdf->Write(0, 'Sample secure transfer PDF');
    $pdf->Output($path, 'F');
}
