<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        Message::create($validated);

        return redirect(url('/#contact-form'))
            ->with('success', app()->getLocale() === 'ar'
                ? 'تم إرسال رسالتك بنجاح، شكرًا لتواصلك!'
                : 'Your message has been sent successfully. Thank you!');
    }
}

