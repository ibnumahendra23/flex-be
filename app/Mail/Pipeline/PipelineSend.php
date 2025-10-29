<?php

namespace App\Mail\Pipeline;

use App\Models\Agreement;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

class PipelineSend extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     */
    public function __construct(public string $name, public mixed $pipelineCard) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {

        return new Envelope(
            subject: $this->pipelineCard->subject,
        );
    }

    public function build()
    {
        // Decode lead JSON ke object
        $pipelineCard = is_string($this->pipelineCard) ? json_decode($this->pipelineCard) : $this->pipelineCard;

        // Mapping placeholder ke value
        $placeholders = [
            '[Naam]'         => $this->name ?? '',
            '[Fase]' => $pipelineCard->title ?? '',
            '[Datum]'         => Carbon::now()->format('d-m-Y'),
        ];

        // Ganti placeholder dengan value
        $finalBody = str_replace(array_keys($placeholders), array_values($placeholders), $this->pipelineCard->mail_template);

        return $this->subject(__('email.pipeline.subject'))
            ->view('emails.Pipeline.pipeline')
            ->with([
                'body' => $finalBody,
            ]);
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
