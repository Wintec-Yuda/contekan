<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderCreated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {} // public: langsung terbaca di view

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Pesanan {$this->order->number}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order-created');
    }

    public function attachments(): array
    {
        return [Attachment::fromPath(public_path('images/logo.png'))->as('logo.png')];
    }
}
