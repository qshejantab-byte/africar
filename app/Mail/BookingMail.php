<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** One email for everything that happens to a booking, to the customer or to AFRICAR. */
class BookingMail extends Mailable
{
    public const SUBJECTS = [
        'requested' => 'We have your request',
        'confirmed' => 'Your car is confirmed',
        'declined' => 'We cannot offer this car',
        'cancelled' => 'Your booking is cancelled',
    ];

    public function __construct(public Booking $booking, public bool $forStaff = false) {}

    public static function toCustomer(Booking $booking): void
    {
        self::deliver($booking->email, new self($booking));
    }

    public static function toStaff(Booking $booking): void
    {
        self::deliver(config('africar.email'), new self($booking, true));
    }

    /** The booking is already saved. A mail server that is down must not break the page. */
    private static function deliver(string $to, self $mail): void
    {
        try {
            Mail::to($to)->send($mail);
        } catch (Throwable $error) {
            report($error);
        }
    }

    /** On a test computer emails end up in storage/logs. Then the pages must not promise one. */
    public static function reallySends(): bool
    {
        return ! in_array(config('mail.default'), ['log', 'array'], true);
    }

    public function envelope(): Envelope
    {
        $subject = $this->forStaff ? ucfirst($this->booking->status).' by '.$this->booking->name : self::SUBJECTS[$this->booking->status];

        return new Envelope(subject: "$subject, {$this->booking->reference}", replyTo: $this->forStaff ? [$this->booking->email] : [config('africar.email')]);
    }

    public function content(): Content
    {
        return new Content(view: 'mail.booking');
    }
}
