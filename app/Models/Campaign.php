<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'name','email_account_id','subject','body',
        'delay_seconds','is_active'
    ];

    public function emails()
    {
        return $this->hasMany(CampaignEmail::class);
    }

    public function emailAccount()
    {
        return $this->belongsTo(EmailAccount::class);
    }
}
