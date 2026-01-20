@extends('layouts.main')

@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <a href="{{ route('home') }}" class="text-gray-400">หน้าแรก / </a>
            <a href="{{ route('calendar') }}" class="text-gray-400 hover:text-white transition">ปฏิทินการอบรม /</a>
            <span class="text-white">คอร์สที่เปิดในวันนี้</span>

        </div>
    </div>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">
            คอร์สที่เปิดในวันที่ {{ \Carbon\Carbon::parse($date)->locale('th')->addYears(543)->translatedFormat('j F Y') }}
        </h2>
        @php
            $dayOfWeek = \Carbon\Carbon::parse($date)->dayOfWeek;
            // 0=อาทิตย์ ... 6=เสาร์

            $dayColors = [
                0 => 'bg-red-200', // อาทิตย์
                1 => 'bg-yellow-200', // จันทร์
                2 => 'bg-pink-200', // อังคาร
                3 => 'bg-green-200', // พุธ
                4 => 'bg-orange-200', // พฤหัส
                5 => 'bg-blue-200', // ศุกร์
                6 => 'bg-purple-200', // เสาร์
                //                 0: '#EF4444', // อาทิตย์ - แดง
                // 1: '#FACC15', // จันทร์ - เหลือง
                // 2: '#EC4899', // อังคาร - ชมพู
                // 3: '#22C55E', // พุธ - เขียว
                // 4: '#F97316', // พฤหัส - ส้ม
                // 5: '#3B82F6', // ศุกร์ - ฟ้า
                // 6: '#8B5CF6' // เสาร์ - ม่วง
            ];

            $bgClass = $dayColors[$dayOfWeek] ?? 'bg-gray-200';
        @endphp
        <div class="space-y-3">
            @forelse($sessions as $s)
                <a href="{{ route('training.detail', $s->course_session_id) }}"
                    class="block {{ $bgClass }} px-4 py-2 rounded-full hover:opacity-80 transition text-gray-900">
                    ⭐ {{ $s->course->course_name_th }}
                </a>
            @empty
                <div class="text-gray-500">ไม่มีคอร์สในวันนี้</div>
            @endforelse
        </div>
    </div>
@endsection
