@extends('layouts.app')

@section('title', 'İletişim')

@section('content')
    <div class="bg-white shadow-md rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-4">İletişim</h1>
        <p class="text-gray-700 mb-6">Benimle aşağıdaki bilgiler üzerinden iletişime geçebilirsiniz:</p>

        <div class="space-y-4">
            <div>
                <span class="font-semibold">📍 Adres:</span>
                <p class="text-gray-700">Elazığ, Türkiye, Fırat Üniversitesi, Mühendislik Fakultesi, Yazılım Mühendisliği</p>
            </div>

            <div>
                <span class="font-semibold">📞 Telefon:</span>
                <p class="text-gray-700">+90 543 565 9735</p>
            </div>

            <div>
                <span class="font-semibold">📧 E-posta:</span>
                <p class="text-gray-700">kartalltunahan@gmail.com</p>
            </div>
        </div>

        <!-- Sosyal Medya -->
        <div class="mt-8 flex justify-center space-x-6">
            <!-- Instagram -->
            <a href="https://instagram.com/kartalltunahan" target="_blank"
               class="text-pink-500 hover:text-pink-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                     viewBox="0 0 24 24" class="w-8 h-8">
                    <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2ZM12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm6.25-.25a1.25 1.25 0 1 0-2.5 0 1.25 1.25 0 0 0 2.5 0Z"/>
                </svg>
            </a>

            <!-- LinkedIn -->
            <a href="https://linkedin.com/in/tunahan-kartal-47063a344" target="_blank"
               class="text-blue-600 hover:text-blue-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                     viewBox="0 0 24 24" class="w-8 h-8">
                    <path d="M4.98 3.5a2.5 2.5 0 1 0 0 5.001 2.5 2.5 0 0 0 0-5ZM3 9h4v12H3V9Zm7 0h3.6v1.71h.05c.5-.95 1.75-1.96 3.6-1.96C20.07 8.75 21 11 21 14.28V21h-4v-6.06c0-1.45-.02-3.3-2-3.3-2 0-2.3 1.57-2.3 3.2V21h-4V9Z"/>
                </svg>
            </a>

            <!-- GitHub -->
            <a href="https://github.com/kartalltunahan" target="_blank"
               class="text-gray-800 hover:text-gray-900">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                     viewBox="0 0 24 24" class="w-8 h-8">
                    <path d="M12 .5C5.65.5.5 5.65.5 12c0 5.1 3.29 9.43 7.86 10.96.58.1.8-.25.8-.56v-2.05c-3.2.7-3.88-1.54-3.88-1.54-.52-1.32-1.27-1.68-1.27-1.68-1.04-.7.08-.68.08-.68 1.15.08 1.75 1.18 1.75 1.18 1.02 1.76 2.67 1.25 3.32.96.1-.74.4-1.25.73-1.54-2.55-.29-5.24-1.27-5.24-5.65 0-1.25.45-2.28 1.18-3.08-.12-.3-.51-1.5.11-3.13 0 0 .96-.31 3.15 1.18.91-.25 1.88-.37 2.85-.37.97 0 1.94.12 2.85.37 2.18-1.49 3.14-1.18 3.14-1.18.63 1.63.24 2.83.12 3.13.73.8 1.18 1.83 1.18 3.08 0 4.4-2.69 5.35-5.25 5.64.41.35.77 1.05.77 2.12v3.13c0 .31.21.67.8.56A10.51 10.51 0 0 0 23.5 12C23.5 5.65 18.35.5 12 .5Z"/>
                </svg>
            </a>
        </div>
    </div>
@endsection
