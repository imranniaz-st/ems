<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendCampaignEmail implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public CampaignEmail $campaignEmail) {}

    public function handle()
    {
        $campaign = $this->campaignEmail->campaign;
        $account = $campaign->emailAccount;

        if ($account->sent_today >= $account->daily_limit) {
            return;
        }

        config([
            'mail.mailers.smtp.host' => $account->smtp_host,
            'mail.mailers.smtp.port' => $account->smtp_port,
            'mail.mailers.smtp.username' => $account->smtp_username,
            'mail.mailers.smtp.password' => $account->smtp_password,
            'mail.mailers.smtp.encryption' => $account->smtp_encryption,
        ]);

        Mail::raw(
            $campaign->body . $this->trackingPixel(),
            function ($msg) use ($campaign) {
                $msg->to($this->campaignEmail->email)
                    ->subject($campaign->subject);
            }
        );

        $this->campaignEmail->update([
            'sent_at' => now(),
            'status' => 'sent'
        ]);

        $account->increment('sent_today');
    }

    private function trackingPixel()
    {
        return '<img src="'.url('/email/open/'.$this->campaignEmail->id).'" width="1" height="1">';
    }
}

