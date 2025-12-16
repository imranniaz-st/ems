<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RunCampaigns extends Command
{
    protected $signature = 'campaigns:run';

    public function handle()
    {
        Campaign::where('is_active', 1)->each(function ($campaign) {
            $campaign->emails()
                ->where('status', 'pending')
                ->chunk(10, function ($emails) use ($campaign) {
                    foreach ($emails as $email) {
                        SendCampaignEmail::dispatch($email)
                            ->delay(now()->addSeconds($campaign->delay_seconds));
                    }
                });
        });
    }
}
