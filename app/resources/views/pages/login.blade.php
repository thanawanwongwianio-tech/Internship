<!DOCTYPE html>
<html lang="th">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>

<body class="bg-white flex flex-col h-screen overflow-hidden">

    <!-- Header Section -->
    <header class="fixed top-0 w-full bg-yellow-400 px-6 h-20 flex justify-between items-center shadow-md z-50 flex-shrink-0">
        <div class="flex items-center gap-2">
            <!-- Logo ตรง Header -->
            <div class="h-10 w-10 flex items-center justify-center">
                <img src="{{ asset('asset/images/Buu-logo.png') }}" 
                     alt="Logo" 
                     class="h-full w-auto object-contain">
            </div>
            
            <!-- ข้อความ Logo -->
            <div class="flex flex-col justify-center leading-none">
                <h1 class="text-gray-900 text-2xl font-bold uppercase tracking-tight">BUU LIB</h1>
                <p class="text-gray-700 text-[10px] font-bold tracking-wider uppercase">Burapha University Library</p>
            </div>

            <!-- Divider -->
            <div class="h-8 w-px bg-gray-800/20 mx-4 hidden md:block"></div>

            <!-- Title -->
            <h2 class="text-gray-900 text-lg font-bold hidden md:block">ระบบลงทะเบียนเข้าร่วมฝึกอบรม</h2>
        </div>
    </header>

    <!-- Main Content Section -->
    <main class="flex-1 flex pt-16 h-full">
        
        <!-- ซ้าย รูปพื้นหลัง และ  Logo -->
        <div class="hidden lg:flex lg:w-1/2 h-full bg-cover bg-center relative items-center justify-center">
            <!-- พื้นหลัง -->
            <div class="absolute inset-0 bg-cover bg-right opacity-40"
                style="background-image: url('{{ asset('asset/images/login_bg.jpg') }}');">
            </div>

             <!-- Logo BUU ตรงกลาง Background ฝั่งซ้าย -->
             <div class="relative z-10 p-5">
                <img src="{{ asset('asset/images/Buu-logo.png') }}" 
                     alt="BUU Logo Big" 
                     class="h-28 object-contain drop-shadow-2xl animate-fade-in-up">
            </div>
                <!-- ข้อความโลโก้ฝั่งซ้ายด้วย -->
            <div class="relative">
                <h1 class="text-6xl font-extrabold uppercase tracking-widest">BUU LIB</h1>
                <p class="text-xl font-medium tracking-[0.3em] uppercase mt-2">Burapha University Library</p>
            </div>
        </div>

        <!-- ขวา Login Form -->
        <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-8 lg:p-16 overflow-y-auto">
            
            <!-- ปรับขนาด max-w-md -->
            <div class="w-full max-w-md space-y-8">
                
                <!-- Header ของฟอร์ม -->
                <div class="text-center space-y-2">
                    <h3 class="text-2xl font-bold text-gray-800 uppercase tracking-wide">
                        ระบบลงทะเบียนเข้าร่วมฝึกอบรม
                    </h3>
                </div>

                <form action="#" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- กรอก Username -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <!-- ไอคอน User -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="gray" viewBox="0 0 24 24" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>
                        <input type="text" name="username" id="username" 
                            class="bg-gray-100 border-none text-gray-900 text-base rounded-lg focus:ring-2 focus:ring-yellow-400 focus:bg-white block w-full pl-12 p-4 placeholder-gray-400 transition-colors shadow-inner" 
                            placeholder="username@domain.com" required>
                    </div>

                    <!-- กรอก Password -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <!-- ไอคอน Key -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="gray" viewBox="0 0 24 24" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" 
                            class="bg-gray-100 border-none text-gray-900 text-base rounded-lg focus:ring-2 focus:ring-yellow-400 focus:bg-white block w-full pl-12 p-4 placeholder-gray-400 transition-colors shadow-inner" 
                            placeholder="password" required>
                    </div>

                    <!-- ปุ่ม เข้าสู่ระบบ -->
                    <div class="text-center pt-2">
                        <a href="{{ route('home') }}" 
                            class="inline-block w-48 text-gray-900 bg-yellow-400 hover:bg-yellow-500 font-bold rounded-lg text-lg px-5 py-4 text-center transition-all uppercase">
                            เข้าสู่ระบบ
                        </a>
                    </div>

                    <!-- ปุ่ม เข้าสู่ระบบ แบบ Button เดี๋ยวลองกลับมาใช้ตอนทำ Backend แล้ว-->
                    <!-- <div class="pt-2">
                        <button type="submit" 
                            class="w-full text-gray-900 bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-yellow-200 font-bold rounded-lg text-lg px-5 py-4 text-center shadow-lg transition-all transform hover:scale-[1.01] uppercase tracking-wide">
                            เข้าสู่ระบบ
                        </button>
                    </div> -->

                    <!-- สมัครสมาชิก หน้านี้ยังไม่ได้ทำ -->
                    <div class="text-center pt-2">
                        <span class="text-sm text-gray-500 font-medium">คุณไม่มีสมาชิกใช่หรือไม่?</span>
                        <a href="{{ route('register') }}" class="text-sm font-bold text-yellow-600 hover:text-yellow-700 hover:underline ml-1 decoration-2 underline-offset-4">
                            สมัครสมาชิก
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>