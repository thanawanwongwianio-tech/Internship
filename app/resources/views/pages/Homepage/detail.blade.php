@extends('layouts.main')

@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <a href="{{ route('home') }}" class="text-gray-400">{{ __('messages.home') }} / </a>
            <span class="text-white">{{ __('messages.detail_of_course') }}</span>

        </div>
    </div>
    @if (session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('warning'))
        <div class="mb-4 p-4 rounded-lg bg-yellow-100 text-yellow-800">
            ⚠️ {{ session('warning') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-700">
            {{ session('error') }}
        </div>
    @endif
    @php
        $alreadyRegistered =
            auth()->check() &&
            $courseSession->enrollments
                ->where('username', auth()->user()->username)
                ->where('registration_status', '!=', 3)
                ->count() > 0;

    @endphp

    @php
        $course = $courseSession->course;
        $locale = app()->getLocale();
        $start = \Carbon\Carbon::parse($courseSession->session_start_datetime)->locale($locale);
        $end = \Carbon\Carbon::parse($courseSession->session_end_datetime)->locale($locale);
        $regStart = \Carbon\Carbon::parse($courseSession->registration_start_datetime)->locale($locale);
        $regEnd = \Carbon\Carbon::parse($courseSession->registration_end_datetime)->locale($locale);

        $booked = $courseSession->enrollments->where('registration_status', 1)->count();

        $total = $courseSession->seats_total;

    @endphp
    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif


    <div class="mt-4 px-4 lg:px-6 pb-8">
        <div class="inline-block bg-gray-200 text-sm font-medium px-4 py-2 rounded-t-lg shadow-sm">
            {{ __('messages.information_course') }}
        </div>

        <div class="bg-gray-200 p-8 rounded-lg mt-1">
            <div class="border-b px-1 -mt-3 mb-4">
                <div class="text-xl font-semibold text-gray-800">{{ __('messages.detail_of_course') }}</div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 text-sm text-gray-800 overflow-hidden">
                <div class="flex flex-col text-sm text-gray-800 border border-gray-200 shadow-sm">

                    {{-- ชื่อหลักสูตร --}}
                    <div class="flex border-b border-gray-200 min-h-[50px] bg-white">
                        <div
                            class="w-[120px] md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            {{ __('messages.Course name') }} :
                        </div>
                        <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                            {{-- {{ $course->course_name_th }}
                            @if ($course->course_name_en)
                                <span class="text-gray-500 ml-1">({{ $course->course_name_en }})</span>
                            @endif --}}
                            @php
                                $locale = app()->getLocale();

                                if ($locale === 'th') {
                                    $courseName = $course->course_name_th ?: $course->course_name_en ?? '-';
                                } else {
                                    $courseName = $course->course_name_en ?: $course->course_name_th ?? '-';
                                }
                            @endphp

                            {{ $courseName }}

                        </div>
                    </div>

                    {{-- รายละเอียด --}}
                    {{-- <div class="flex md:flex-row flex-col bg-gray-50 border-b"> --}}
                    <div class="flex border-b border-gray-200 min-h-[50px] bg-gray-50">
                        <div
                            class="w-[120px] md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            {{ __('messages.Description') }} :
                        </div>
                        <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                            {{ $course->description ?? '-' }}
                        </div>
                    </div>
                    {{-- ชื่อผู้สอน --}}
                    <div class="flex border-b border-gray-200 min-h-[50px] bg-white">
                        <div
                            class="w-[120px] md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            {{ __('messages.Instructor') }} :
                        </div>
                        <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                            {{ $courseSession->lecturer_name ?? '-' }}
                        </div>
                    </div>

                    {{-- สถานที่ --}}
                    <div class="flex md:flex-row flex-col bg-gray-50 border-b">
                        <div class="flex-1 flex">
                            <div
                                class="w-[120px] md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                                {{ __('messages.Location') }} :
                            </div>
                            <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                                <svg class="w-4 h-4 text-gray-800 mr-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                {{ $courseSession->locations->pluck('room_name')->join(', ') ?: 'ไม่ระบุสถานที่' }}
                            </div>
                        </div>
                        <div class="flex-1 flex">
                            <div
                                class="w-[120px] md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                                {{ __('messages.Link') }} :
                            </div>
                            <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                                @if (!empty($courseSession->online_link))
                                    <a href="{{ $courseSession->online_link }}" target="_blank"
                                        class="text-blue-600 hover:underline truncate">
                                        {{ $courseSession->online_link }}
                                    </a>
                                @else
                                    -
                                @endif

                            </div>
                        </div>
                    </div>


                    {{-- วันที่อบรม --}}
                    <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                        <div class="flex-1 flex">
                            <div
                                class="w-[120px] md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                                {{ __('messages.DateStart') }} :
                            </div>
                            <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                                <svg class="w-4 h-4 text-gray-700 mr-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                {{ $locale === 'th'
                                    ? $start->copy()->addYears(543)->translatedFormat('j F Y H:i') . ' น.'
                                    : $start->translatedFormat('j F Y H:i') }}
                            </div>
                        </div>
                        <div class="flex-1 flex">
                            <div
                                class="w-[120px] md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                                {{ __('messages.DateEnd') }} :
                            </div>
                            <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                                <svg class="w-4 h-4 text-gray-700 mr-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                {{ $locale === 'th'
                                    ? $end->copy()->addYears(543)->translatedFormat('j F Y H:i') . ' น.'
                                    : $end->translatedFormat('j F Y H:i') }}
                            </div>
                        </div>
                    </div>


                    {{-- เปิด/ปิดลงทะเบียน --}}
                    <div class="flex md:flex-row flex-col bg-gray-50 border-b">
                        <div class="flex-1 flex">
                            <div
                                class="w-[120px] md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                                {{ __('messages.DateRegist') }} :
                            </div>
                            <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                                <svg class="w-4 h-4 text-gray-700 mr-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                {{ $locale === 'th'
                                    ? $regStart->copy()->addYears(543)->translatedFormat('j F Y H:i') . ' น.'
                                    : $regStart->translatedFormat('j F Y H:i') }}
                            </div>
                        </div>
                        <div class="flex-1 flex">
                            <div
                                class="w-[120px] md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                                {{ __('messages.DateRegistEnd') }} :
                            </div>
                            <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                                <svg class="w-4 h-4 text-gray-700 mr-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                {{ $locale === 'th'
                                    ? $regEnd->copy()->addYears(543)->translatedFormat('j F Y H:i') . ' น.'
                                    : $regEnd->translatedFormat('j F Y H:i') }}
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                        <div class="flex-1 flex">
                            <div
                                class="w-[120px] md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                                {{ __('messages.Check') }} :
                            </div>
                            <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                                @if ($courseSession->attendance_check)
                                    <span class="text-gray-900">{{ __('messages.checkname') }}</span>
                                @else
                                    <span class="text-gray-500">{{ __('messages.notcheckname') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex-1 flex">
                            <div
                                class="w-[120px] md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                                {{ __('messages.CountCheckIn') }} :
                            </div>
                            <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                                {{ $courseSession->check_num ?? '-' }}
                            </div>
                        </div>
                    </div>
                    {{-- จำนวนที่นั่ง --}}
                    <div class="flex border-b border-gray-200 min-h-[50px] bg-gray-50">
                        <div
                            class="w-[120px] md:w-[200px] p-3 text-right font-bold text-gray-700 border-r border-gray-200 flex items-center justify-end">
                            {{ __('messages.MaxEnroll') }} :
                        </div>
                        <div class="flex-1 p-3 flex items-center text-gray-900 font-medium">
                            {{ $total }} / {{ max(0, $total - $booked) }}
                        </div>
                    </div>
                </div>

                {{-- ปุ่มลงทะเบียน --}}
                {{-- <div class="flex justify-center mt-5 mb-4">
                    <form method="POST" action="{{ route('training.register', $courseSession->course_session_id) }}">
                        @csrf
                        @if ($alreadyRegistered)
                            <button disabled
                                class="bg-gray-400 cursor-not-allowed text-white font-bold py-2.5 px-10 rounded-lg">
                                {{ __('messages.btnEnrolled') }}
                            </button>
                        @else
                            <form method="POST"
                                action="{{ route('training.register', $courseSession->course_session_id) }}">
                                @csrf
                                <button
                                    class="bg-green-500 hover:bg-green-600 text-white font-bold py-2.5 px-10 rounded-lg">
                                    {{ __('messages.btnEnroll') }}
                                </button>
                            </form>
                        @endif

                        <!-- <button
                                                                                                                                                                                                                                                                                                                                                                                                                                            class="bg-green-500 hover:bg-green-600 text-white font-bold py-2.5 px-10 rounded-lg shadow-lg">
                                                                                                                                                                                                                                                                                                                                                                                                                                            ลงทะเบียน
                                                                                                                                                                                                                                                                                                                                                                                                                                        </button> -->
                    </form>

                </div> --}}
                <div class="flex justify-center mt-5 mb-4">
                    <form method="POST" action="{{ route('training.register', $courseSession->course_session_id) }}">
                        @csrf

                        @if ($alreadyRegistered)
                            <button disabled
                                class="bg-gray-400 cursor-not-allowed text-white font-bold py-2.5 px-10 rounded-lg">
                                {{ __('messages.btnEnrolled') }}
                            </button>
                        @else
                            <button class="bg-green-500 hover:bg-green-600 text-white font-bold py-2.5 px-10 rounded-lg">
                                {{ __('messages.btnEnroll') }}
                            </button>
                        @endif

                    </form>
                </div>


            </div>
        </div>
    </div>
@endsection
