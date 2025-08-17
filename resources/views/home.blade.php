@extends('layouts.app')

@section('title', 'Anasayfa')

@section('content')
    <div class="bg-white shadow-md rounded-lg p-6 text-center">
        <h1 class="text-3xl font-bold mb-4">Kabul Mektup Otomasyonu</h1>
        <p class="text-gray-700 mb-6">
            Öğrencilerin başvurularını ve kabul mektuplarını kolayca yönetebilmesi için tasarlanmış otomasyon.
        </p>

        <div class="grid md:grid-cols-3 gap-6 mt-10">
            <!-- Başvurular -->
            <a href="{{ url('/application') }}"
               class="block p-6 bg-indigo-50 rounded-lg shadow hover:shadow-lg transition hover:bg-indigo-100">
                <h2 class="text-xl font-semibold mb-2">📑 Başvurular</h2>
                <p class="text-gray-600">Başvuru süreçlerinizi hızlı ve düzenli bir şekilde yönetin.</p>
            </a>

            <!-- Kabul Mektupları -->
            <a href="{{ url('/acceptance') }}"
               class="block p-6 bg-indigo-50 rounded-lg shadow hover:shadow-lg transition hover:bg-indigo-100">
                <h2 class="text-xl font-semibold mb-2">📜 Kabul Mektupları</h2>
                <p class="text-gray-600">Tüm kabul mektuplarınızı güvenle arşivleyin ve görüntüleyin.</p>
            </a>

            <!-- Hakkımda -->
            <a href="{{ url('/about') }}"
               class="block p-6 bg-indigo-50 rounded-lg shadow hover:shadow-lg transition hover:bg-indigo-100">
                <h2 class="text-xl font-semibold mb-2">ℹ️ Hakkımda</h2>
                <p class="text-gray-600">Projeyi geliştiren kişi hakkında detaylı bilgi edinin.</p>
            </a>
        </div>

        <div class="mt-10">
            <a href="{{ url('/contact') }}"
               class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                Daha Fazla Bilgi
            </a>
        </div>
    </div>
@endsection
