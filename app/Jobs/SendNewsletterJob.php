<?php

namespace App\Jobs;

use App\Mail\NewsletterMail;
use App\Models\Newsletter;
use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendNewsletterJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 600;
    public array $backoff = [10, 30, 60];

    public function __construct(
        private readonly Newsletter $newsletter
    ) {
        $this->onQueue('newsletters');
    }

    public function handle(): void
    {
        $newsletter  = $this->newsletter;
        $sentCount   = 0;
        $failedCount = 0;

        Subscriber::active()
            ->orderBy('id')
            ->chunk(100, function ($subscribers) use ($newsletter, &$sentCount, &$failedCount): void {
                foreach ($subscribers as $subscriber) {
                    try {
                        Mail::to($subscriber->email)->queue(new NewsletterMail($newsletter, $subscriber));
                        $sentCount++;
                    } catch (Throwable $e) {
                        $failedCount++;
                    }
                }

                $newsletter->update([
                    'sent_count'   => $sentCount,
                    'failed_count' => $failedCount,
                ]);
            });

        $finalStatus = ($failedCount > 0 && $sentCount === 0) 
            ? \App\Enums\NewsletterStatus::FAILED 
            : \App\Enums\NewsletterStatus::SENT;

        $newsletter->update([
            'status'  => $finalStatus,
            'sent_at' => now(),
        ]);
    }

    public function failed(Throwable $exception): void
    {
        $this->newsletter->update(['status' => \App\Enums\NewsletterStatus::FAILED]);
    }
}
