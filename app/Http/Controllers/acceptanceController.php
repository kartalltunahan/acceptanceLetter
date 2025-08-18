<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\application;

class acceptanceController extends Controller
{
    public function index()
    {
        // Sadece formun gösterildiği sayfa
        return view('acceptance');
    }

    public function sorgula(Request $request)
    {
        $request->validate([
            'ad_soyad' => 'required|string',
            'email'    => ['required', 'email', 'regex:/@gmail\.com$/i'],
        ], [
            'email.regex' => 'Lütfen Gmail adresi giriniz (ör. ornek@gmail.com).',
        ]);

        $adSoyad = mb_strtolower(trim($request->ad_soyad));
        $email   = mb_strtolower(trim($request->email));

        $application = application::whereRaw('LOWER(ad_soyad) = ?', [$adSoyad])
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if ($application) {
            return view('acceptance', [
                'application' => $application
            ]);
        }

        return view('acceptance', [
            'notFound' => true
        ]);
    }
}
