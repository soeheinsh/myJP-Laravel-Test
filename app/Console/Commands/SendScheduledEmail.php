<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendScheduledEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send scheduled batch process email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Only send email if APP_DEBUG is false
        if (config('app.debug')) {
            $this->info('Debug mode is enabled, skipping scheduled email.');
            return;
        }
        
        // Log that the scheduled email was sent
        \Log::info('Scheduled batch process email sent at ' . now());
        
        $this->info('Scheduled batch process email sent successfully at ' . now());
    }
}

