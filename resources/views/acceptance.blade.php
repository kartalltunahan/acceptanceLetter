@extends('layouts.app')

@section('title', 'Kabul Mektupları')

@section('content')
    <div class="bg-white shadow-md rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-4">Başvuru Durumları</h1>

        <table class="w-full border-collapse border">
            <thead class="bg-gray-200">
            <tr>
                <th class="border p-2">Ad Soyad</th>
                <th class="border p-2">E-posta</th>
                <th class="border p-2">Program</th>
                <th class="border p-2">Durum</th>
                <th class="border p-2">Tarih</th>
            </tr>
            </thead>
            <tbody>
            @foreach($application as $application1)
                <tr>
                    <td class="border p-2">{{ $application1->ad_soyad }}</td>
                    <td class="border p-2">{{ $application1->email }}</td>
                    <td class="border p-2">{{ $application1->program }}</td>
                    <td class="border p-2">
                            <span class="
                                @if($application1->durum == 'Onaylandı') text-green-600
                                @elseif($application1->durum == 'Reddedildi') text-red-600
                                @else text-yellow-600 @endif
                            ">
                                {{ $application1->durum }}
                            </span>
                    </td>
                    <td class="border p-2">{{ $application1->created_at->format('d.m.Y') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection

