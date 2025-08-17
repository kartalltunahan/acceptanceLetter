@extends('layouts.app')

@section('title', 'Başvuru Yap')

@section('content')
    <div class="bg-white shadow-md rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-4">Başvuru Formu</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('acceptance.kaydet') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium">Ad Soyad</label>
                <input type="text" name="ad_soyad" class="w-full p-2 border rounded" required>
            </div>

            <div>
                <label class="block text-sm font-medium">E-posta</label>
                <input type="email" name="email" class="w-full p-2 border rounded" required>
            </div>

            <div>
                <label class="block text-sm font-medium">Telefon</label>
                <input type="text" name="telefon" class="w-full p-2 border rounded">
            </div>

            <div>
                <label class="block text-sm font-medium">Başvurulan Program</label>
                <input type="text" name="program" class="w-full p-2 border rounded" required>
            </div>

            <div>
                <label class="block text-sm font-medium">Ek Notlar</label>
                <textarea name="notlar" rows="4" class="w-full p-2 border rounded"></textarea>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                Başvuruyu Gönder
            </button>
        </form>
    </div>
@endsection

