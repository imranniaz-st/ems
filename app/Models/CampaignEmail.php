<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignEmail extends Model
{
    protected $fillable = [
        'campaign_id','email','sent_at',
        'opened_at','status','message_id'
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}
