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
        return Inertia::render('Welcome', [
            'whatsappNumber' => self::whatsappNumber(),
        ]);
    }

    /**
     * A wa.me link takes digits only, in international format.
     */
    public static function whatsappNumber(): ?string
    {
        return preg_replace('/\D/', '', (string) config('services.whatsapp.number')) ?: null;
    }
}
