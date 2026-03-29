<?php

namespace App\Listeners;

use App\Events\SubscriberRegistered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendVerificationEmail
{
    /**
     * Crée l'écouteur d'événement.
     */
    public function __construct()
    {
    //
    }

    /**
     * Gère l'événement.
     */
    public function handle(SubscriberRegistered $event): void
    {
        \Illuminate\Support\Facades\Mail::to($event->subscriber->email)
            ->queue(new \App\Mail\VerifySubscriberMail($event->subscriber));
    }
}
