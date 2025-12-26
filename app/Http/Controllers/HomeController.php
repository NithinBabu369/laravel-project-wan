<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;

class HomeController extends Controller
{
    //
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'service' => 'required|string',
            'message' => 'nullable|string',


        ]);

        Mail::to('wadialainllcservices@gmail.com')->send(new ContactFormMail($validated));

        return redirect()->route('contact')->with('success','Your message has been sent successfully!');
    }

}
