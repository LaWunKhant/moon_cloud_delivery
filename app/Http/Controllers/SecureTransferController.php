<?php

namespace App\Http\Controllers;

use App\Mail\SecureTransferAccessCodeMail;
use App\Mail\SecureTransferMail;
use App\Models\SecureTransfer;
use App\Models\SecureTransferRecipient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use setasign\Fpdi\Tcpdf\Fpdi;
use Throwable;

class SecureTransferController extends Controller
{
    // Show upload form
    public function index()
    {
        return Inertia::render('SecureTransfer/Index');
    }

    // Handle file upload + send emails
    public function send(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf|max:20480',
            'recipients' => 'required|array|min:1',
            'recipients.*' => 'email',
            'message' => 'nullable|string|max:500',
        ]);

        $file = $request->file('file');
        $storedName = Str::uuid().'.pdf';
        $file->storeAs('secure_transfers', $storedName, 'private');

        $transfer = SecureTransfer::create([
            'sender_id' => auth()->id(),
            'original_filename' => $file->getClientOriginalName(),
            'stored_filename' => $storedName,
            'message' => $request->message,
        ]);

        $allRecipients = collect($request->recipients)
            ->map(fn (string $email) => strtolower(trim($email)))
            ->filter()
            ->unique()
            ->values()
            ->all();

        [$sentRecipients, $failedRecipients] = $this->sendTransferEmails($transfer, $allRecipients);

        if (count($failedRecipients) === 0) {
            return back()->with('success', sprintf(
                'All %d secure email%s %s sent successfully.',
                count($sentRecipients),
                count($sentRecipients) === 1 ? '' : 's',
                count($sentRecipients) === 1 ? 'was' : 'were',
            ));
        }

        if (count($sentRecipients) === 0) {
            return back()
                ->with('error', 'No secure emails were sent.')
                ->with('warning', 'Failed recipients: '.implode(', ', $failedRecipients));
        }

        return back()
            ->with('success', sprintf(
                '%d secure email%s %s sent successfully.',
                count($sentRecipients),
                count($sentRecipients) === 1 ? '' : 's',
                count($sentRecipients) === 1 ? 'was' : 'were',
            ))
            ->with('warning', 'Some recipients failed: '.implode(', ', $failedRecipients));
    }

    // Show email verification gate
    public function gate(string $token)
    {
        $recipient = $this->activeRecipient($token);

        return Inertia::render('SecureTransfer/Gate', [
            'token' => $token,
            'filename' => $recipient->transfer->original_filename,
            'expires' => $recipient->expires_at->format('Y/m/d H:i:s'),
            'recipientEmail' => $this->maskEmail($recipient->recipient_email),
            'codeExpiresAt' => $recipient->access_code_expires_at?->toIso8601String(),
        ]);
    }

    public function requestCode(string $token)
    {
        $recipient = $this->activeRecipient($token);

        if ($recipient->access_code_sent_at?->gt(now()->subMinute())) {
            return back()->withErrors([
                'code' => 'A verification code was sent recently. Please wait a minute before requesting another one.',
            ]);
        }

        $accessCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $recipient->forceFill([
            'access_code_hash' => Hash::make($accessCode),
            'access_code_sent_at' => now(),
            'access_code_expires_at' => now()->addMinutes(10),
            'verified_at' => null,
        ])->save();

        Mail::to($recipient->recipient_email)->send(
            new SecureTransferAccessCodeMail($recipient->transfer, $recipient, $accessCode)
        );

        return back()->with('success', 'A verification code has been sent to the intended recipient email.');
    }

    // Verify access code and serve watermarked PDF
    public function download(Request $request, string $token)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $recipient = $this->activeRecipient($token);

        if (! $recipient->access_code_hash || ! $recipient->access_code_expires_at || now()->gt($recipient->access_code_expires_at)) {
            return back()->withErrors(['code' => 'This verification code is missing or expired. Request a new code.']);
        }

        if (! Hash::check($request->code, $recipient->access_code_hash)) {
            return back()->withErrors(['code' => 'The verification code is invalid.']);
        }

        $transfer = $recipient->transfer;
        $filePath = Storage::disk('private')->path("secure_transfers/{$transfer->stored_filename}");

        $watermarkedPath = $this->watermarkPdf($filePath, $recipient->recipient_email);

        $recipient->forceFill([
            'access_code_hash' => null,
            'access_code_expires_at' => null,
            'verified_at' => now(),
            'downloaded' => true,
            'downloaded_at' => now(),
        ])->save();

        return response()->download($watermarkedPath, $transfer->original_filename)
            ->deleteFileAfterSend(true);
    }

    // Stamp recipient email onto every page of the PDF
    private function watermarkPdf(string $originalPath, string $email): string
    {
        $pdf = new Fpdi;
        $pageCount = $pdf->setSourceFile($originalPath);

        for ($i = 1; $i <= $pageCount; $i++) {
            $tplId = $pdf->importPage($i);
            $templateSize = $pdf->getTemplateSize($tplId);
            $orientation = $templateSize['width'] > $templateSize['height'] ? 'L' : 'P';

            $pdf->AddPage($orientation, [$templateSize['width'], $templateSize['height']]);
            $pdf->useTemplate($tplId);

            // Repeat the recipient email on every generated copy.
            $pdf->SetFont('Helvetica', 'I', 9);
            $pdf->SetTextColor(150, 150, 150);
            $pdf->SetXY(10, max(10, $templateSize['height'] - 15));
            $pdf->Cell(max(0, $templateSize['width'] - 20), 5, "Authorized recipient: {$email}", 0, 0, 'C');
        }

        $outputPath = storage_path('app/temp/'.Str::uuid().'.pdf');

        // Make sure temp folder exists
        if (! is_dir(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        $pdf->Output($outputPath, 'F');

        return $outputPath;
    }

    /**
     * Send one secure link per recipient so tokens and verification state stay isolated.
     *
     * @return array{0: array<int, string>, 1: array<int, string>}
     */
    private function sendTransferEmails(SecureTransfer $transfer, array $recipientEmails): array
    {
        $sentRecipients = [];
        $failedRecipients = [];

        foreach ($recipientEmails as $email) {
            $recipient = $transfer->recipients()->create([
                'recipient_email' => $email,
                'token' => Str::random(32),
                'expires_at' => now()->addDays(7),
            ]);

            try {
                Mail::to($email)->send(
                    new SecureTransferMail(
                        $transfer,
                        $recipient,
                        route('transfer.gate', $recipient->token),
                    )
                );

                $sentRecipients[] = $email;

                Log::info('Secure transfer email sent.', [
                    'transfer_id' => $transfer->id,
                    'recipient_email' => $email,
                ]);
            } catch (Throwable $exception) {
                $failedRecipients[] = $email;

                Log::error('Secure transfer email failed.', [
                    'transfer_id' => $transfer->id,
                    'recipient_email' => $email,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return [$sentRecipients, $failedRecipients];
    }

    private function activeRecipient(string $token): SecureTransferRecipient
    {
        return SecureTransferRecipient::where('token', $token)
            ->where('expires_at', '>', now())
            ->firstOrFail();
    }

    private function maskEmail(string $email): string
    {
        [$local, $domain] = explode('@', $email, 2);

        if (strlen($local) <= 2) {
            $maskedLocal = substr($local, 0, 1).'*';
        } else {
            $maskedLocal = substr($local, 0, 2).str_repeat('*', max(strlen($local) - 2, 1));
        }

        return $maskedLocal.'@'.$domain;
    }
}
