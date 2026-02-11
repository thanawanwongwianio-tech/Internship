<!DOCTYPE html>
<html lang="en">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>

<body class="bg-white flex flex-col h-screen overflow-hidden">

    @include('layouts.header-auth')

    <main class="flex-1 flex pt-16 h-full">
        <div class="hidden lg:flex lg:w-1/2 h-full bg-cover bg-center relative items-center justify-center">
            <div class="absolute inset-0 bg-cover bg-right opacity-40"
                style="background-image: url('{{ asset('asset/images/login_bg.jpg') }}');">
            </div>
            <div class="relative z-10 p-5">
                <img src="{{ asset('asset/images/Buu-logo.png') }}" alt="BUU Logo Big"
                    class="h-28 object-contain drop-shadow-2xl animate-fade-in-up">
            </div>
            <div class="relative">
                <h1 class="text-6xl font-extrabold uppercase tracking-widest">BUU LIB</h1>
                <p class="text-xl font-medium tracking-[0.3em] uppercase mt-2">Burapha University Library</p>
            </div>
        </div>

        <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-8 lg:p-16 overflow-y-auto">
            <div class="w-full max-w-md space-y-8">

                <div class="text-center space-y-2">
                    <h3 class="text-2xl font-bold text-gray-800 uppercase tracking-wide">
                        {{ __('messages.training_system') }}
                    </h3>
                </div>

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        {{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        {{ $errors->first() }}</div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="gray" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>
                        <input type="text" name="username" id="username" value="{{ old('username') }}"
                            class="bg-gray-100 border-none text-gray-900 text-base rounded-lg focus:ring-2 focus:ring-yellow-400 focus:bg-white block w-full pl-12 p-4 placeholder-gray-400 transition-colors shadow-inner"
                            placeholder="Username / Email" required>
                    </div>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="gray" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                            </svg>
                        </div>
                        <input type="password" name="password" id="password"
                            class="bg-gray-100 border-none text-gray-900 text-base rounded-lg focus:ring-2 focus:ring-yellow-400 focus:bg-white block w-full pl-12 p-4 placeholder-gray-400 transition-colors shadow-inner"
                            placeholder="Password" required>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full text-gray-900 bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-yellow-200 font-bold rounded-lg text-lg px-5 py-4 text-center shadow-lg transition-all transform hover:scale-[1.01] uppercase tracking-wide">
                            {{ __('messages.login') }}
                        </button>
                    </div>
                </form>

                <div class="relative flex py-2 items-center">
                    <div class="flex-grow border-t border-gray-300"></div>
                    <span class="flex-shrink mx-4 text-gray-400 text-sm">{{ __('messages.or login with') }}</span>
                    <div class="flex-grow border-t border-gray-300"></div>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('auth.google.redirect', ['type' => 'login']) }}"
                        class="flex items-center justify-center w-full bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold rounded-lg text-lg px-5 py-3 shadow-sm transition-all transform hover:scale-[1.01]">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-6 h-6 mr-3"
                            alt="Google">
                        {{ __('messages.login_with_google') }}
                    </a>
                </div>

                <div class="text-center pt-2">
                    <span class="text-sm text-gray-500 font-medium">{{ __('messages.donthavemember') }}</span>
                    <a href="{{ route('register') }}"
                        class="text-sm font-bold text-yellow-600 hover:text-yellow-700 hover:underline ml-1 decoration-2 underline-offset-4">
                        {{ __('messages.register') }}
                    </a>
                </div>

            </div>
        </div>
    </main>

</body>

</html>
