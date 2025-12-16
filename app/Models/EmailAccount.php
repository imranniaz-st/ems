<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailAccount extends Model
{
    protected $fillable = [
        'name','smtp_host','smtp_port','smtp_username',
        'smtp_password','smtp_encryption',
        'imap_host','imap_port','imap_username','imap_password',
        'daily_limit','sent_today'
    ];

    protected $hidden = ['smtp_password','imap_password'];

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }
}
