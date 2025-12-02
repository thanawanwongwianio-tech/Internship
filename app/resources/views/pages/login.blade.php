<!DOCTYPE html>
<html lang="th">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    
    <!-- Libraries ที่จำเป็นต้องมี -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
    
    <!-- Config Tailwind Theme ให้ตรงกับ CI -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Sarabun', 'sans-serif'],
                    },
                    colors: {
                        yellow: {
                            400: '#FACC15',
                            500: '#EAB308',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-white flex flex-col h-screen overflow-hidden">

    <!-- Header Section -->
    <header class="fixed top-0 w-full bg-yellow-400 px-6 h-16 flex justify-between items-center shadow-md z-50">
        <div class="flex items-center gap-2">
            <!-- Logo Image Small (Header) -->
            <div class="h-10 w-10 flex items-center justify-center">
                <img src="{{ asset('asset/images/Buu-logo.png') }}" 
                     alt="Logo" 
                     class="h-full w-auto object-contain">
            </div>
            
            <!-- Text Logo -->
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
        
        <!-- Left Side: Background Image & Centered Logo -->
        <div class="hidden lg:flex lg:w-1/2 h-full bg-cover bg-center relative items-center justify-center"
             style="background-image: url('{{ asset('asset/images/login_bg.jpg') }}');">
             
             <!-- Overlay สีดำจางๆ เพื่อให้ Logo เด่นขึ้น -->
             <div class="absolute inset-0 bg-black/20"></div>

             <!-- Logo BUU ตรงกลาง Background ฝั่งซ้าย -->
             <div class="relative z-10 flex flex-col items-center justify-center p-10">
                <img src="{{ asset('asset/images/Buu-logo.png') }}" 
                     alt="BUU Logo Big" 
                     class="h-36 w-auto object-contain drop-shadow-2xl animate-fade-in-up">
            </div>
                <!-- เพิ่มข้อความ Branding ใต้โลโก้ฝั่งซ้ายด้วย (ถ้าต้องการ) -->
            <div class="flex flex-col justify-center leading-none">
                <h1 class="text-4xl font-extrabold uppercase tracking-widest">BUU LIB</h1>
                <p class="text-sm font-medium tracking-[0.3em] uppercase mt-2">Burapha University Library</p>
            </div>
            
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-8 lg:p-16 overflow-y-auto">
            
            <!-- ปรับขนาด max-w-md ให้กว้างขึ้นเพื่อให้ปุ่มยาวสวย -->
            <div class="w-full max-w-md space-y-8">
                
                <!-- Header ของฟอร์ม -->
                <div class="text-center space-y-2">
                    <h3 class="text-2xl font-bold text-gray-800 uppercase tracking-wide">
                        เข้าสู่ระบบ
                    </h3>
                    <p class="text-gray-500 font-medium">
                        ระบบลงทะเบียนเข้าร่วมฝึกอบรม
                    </p>
                </div>

                <form action="#" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Username Input -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <!-- Icon: User -->
                            <svg class="w-5 h-5 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm0 5a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 13a8.949 8.949 0 0 1-4.951-1.488A3.987 3.987 0 0 1 9 13h2a3.987 3.987 0 0 1 3.951 3.512A8.949 8.949 0 0 1 10 18Z"/>
                            </svg>
                        </div>
                        <input type="text" name="username" id="username" 
                            class="bg-gray-100 border-none text-gray-900 text-base rounded-lg focus:ring-2 focus:ring-yellow-400 focus:bg-white block w-full pl-12 p-4 placeholder-gray-400 transition-colors shadow-inner" 
                            placeholder="username@domain.com" required>
                    </div>

                    <!-- Password Input -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <!-- Icon: Key -->
                            <svg class="w-5 h-5 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M18.257 12.357a7.962 7.962 0 0 0 1.294-3.214 1.353 1.353 0 1 0-2.707 0 7.97 7.97 0 0 0-1.772 4.981l-1.393 1.393-2.327-2.327a1.353 1.353 0 1 0-1.914 1.914l4.242 4.242a1.353 1.353 0 1 0 1.914-1.914l-1.393-1.393a7.97 7.97 0 0 0 4.057-3.682ZM10 1a9 9 0 1 0 0 18 9 9 0 0 0 0-18Zm0 16a7 7 0 1 1 0-14 7 7 0 0 1 0 14Z"/>
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" 
                            class="bg-gray-100 border-none text-gray-900 text-base rounded-lg focus:ring-2 focus:ring-yellow-400 focus:bg-white block w-full pl-12 p-4 placeholder-gray-400 transition-colors shadow-inner" 
                            placeholder="password" required>
                    </div>

                    <!-- Submit Button (Full Width) -->
                    <div class="pt-2">
                        <button type="submit" 
                            class="w-full text-gray-900 bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-yellow-200 font-bold rounded-lg text-lg px-5 py-4 text-center shadow-lg transition-all transform hover:scale-[1.01] uppercase tracking-wide">
                            เข้าสู่ระบบ
                        </button>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center pt-2">
                        <span class="text-sm text-gray-500 font-medium">คุณไม่มีสมาชิกใช่หรือไม่?</span>
                        <a href="#" class="text-sm font-bold text-yellow-600 hover:text-yellow-700 hover:underline ml-1 decoration-2 underline-offset-4">
                            สมัครสมาชิก
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>