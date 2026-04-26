<?php

namespace App\Mail;

use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class CertificateMail extends Mailable
{
    use Queueable, SerializesModels;

    public $certificate;

    /**
     * Create a new message instance.
     */
    public function __construct(Certificate $certificate)
    {
        $this->certificate = $certificate;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Félicitations ! Voici votre certificat : ' . $this->certificate->formation->title,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.certificate',
            with: [
                'certificate' => $this->certificate,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        // Generate the PDF in memory
        $data = [
            'user_name' => $this->certificate->user->name,
            'formation_title' => $this->certificate->formation->title,
            'date' => $this->certificate->issued_at->format('d/m/Y'),
            'certificate_number' => $this->certificate->certificate_number
        ];

        $pdf = Pdf::loadView('certificate', $data);

        return [
            Attachment::fromData(fn () => $pdf->output(), 'Certificat_' . Str::slug($this->certificate->formation->title) . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
