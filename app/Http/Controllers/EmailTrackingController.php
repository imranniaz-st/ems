<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmailTrackingController extends Controller
{
    public function open($id)
    {
        $email = CampaignEmail::findOrFail($id);

        if (!$email->opened_at) {
            $email->update([
                'opened_at' => now(),
                'status' => 'opened'
            ]);
        }

        return response()->file(public_path('pixel.png'));
    }
}
