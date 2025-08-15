<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //
    public function contactSubmit(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);
        // Here you could store the inquiry or send an email
        return back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}
