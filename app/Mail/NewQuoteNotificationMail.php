<?php

namespace App\Mail;

use App\Models\Quote;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewQuoteNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Quote $quote,
        public string $contactName,
        public string $contactEmail,
        public string $contactPhone = ''
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New Quote Request #{$this->quote->id} ({$this->quote->origin} -> {$this->quote->destination})",
        );
    }

    public function content(): Content
    {
        $reviewUrl = route('admin.quotes.edit', $this->quote->id);
        $body = "New Freight Quotation Request Received\n"
            . "----------------------------------------\n"
            . "Quote ID: {$this->quote->id}\n"
            . "Customer: {$this->contactName} ({$this->contactEmail})\n"
            . ($this->contactPhone ? "Phone: {$this->contactPhone}\n" : '')
            . "Route: {$this->quote->origin} -> {$this->quote->destination}\n"
            . "Mode: {$this->quote->freight_type}\n"
            . "Weight: {$this->quote->weight} kg\n"
            . "Dimensions: {$this->quote->dimensions}\n"
            . "Cargo Value: $" . number_format((float) $this->quote->cargo_value, 2) . "\n"
            . ($this->quote->ideal_freight ? "Target Freight: $" . number_format((float) $this->quote->ideal_freight, 2) . "\n" : '')
            . "\nReview & Assign Price in Admin Panel:\n{$reviewUrl}\n";

        return new Content(
            text: null,
            htmlString: nl2br(e($body)),
        );
    }
}
