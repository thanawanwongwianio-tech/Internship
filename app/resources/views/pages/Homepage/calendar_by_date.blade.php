@extends('layouts.main')

@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <a href="{{ route('home') }}" class="text-gray-400">{{ __('messages.home') }} / </a>
            <a href="{{ route('calendar') }}" class="text-gray-400 hover:text-white transition">{{ __('messages.calandar') }}
                /</a>
            <span class="text-white">{{ __('messages.courses_on_date') }}</span>

        </div>
    </div>
    <div class="p-6">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('calendar') }}"
                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-red-600 transition-colors bg-white border border-red-600 rounded-lg hover:bg-red-50">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                {{ __('messages.back') }}
            </a>
            <h2 class="text-xl font-bold text-gray-900"> {{ __('messages.courses_on_date') }}
                @php
                    $carbon = \Carbon\Carbon::parse($date)->locale(session('locale', 'th'));
                    if (session('locale') === 'th') {
                        $carbon->addYears(543);
                    }
                @endphp

                {{ $carbon->translatedFormat('j F Y') }}
            </h2>
        </div>
        {{-- <h2 class="text-xl font-bold mb-4">
            คอร์สที่เปิดในวันที่ {{ \Carbon\Carbon::parse($date)->locale('th')->addYears(543)->translatedFormat('j F Y') }}
        </h2> --}}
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
        {{-- <div class="space-y-3">
            @forelse($sessions as $s)
                <a href="{{ route('training.detail', $s->course_session_id) }}"
                    class="inline-block {{ $bgClass }} px-4 py-2 rounded-full hover:opacity-80 transition text-gray-900">
                    ⭐ {{ $s->course->course_name_th }}
                </a>
            @empty
                <div class="text-gray-500">ไม่มีคอร์สในวันนี้</div>
            @endforelse
        </div> --}}
        <div class="space-y-3">
            @forelse($sessions as $s)
                <a href="{{ route('training.detail', $s->course_session_id) }}"
                    class="inline-block {{ $bgClass }} px-4 py-2 rounded-full hover:opacity-80 transition text-gray-900">
                    ⭐
                    {{ app()->getLocale() === 'en'
                        ? $s->course->course_name_en ?? $s->course->course_name_th
                        : $s->course->course_name_th }}
                </a>
            @empty
                <div class="text-gray-500">ไม่มีคอร์สในวันนี้</div>
            @endforelse
        </div>

    </div>
@endsection
