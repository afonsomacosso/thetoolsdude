<?php
namespace App\Mail;

use App\Models\Newsletter;
use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class NewsletterMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Newsletter $newsletter,
        public Collection $posts,
        public Subscriber $subscriber
    ) {}

    public function build()
    {
        return $this->subject($this->newsletter->subject)
            ->view('emails.newsletter')
            ->with(['unsubscribeUrl' => route('unsubscribe', $this->subscriber->token)]);
    }
}
