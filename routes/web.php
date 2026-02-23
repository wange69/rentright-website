<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

Route::get('/', fn() => view('home'))->name('home');
Route::get('/features', fn() => view('features'))->name('features');
Route::get('/pricing', fn() => view('pricing'))->name('pricing');
Route::get('/contact', fn() => view('contact'))->name('contact');

Route::post('/contact', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|max:20',
        'message' => 'required|string|max:5000',
    ]);

    Mail::raw(
        "Name: {$request->name}\nEmail: {$request->email}\nPhone: {$request->phone}\n\nMessage:\n{$request->message}",
        function ($mail) use ($request) {
            $mail->to('info@orderlyxdevelopment.com')
                 ->replyTo($request->email, $request->name)
                 ->subject("RentRight Contact: {$request->name}");
        }
    );

    return back()->with('success', 'Thanks for reaching out! We\'ll get back to you soon.');
})->name('contact.submit');
