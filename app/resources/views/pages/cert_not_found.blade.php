<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ตรวจสอบวุฒิบัตร | Not Found</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 flex flex-col h-screen pt-16">

    {{-- 1. Header (บังคับ Fix ด้านบนสุด) --}}
    <header class="fixed top-0 left-0 w-full z-50 bg-white shadow-sm h-16">
        @include('layouts.header-auth')
    </header>

    {{-- 2. Main Content (จัดให้อยู่ตรงกลางหน้าจอ) --}}
    <main class="flex-1 flex items-center justify-center w-full max-w-screen-2xl mx-auto p-4">
        
        <div class="w-full max-w-md bg-white rounded-xl shadow-lg border border-gray-200 p-6 md:p-8">
            
            {{-- กล่องสถานะ (ธีมสีแดง) --}}
            <div class="bg-red-50 rounded-lg p-4 border border-red-200 flex items-start gap-3">
                <div class="bg-red-100 p-2 rounded-full text-red-600 mt-1 shrink-0">
                    {{-- ไอคอนกากบาท (X) --}}
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-red-800 font-bold text-lg leading-tight">Certificate Not Found</h2>
                    <p class="text-red-600 text-sm mt-1">
                        ไม่พบข้อมูลวุฒิบัตรนี้ในระบบ หรือวุฒิบัตรฉบับนี้อาจถูกยกเลิก/เปลี่ยนแปลงข้อมูลไปแล้ว
                    </p>
                </div>
            </div>

            {{-- ปุ่มกลับไปหน้าแรกเผื่อผู้ใช้หลงเข้ามา --}}
            <div class="mt-8 text-center">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-800 text-sm font-medium transition-colors underline">
                    กลับสู่หน้าหลัก
                </a>
            </div>

        </div>

    </main>

</body>
</html>