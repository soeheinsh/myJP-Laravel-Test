<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\InquiryMail;

class ScheduledEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:scheduled-email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send scheduled emails every 5 minutes when APP_DEBUG is false';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Only run when APP_DEBUG is false (production environment)
        if (config('app.debug')) {
            $this->info('Debug mode is enabled. Skipping scheduled email.');
            return;
        }

        // Send scheduled email to inquiry email
        Mail::to('inquiry@mail.test')->send(new InquiryMail(
            'システム通知', 
            '定期実行メール: ' . now()->format('Y-m-d H:i:s')
        ));

        $this->info('Scheduled email sent successfully at ' . now()->format('Y-m-d H:i:s'));
    }
}
