<?php

namespace App\Http\Controllers;

use App\Mail\ContactReceived;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot: bots fill the hidden "website" field. Pretend success.
        if ($request->filled('website')) {
            return response()->json(['ok' => true, 'message' => 'Thank you! We will get back to you shortly.']);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'subject' => ['required', 'string', 'max:190'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $message = Message::create($data + ['ip' => $request->ip()]);

        // The message is already saved, so a mail failure must not lose it.
        try {
            $to = Setting::get('notify_email');
            if ($to) {
                Mail::to($to)->send(new ContactReceived($message));
                $message->update(['mail_sent' => true]);
            }
        } catch (\Throwable $e) {
            Log::error('Contact email failed: '.$e->getMessage());
        }

        return response()->json(['ok' => true, 'message' => 'Thank you! We have received your message and will reply shortly.']);
    }
}
