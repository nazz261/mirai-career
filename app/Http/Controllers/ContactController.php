<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required','string','max:100'],
            'last_name' => ['required','string','max:100'],
            'email' => ['required','email','max:255'],
            'phone' => ['nullable','string','max:50'],
            'subject' => ['required','string','max:100'],
            'message' => ['required','string','max:5000'],
        ]);

        $to = 'ozan.ilham111@gmail.com';

        $subject = 'Contact Form: ' . $data['subject'];

        $body = "Name: {$data['first_name']} {$data['last_name']}\n".
                "Email: {$data['email']}\n".
                "Phone: " . ($data['phone'] ?? '-') . "\n\n".
                "Message:\n{$data['message']}\n";

        Mail::raw($body, function ($message) use ($to, $subject, $data) {
            $message->to($to)
                ->subject($subject)
                ->replyTo($data['email'], $data['first_name'].' '.$data['last_name']);
        });

        return back()->with('success', 'Your message has been sent. We will contact you soon.');
    }
}
