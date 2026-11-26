<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

/**
 * Sohbet botundan gelen musteri talebini alir, "Contact us" formu ile ayni
 * alicilara e-posta olarak gonderir ve admin panelindeki Contact listesine kaydeder.
 */
class ChatbotController extends Controller
{
    public function lead(Request $request)
    {
        // Honeypot: gercek kullanici bu alani doldurmaz.
        if ($request->filled('website')) {
            return response()->json(['ok' => true]);
        }

        $validator = Validator::make($request->all(), [
            'name'            => 'required|string|max:120',
            'phone'           => ['required', 'string', 'regex:/^[0-9+()\-\s]{6,40}$/'],
            'email'           => 'nullable|email|max:150',
            'lang'            => 'nullable|in:en,ru,tk',
            'transcript'      => 'required|array|min:1|max:30',
            'transcript.*.q'  => 'required|string|max:300',
            'transcript.*.a'  => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['ok' => false, 'errors' => $validator->errors()], 422);
        }

        $data  = $validator->validated();
        $name  = trim($data['name']);
        $phone = trim($data['phone']);
        $email = trim($data['email'] ?? '');
        $lang  = strtoupper($data['lang'] ?? app()->getLocale());

        $lines = [];
        foreach ($data['transcript'] as $i => $row) {
            $lines[] = ($i + 1) . '. ' . trim($row['q']) . "\n   -> " . trim($row['a']);
        }

        $body = "Chatbot inquiry (site language: {$lang})\n\n"
              . "Name: {$name}\n"
              . "Phone: {$phone}\n"
              . 'Email: ' . ($email !== '' ? $email : '-') . "\n\n"
              . "Chat summary:\n" . implode("\n", $lines);

        $saved = false;
        try {
            Contact::create(['name' => $name, 'phone' => $phone, 'body' => $body]);
            $saved = true;
        } catch (\Throwable $e) {
            Log::error('Chatbot talebi veritabanina kaydedilemedi: ' . $e->getMessage());
        }

        $recipients = array_filter([
            env('CONTACT_MAIL_1', 'info.akbulut.es@gmail.com'),
            env('CONTACT_MAIL_2', 'dadebaygurbanow333@gmail.com'),
            env('CONTACT_MAIL_3', 'globalakbulut@gmail.com'),
        ]);

        $sent = 0;
        foreach ($recipients as $recipient) {
            try {
                Mail::raw($body, function ($message) use ($recipient, $email, $name) {
                    $message->to($recipient)->subject('New Chatbot Inquiry from Akbulut Website');
                    if ($email !== '') {
                        $message->replyTo($email, $name);
                    }
                });
                $sent++;
            } catch (\Throwable $e) {
                Log::error("Chatbot maili gonderilemedi ({$recipient}): " . $e->getMessage());
            }
        }

        // Ne mail gitti ne de kayit yapildi ise kullaniciya hata goster.
        if ($sent === 0 && ! $saved) {
            return response()->json(['ok' => false], 500);
        }

        return response()->json(['ok' => true], 201);
    }
}
