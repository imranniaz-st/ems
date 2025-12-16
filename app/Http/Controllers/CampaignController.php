<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function store(Request $request)
    {
        return Campaign::create($request->validate([
            'name' => 'required',
            'email_account_id' => 'required|exists:email_accounts,id',
            'subject' => 'required',
            'body' => 'required',
            'delay_seconds' => 'required|integer'
        ]));
    }

    public function addEmails(Request $request, Campaign $campaign)
    {
        foreach ($request->emails as $email) {
            CampaignEmail::firstOrCreate([
                'campaign_id' => $campaign->id,
                'email' => strtolower(trim($email))
            ]);
        }

        return response()->json(['status' => 'emails_added']);
    }
}

