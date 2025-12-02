<!DOCTYPE html>
<html lang="th">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - ระบบลงทะเบียนเข้าร่วมฝึกอบรม</title>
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
    <header class="fixed top-0 w-full bg-yellow-400 px-6 h-16 flex justify-between items-center shadow-md z-50">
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

    </main>
</body>
</html>