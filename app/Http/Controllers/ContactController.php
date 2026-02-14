<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index()
    {
        return view('public.contact');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ], [], [
            'name' => __('Name'),
            'email' => __('Email'),
            'subject' => __('Subject'),
            'message' => __('Message'),
        ]);

        $to = config('mail.from.address', 'support@petrotrack.sd');
        $appName = config('app.name');

        try {
            Mail::raw(
                "Contact form submission from {$appName}\n\n" .
                "Name: {$validated['name']}\n" .
                "Email: {$validated['email']}\n" .
                "Subject: {$validated['subject']}\n\n" .
                "Message:\n{$validated['message']}",
                function ($message) use ($to, $validated, $appName) {
                    $message->to($to)
                        ->replyTo($validated['email'], $validated['name'])
                        ->subject('[' . $appName . '] ' . $validated['subject']);
                }
            );
        } catch (\Throwable $e) {
            Log::error('Contact form mail failed: ' . $e->getMessage());
            return back()->withInput()->with('error', __('Failed to send your message. Please try again or email us directly.'));
        }

        return redirect()->route('contact')->with('success', __('Your message has been sent. We will get back to you as soon as possible.'));
    }
}
