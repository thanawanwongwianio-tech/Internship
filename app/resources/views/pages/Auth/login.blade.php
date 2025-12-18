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
                <img src="{{ asset('asset/images/Buu-logo.png') }}" alt="BUU Logo Big" class="h-28 object-contain drop-shadow-2xl animate-fade-in-up">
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
                        ระบบลงทะเบียนเข้าร่วมฝึกอบรม
                    </h3>
                </div>

                {{-- ส่วนแสดง Error --}}
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="gray" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>
                        <input type="text" name="username" id="username" 
                            class="bg-gray-100 border-none text-gray-900 text-base rounded-lg focus:ring-2 focus:ring-yellow-400 focus:bg-white block w-full pl-12 p-4 placeholder-gray-400 transition-colors shadow-inner" 
                            placeholder="Username / Email" required>
                    </div>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="gray" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" 
                            class="bg-gray-100 border-none text-gray-900 text-base rounded-lg focus:ring-2 focus:ring-yellow-400 focus:bg-white block w-full pl-12 p-4 placeholder-gray-400 transition-colors shadow-inner" 
                            placeholder="Password" required>
                    </div>

                    <div class="pt-2">
                        <button type="submit" 
                            class="w-full text-gray-900 bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-yellow-200 font-bold rounded-lg text-lg px-5 py-4 text-center shadow-lg transition-all transform hover:scale-[1.01] uppercase tracking-wide">
                            เข้าสู่ระบบ
                        </button>
                    </div>
                </form>

                <div class="relative flex py-2 items-center">
                    <div class="flex-grow border-t border-gray-300"></div>
                    <span class="flex-shrink mx-4 text-gray-400 text-sm">หรือ</span>
                    <div class="flex-grow border-t border-gray-300"></div>
                </div>

                <div class="text-center">
                    <a href="{{ route('auth.google') }}" 
                       class="flex items-center justify-center w-full bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold rounded-lg text-lg px-5 py-3 shadow-sm transition-all transform hover:scale-[1.01]">
                        <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                            <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path><path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path><path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path><path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                        </svg>
                        เข้าสู่ระบบด้วย Google
                    </a>
                </div>

                <div class="text-center pt-2">
                    <span class="text-sm text-gray-500 font-medium">คุณไม่มีสมาชิกใช่หรือไม่?</span>
                    <a href="{{ route('register') }}" class="text-sm font-bold text-yellow-600 hover:text-yellow-700 hover:underline ml-1 decoration-2 underline-offset-4">
                        สมัครสมาชิก
                    </a>
                </div>

            </div>
        </div>
    </main>

</body>
</html>