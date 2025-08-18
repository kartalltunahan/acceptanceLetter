@extends('layouts.app')

@section('title', 'Kabul Mektupları')

@section('content')
    <div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-4 text-center">Kabul Mektubu Durumu Sorgula</h2>
        <p class="text-gray-600 mb-6 text-center">
            Ad Soyad ve Gmail adresinizi girerek başvurunuzun durumunu görüntüleyin.
        </p>

        {{-- Hata/validasyon mesajları --}}
        @if ($errors->any())
            <div class="mb-4 bg-red-100 text-red-800 p-3 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>❌ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Kayıt bulunamadı mesajı --}}
        @isset($notFound)
            <div class="mb-4 bg-yellow-100 text-yellow-800 p-3 rounded">
                ⚠️ Girilen bilgilere ait bir başvuru bulunamadı.
            </div>
        @endisset

        {{-- Sorgulama Formu --}}
        <form method="POST" action="{{ route('kabul.sorgula') }}" class="space-y-4">
            @csrf
            <div>
                <label for="ad_soyad" class="block text-gray-700 mb-1">Ad Soyad</label>
                <input
                    type="text"
                    name="ad_soyad"
                    id="ad_soyad"
                    value="{{ old('ad_soyad') }}"
                    class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    required
                >
            </div>
            <div>
                <label for="email" class="block text-gray-700 mb-1">E-Posta (Gmail)</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="ornek@gmail.com"
                    required
                >
            </div>

            <div class="flex justify-center">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                    Durumu Göster
                </button>
            </div>
        </form>

        {{-- Sonuç (Durum kartı) --}}
        @isset($application)
            @php
                $badge = match($application->durum) {
                    'Onaylandı'  => 'bg-green-100 text-green-700 border-green-300',
                    'Reddedildi' => 'bg-red-100 text-red-700 border-red-300',
                    default      => 'bg-yellow-100 text-yellow-700 border-yellow-300', // Beklemede
                };
            @endphp

            <div class="mt-8 border rounded-lg p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-semibold">Başvuru Bilgileri</h3>
                        <p class="text-gray-600 text-sm">Ad Soyad: <span class="font-medium text-gray-800">{{ $application->ad_soyad }}</span></p>
                        <p class="text-gray-600 text-sm">E-posta: <span class="font-medium text-gray-800">{{ $application->email }}</span></p>
                        <p class="text-gray-600 text-sm">Program: <span class="font-medium text-gray-800">{{ $application->program }}</span></p>
                        <p class="text-gray-600 text-sm">Başvuru Tarihi: <span class="font-medium text-gray-800">{{ $application->created_at?->format('d.m.Y H:i') }}</span></p>
                    </div>
                    <span class="px-3 py-1 border rounded {{ $badge }}">
                    Durum: {{ $application->durum }}
                </span>
                </div>

                @if(!empty($application->notlar))
                    <div class="mt-4">
                        <p class="text-gray-700"><span class="font-semibold">Not:</span> {{ $application->notlar }}</p>
                    </div>
                @endif
            </div>
        @endisset
    </div>
@endsection
