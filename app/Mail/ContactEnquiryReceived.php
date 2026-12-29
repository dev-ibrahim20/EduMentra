<?php

namespace App\Mail;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactEnquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Contact $contact) {}

    /**
     * Replying to the email answers the visitor directly.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->contact->email, $this->contact->name)],
            subject: 'استفسار جديد من صفحة التواصل - '.$this->contact->name,
        );
    }

    /**
     * The same details that the contact form sends to WhatsApp.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.contact-enquiry',
            with: [
                'details' => [
                    'الاسم' => $this->contact->name,
                    'البريد الإلكتروني' => $this->contact->email,
                    'رقم الهاتف' => $this->contact->phone,
                    'الجنسية' => $this->contact->nationality,
                    'المسار التعليمي' => $this->contact->course?->displayNameTranslations()['ar'] ?? '—',
                    'طريقة التعلم' => match ($this->contact->learning_mode) {
                        'online' => 'التعلم أونلاين',
                        'offline' => 'التعلم الحضوري في القاهرة',
                        'hybrid' => 'التعلم الهجين',
                        default => '—',
                    },
                ],
            ],
        );
    }
}
