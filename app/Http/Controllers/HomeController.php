<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Show the Welcome page, with a WhatsApp contact when a number is set.
     */
    public function __invoke(): Response
    {
        // A wa.me link takes digits only, in international format.
        $number = preg_replace('/\D/', '', (string) config('services.whatsapp.number'));

        return Inertia::render('Welcome', [
            'whatsappNumber' => $number ?: null,
        ]);
    }
}
