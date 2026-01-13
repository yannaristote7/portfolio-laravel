<?php

namespace App\Http\Controllers;
use App\Models\Message;
use Illuminate\Support\Facades\Mail;


use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }
    public function send(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'email' => 'required|email',
            'message' => 'required|string|max:2000',
        ]);

        // Enregistrer en base
        Message::create($validated);

        // Envoyer email
        Mail::send('emails.contact', $validated, function($mail) use ($validated) {
            $mail->to('tonadresse@mailtrap.io') // ton adresse de réception
                 ->subject('Nouveau message de contact');
        });

        return redirect()->back()->with('success', 'Message envoyé avec succès !');
    }

}
