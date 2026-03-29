<?php

namespace App\Mail;

use App\Models\Newsletter;
use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsletterMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $backoff = [5, 15, 30];

    public function __construct(
        public Newsletter $newsletter,
        public Subscriber $subscriber,
    ) {
        $this->onQueue('emails');
    }

    public function build(): self
    {
        $body = $this->newsletter->body;
        $unsubscribeUrl = route('unsubscribe', ['token' => $this->subscriber->token]);

        return $this->to($this->subscriber->email)
                    ->subject($this->newsletter->subject)
                    ->view('emails.newsletter', [
                        'body'           => $body,
                        'unsubscribeUrl' => $unsubscribeUrl
                    ]);
    }
}
