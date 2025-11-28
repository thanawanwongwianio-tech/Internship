<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบลงทะเบียนเข้าร่วมฝึกอบรม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex flex-col h-screen overflow-hidden">

    <header class="bg-yellow-400 px-6 h-16 flex justify-between items-center shadow-md z-50 flex-shrink-0">
        <div class="flex items-center gap-4">
            <div class="h-10 w-10 bg-white rounded-full flex items-center justify-center shadow-sm flex-shrink-0">
<img src="{{ asset('asset/images/logo.png') }}" 
     alt="Logo" 
     class="h-12 w-auto object-contain">            
    </div>
            
            <div class="flex flex-col justify-center leading-none">
                <h1 class="text-gray-800 text-lg font-bold tracking-wide">BUU LIB</h1>
                <p class="text-gray-700 text-[10px] font-semibold tracking-wider uppercase">Burapha University Library</p>
            </div>

            <div class="h-8 w-px bg-gray-800/20 mx-2 hidden md:block"></div>

            <h2 class="text-gray-800 text-lg font-bold hidden md:block">ระบบลงทะเบียนเข้าร่วมฝึกอบรม</h2>
        </div>
        
        <button class="bg-white border border-gray-300 text-gray-800 px-5 py-1.5 rounded hover:bg-gray-50 transition text-sm font-medium shadow-sm">
            เข้าสู่ระบบ
        </button>
    </header>

    <div class="flex flex-1 overflow-hidden">
        
        <aside class="w-64 bg-white border-r border-gray-200 shadow-lg hidden md:flex flex-col">

            <nav class="flex-1 overflow-y-auto py-2">
                <a href="#" class="flex items-center px-6 py-3 bg-gray-100 border-l-4 border-yellow-400 text-gray-900 font-medium group">
                    <span class="mr-3">หน้าแรก</span>
                </a>
            </nav>
        </aside>

        <main class="flex-1 overflow-y-auto bg-gray-100 p-0 relative">
            
            <div class="bg-gray-800 text-white px-6 py-3 text-lg font-medium sticky top-0 z-40">
                หน้าแรก
            </div>

            <div class="p-6">
                @yield('content')
            </div>

@php
    $courses = [
        [
            'title' => 'การใช้ CINAHL และ Sport Discuss',
            'date' => '31 พ.ย. 2568 | 13:30 - 15:30',
            'seats_label' => 'ว่าง',
            'seats_count' => '42/50',
            'is_full' => false,
            'location' => 'Cyber Zone I ชั้น 6'
        ],
        [
            'title' => 'ศิลปะการทำงานร่วมกับผู้อื่น',
            'date' => '23 พ.ย. 2568 | 13:00 - 16:00',
            'seats_label' => 'เต็มแล้ว',
            'seats_count' => '50/50',
            'is_full' => true,
            'location' => 'Cyber Zone I ชั้น 6'
        ],
        [
            'title' => 'การนำเสนอและพูดในที่สาธารณะ',
            'date' => '24 พ.ย. 2568 | 13:00 - 16:00',
            'seats_label' => 'ว่าง',
            'seats_count' => '35/100',
            'is_full' => false,
            'location' => 'ออนไลน์ (BUU LMS)'
        ],
        // เพิ่มข้อมูลจำลองตรงนี้ได้อีก
    ];
@endphp

<div class="bg-white p-4 rounded-md shadow-sm mb-6 flex flex-wrap gap-4 items-center border border-gray-200">
    <div class="relative flex-1 min-w-[200px]">
        <input type="text" placeholder="ค้นหาคอร์ส" class="w-full pl-4 pr-10 py-2 border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500">
        <div class="absolute right-0 top-0 h-full w-10 flex items-center justify-center text-gray-400">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
        </div>
    </div>
    <div class="flex items-center gap-2 border border-gray-300 rounded px-3 py-2 bg-gray-50 text-gray-600 text-sm">
        <span>เลือกวันที่</span>
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
    </div>
    <button class="bg-white border border-gray-300 px-4 py-2 rounded text-gray-700 hover:bg-gray-50 text-sm font-medium ml-auto shadow-sm">
        ปฏิทินการอบรม
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    
    @foreach($courses as $course)
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200 p-5 flex flex-col h-full relative group">
        
        <div class="flex items-start gap-3 mb-4">
            <svg class="w-6 h-6 text-gray-600 flex-shrink-0 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            <h3 class="text-base font-semibold text-gray-800 leading-snug">
                {{ $course['title'] }}
            </h3>
        </div>

        <div class="space-y-3 mb-6 text-sm text-gray-600 flex-1">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                <span>{{ $course['date'] }}</span>
            </div>
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                <span class="{{ $course['is_full'] ? 'text-red-600' : 'text-green-600' }} font-medium">
                    {{ $course['seats_label'] }} ({{ $course['seats_count'] }})
                </span>
            </div>
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                <span>{{ $course['location'] }}</span>
            </div>
        </div>

        <div class="flex justify-end mt-auto">
             <button class="flex items-center gap-1 text-blue-600 border border-blue-600 rounded-full px-4 py-1 text-xs hover:bg-blue-50 transition font-medium">
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <span>ดูเพิ่มเติม</span>
            </button>
        </div>
    </div>
    @endforeach

</div>

<div class="flex justify-center items-center mt-8 text-yellow-600 font-medium text-lg gap-4">
    <span class="cursor-pointer hover:text-yellow-700">&lt;&lt;</span>
    <span class="text-gray-800 text-base">หน้า 1</span>
    <span class="cursor-pointer hover:text-yellow-700">&gt;&gt;</span>
</div>

        </main>
    </div>

</body>
</html>