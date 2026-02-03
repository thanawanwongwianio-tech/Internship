@extends('layouts.main')

@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-gray-400">การจัดการ /</span>
            <a href="{{ route('course-session.index') }}" class="text-gray-400 hover:text-white transition"> การอบรม / </a>
            <a href="{{ route('course-session.show', $courseSession->course_session_id) }}"
                class="text-gray-400 hover:text-white transition">รายละเอียดการอบรม / </a>
            <a href="{{ route('course-session.completion-approval', $courseSession->course_session_id) }}"
                class="text-white">อนุมัติผลการอบรม</a>
        </div>
    </div>

    <div class="px-4 lg:px-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-4 mt-4">
            <a href="{{ route('course-session.show', $courseSession->course_session_id) }}"
                class="flex items-center gap-2 bg-white border border-red-500 text-red-500 hover:bg-red-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                ย้อนกลับ
            </a>
        </div>

        <div class="px-4 py-3 mb-4 bg-white rounded-lg shadow-md flex items-center justify-between">
            <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">อนุมัติผลการอบรม หลักสูตร
                {{ $courseSession->course->course_name_th }}
            </h2>
        </div>

        <!-- Livewire Component -->
        <div>
            <livewire:completion-approval-table :courseSessionId="$courseSession->course_session_id" />
        </div>
    </div>
@endsection