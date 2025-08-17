<?php

namespace App\Http\Controllers;

use App\Models\application;
use Illuminate\Http\Request;

class applicationController extends Controller
{
    public function create()
    {
        return view('application');
    }

    // Başvuruyu kaydet
    public function store(Request $request)
    {
        $request->validate([
            'ad_soyad' => 'required|string|max:255',
            'email' => 'required|email|unique:applications,email',
            'telefon' => 'nullable|string|max:20',
            'program' => 'required|string|max:255',
        ]);

        application::create($request->all());

        return redirect()->back()->with('success', 'Başvurunuz başarıyla alındı!');
    }

    // Kabul mektuplarını (başvuru durumlarını) listele
    public function index()
    {
        $application = application::all();
        return view('acceptance', compact('application'));
    }
}
