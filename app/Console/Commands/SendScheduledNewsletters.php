<?php

namespace App\Console\Commands;

use App\Enums\NewsletterStatus;
use App\Models\Newsletter;
use App\Jobs\SendNewsletterJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendScheduledNewsletters extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'newsletters:send-scheduled';

    /**
     * The console command description.
     */
    protected $description = 'Dispatch newsletters that are scheduled for the current time';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $newsletters = Newsletter::where('status', NewsletterStatus::SCHEDULED)
            ->where('scheduled_at', '<=', now())
            ->get();

        if ($newsletters->isEmpty()) {
            $this->info('No newsletters to send at this time.');
            return;
        }

        foreach ($newsletters as $newsletter) {
            $this->info("Dispatching newsletter: {$newsletter->subject}");
            
            // Update status to prevent duplicate dispatching
            $newsletter->update(['status' => NewsletterStatus::SENDING]);
            
            SendNewsletterJob::dispatch($newsletter);
            
            Log::info("Scheduled newsletter #{$newsletter->id} dispatched via cron.");
        }

        $this->info('Finished dispatching scheduled newsletters.');
    }
}
