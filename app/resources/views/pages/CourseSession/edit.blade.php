@extends('layouts.main')

@section('content')
    <div id="content-header"
        class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-gray-400">การจัดการ / </span>
            <a href="{{ route('course-session.index') }}" class="text-gray-400 hover:text-white transition">การอบรม / </a>
            <a href="{{ route('course-session.edit', $courseSession->course_session_id) }}" class="text-white">แก้ไขการอบรม</a>
        </div>
    </div>

    <div class="mt-4 px-4 lg:px-6 pb-8">
        <div class="bg-gray-200 p-8 rounded-lg mt-1">
            <div class="border-b px-1 -mt-3 mb-4 flex justify-between items-end">
                <div class="text-xl font-semibold text-gray-800">แก้ไขรอบการอบรม</div>
            </div>

            <div class="bg-white rounded-b-lg shadow overflow-hidden pb-6">
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('course-session.update', $courseSession->course_session_id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT') {{--  Update --}}

                    <div
                        class="flex flex-col text-sm text-gray-800 bg-white border border-gray-200 rounded-sm overflow-hidden shadow-sm">

                        <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                            <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                                <div
                                    class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                    รูปภาพประกอบ :
                                </div>
                                <div class="flex-1 p-2 flex items-center">
                                    <input type="file" name="image" id="image_input"
                                        class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none"
                                        onchange="previewImage(event)">
                                </div>
                                @if ($courseSession->image_path)
                                    <img src="{{ asset('storage/' . $courseSession->image_path) }}"
                                        id="image_preview"
                                        class="mt-3 w-40 h-40 object-cover rounded shadow">
                                @else
                                    <img src="" id="image_preview"
                                        class="mt-3 w-40 h-40 object-cover rounded shadow hidden">
                                @endif

                            </div>

                            <div
                                class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                <span class="text-red-500 ms-1">*</span>ชื่อหลักสูตร :
                            </div>
                            <div class="flex-1 p-2 flex items-center relative">
                                <input type="hidden" name="course_id" id="course_name_input"
                                    value="{{ $courseSession->course_id }}">

                                <button type="button" id="courseDropdownButton" onclick="toggleCourseDropdown()"
                                    class="flex justify-between items-center w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 p-2.5 text-left">
                                    <span id="selected_course_text" class="text-gray-900">
                                        {{ $courseSession->course->course_name_th ?? 'เลือกชื่อหลักสูตร' }}
                                    </span>
                                    <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 10 6">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 4 4 4-4" />
                                    </svg>
                                </button>

                                <div id="courseDropdown"
                                    class="hidden z-10 absolute top-full left-2 right-2 mt-1 bg-white rounded-lg shadow-lg border border-gray-200">
                                    <div class="p-3">
                                        <input type="text" id="input-course-search" onkeyup="filterCourses()"
                                            class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-yellow-400 focus:border-yellow-400"
                                            placeholder="พิมพ์เพื่อค้นหา...">
                                    </div>
                                    <ul class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700" id="course_list">
                                        @foreach ($courses as $c)
                                            <li>
                                                <div class="flex items-center ps-2 rounded hover:bg-gray-100 cursor-pointer p-2"
                                                    onclick="selectCourse('{{ $c->course_id }}', '{{ $c->course_name_th }}')">
                                                    <span
                                                        class="w-full ms-2 text-sm font-medium text-gray-900">{{ $c->course_name_th }}</span>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                            <div
                                class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                <span class="text-red-500 ms-1">*</span>ชื่อวิทยากร :
                            </div>
                            <div class="flex-1 p-2 flex items-center">
                                <input type="text" name="lecturer_name"
                                    value="{{ old('lecturer_name', $courseSession->lecturer_name) }}"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5"
                                    required>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                            <div class="flex-1 flex flex-col md:flex-row">
                                <div
                                    class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                    <span class="text-red-500 ms-1">*</span>สถานที่ :
                                </div>
                                <div class="flex-1 p-2 flex items-center font-medium">
                                    <button type="button" onclick="document.getElementById('select-location-modal').classList.remove('hidden')" class="w-full">
                                        <div id="display_selected_location"
                                            class="flex items-center w-full bg-gray-50 border border-gray-300 text-gray-500 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 p-2.5 hover:bg-gray-100 transition cursor-pointer">
                                            <svg class="w-4 h-4 mr-2 text-gray-500" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                                <path fill-rule="evenodd"
                                                    d="M11.906 1.994a8.002 8.002 0 0 1 8.09 8.421 7.996 7.996 0 0 1-1.297 3.957.996.996 0 0 1-.133.204l-.108.129c-.178.243-.37.477-.573.699l-5.112 6.224a1 1 0 0 1-1.545 0L5.982 15.26l-.002-.002a18.146 18.146 0 0 1-.309-.38l-.133-.163a.999.999 0 0 1-.13-.202 7.995 7.995 0 0 1 6.498-12.518ZM15 9.997a3 3 0 1 1-5.999 0 3 3 0 0 1 5.999 0Z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            @forelse($courseSession->locations as $location)
                                                <span>{{ $location->room_name }}</span>
                                            @empty
                                                <span>เลือกสถานที่อบรม</span>
                                            @endforelse
                                        </div>
                                        <input type="hidden" name="location_id" id="main_location_id"
                                            value="{{ old('location_id', $courseSession->locations->first()->location_id ?? '') }}">
                                    </button>
                                </div>
                            </div>

                            <div
                                class="flex-1 flex flex-col md:flex-row border-t md:border-t-0 md:border-l border-gray-100">
                                <div
                                    class="w-full md:w-[150px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                    ลิ้งค์อบรม :
                                </div>
                                <div class="flex-1 p-2 flex items-center">
                                    <input type="url" name="online_link"
                                        value="{{ old('online_link', $courseSession->online_link) }}"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5"
                                        placeholder="กรอกลิ้งค์อบรมออนไลน์">
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                            <div class="flex-1 flex flex-col md:flex-row">
                                <div
                                    class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                    <span class="text-red-500 ms-1">*</span>วันที่เริ่มต้น :
                                </div>
                                <div class="flex-1 p-2 flex items-center">
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                            </svg>
                                        </div>
                                        <input type="datetime-local" name="session_start_datetime" id="main_start_date"
                                            value="{{ old('session_start_datetime', $courseSession->session_start_datetime ?? '') }}"
                                            readonly
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5"
                                            placeholder="เลือกวันที่">
                                    </div>
                                </div>
                            </div>
                            <div
                                class="flex-1 flex flex-col md:flex-row border-t md:border-t-0 md:border-l border-gray-100">
                                <div
                                    class="w-full md:w-[150px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                    <span class="text-red-500 ms-1">*</span>วันที่สิ้นสุด :
                                </div>
                                <div class="flex-1 p-2 flex items-center">
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                            </svg>
                                        </div>
                                        <input type="datetime-local" name="session_end_datetime" id="main_end_date"
                                            value="{{ old('session_end_datetime', $courseSession->session_end_datetime ?? '') }}"
                                            readonly
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5"
                                            placeholder="เลือกวันที่">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                            <div class="flex-1 flex flex-col md:flex-row">
                                <div
                                    class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                    <span class="text-red-500 ms-1">*</span>วันที่เปิดลงทะเบียน :
                                </div>
                                <div class="flex-1 p-2 flex items-center">
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                            </svg>
                                        </div>
                                        <input type="datetime-local" name="registration_start_datetime"
                                            id="reg_start_date"
                                            value="{{ old('registration_start_datetime', $courseSession->registration_start_datetime ?? '') }}"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5"
                                            placeholder="เลือกวันที่">
                                    </div>
                                </div>
                            </div>
                            <div
                                class="flex-1 flex flex-col md:flex-row border-t md:border-t-0 md:border-l border-gray-100">
                                <div
                                    class="w-full md:w-[150px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                    <span class="text-red-500 ms-1">*</span>วันที่ปิดลงทะเบียน :
                                </div>
                                <div class="flex-1 p-2 flex items-center">
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                            </svg>
                                        </div>
                                        <input type="datetime-local" name="registration_end_datetime" id="reg_end_date"
                                            value="{{ old('registration_end_datetime', $courseSession->registration_end_datetime ?? '') }}"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5"
                                            placeholder="เลือกวันที่">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                            <div class="flex-1 flex flex-col md:flex-row">
                                <div
                                    class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                    <span class="text-red-500 ms-1">*</span>จำนวนที่นั่ง :
                                </div>
                                <div class="flex-1 p-2 flex items-center">
                                    <input type="number" name="capacity" value="{{ $courseSession->seats_total }}"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5"
                                        required>
                                </div>
                            </div>

                            {{-- สำหรับประเมิน --}}
                            <div class="flex-1 flex flex-col md:flex-row border-t md:border-t-0 md:border-l">
                                <div
                                    class="w-full md:w-[150px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                    แบบประเมิน :
                                </div>
                                <div class="flex-1 p-2 flex items-center gap-4">
                                    <label class="flex items-center gap-2 hover:bg-gray-50 transition cursor-pointer">
                                        <input type="checkbox" name="has_evaluation" id="has_evaluation" {{ $courseSession->uuid ? 'checked' : '' }}
                                            class="w-4 h-4 rounded border-2 border-gray-400 checked:bg-blue-600 checked:border-blue-600"
                                             />
                                        <span>มีการทำแบบประเมิน</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row bg-white border-b border-gray-200">
                            <div class="flex-1 flex flex-col md:flex-row">
                                <div
                                    class="w-full md:w-[200px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                    การเช็คชื่อ :
                                </div>
                                <div class="flex-1 p-2 flex items-center">
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="is_check_name" name="is_check_name"
                                            class="sr-only peer" onchange="toggleCheckName()"
                                            {{ $courseSession->attendance_check ? 'checked' : '' }}>
                                        <div
                                            class="relative w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-700
                                                    peer-checked:after:translate-x-[100%] after:content-[''] after:absolute
                                                    after:top-[2px] after:left-[2px] after:bg-white after:rounded-full
                                                    after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600">
                                        </div>
                                        <span class="ms-3 text-sm font-medium text-gray-900">เช็คชื่อผู้เข้าอบรม</span>
                                    </label>
                                </div>
                            </div>

                            <div
                                class="flex-1 flex flex-col md:flex-row border-t md:border-t-0 md:border-l border-gray-100">
                                <div
                                    class="w-full md:w-[150px] p-3 md:text-right font-bold text-gray-600 flex items-center justify-start md:justify-end bg-gray-50">
                                    จำนวนครั้งที่เช็คชื่อ :
                                </div>
                                <div class="flex-1 p-2 flex items-center">
                                    <input type="number" id="check_name_count" name="check_num" min="1"
                                        max="3"
                                        class="bg-gray-200 border border-gray-300 text-gray-500 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5 cursor-not-allowed"
                                        placeholder="ระบุจำนวนครั้ง" disabled
                                        value="{{ $courseSession->check_num ?? '' }}"> {{-- ใส่ค่าสมมติ หรือค่าจาก DB ถ้ามี --}}
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col bg-white">
                            <div class="p-4 flex flex-col gap-2">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="auto_close_check" name="auto_close_if_full"
                                        value="1" class="sr-only peer" {{ $courseSession->auto_close_if_full ? 'checked' : '' }}>
                                    <div
                                        class="relative w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-700
                                                    peer-checked:after:translate-x-[100%] after:content-[''] after:absolute
                                                    after:top-[2px] after:left-[2px] after:bg-white after:rounded-full
                                                    after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600">
                                    </div>
                                    <span
                                        class="ms-3 text-sm font-medium text-gray-900">ปิดรับลงทะเบียนอัตโนมัติเมื่อที่นั่งเต็ม</span>
                                </label>
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="auto_approve_check" name="auto_approve_registration"
                                        value="1" class="sr-only peer" {{ $courseSession->auto_approve_registration ? 'checked' : '' }}>
                                    <div
                                        class="relative w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-700
                                                    peer-checked:after:translate-x-[100%] after:content-[''] after:absolute
                                                    after:top-[2px] after:left-[2px] after:bg-white after:rounded-full
                                                    after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600">
                                    </div>
                                    <span
                                        class="ms-3 text-sm font-medium text-gray-900">อนุมัติการลงทะเบียนอัตโนมัติ</span>
                                </label>
                            </div>
                        </div>

                    </div>

                    <div class="p-4 text-sm text-gray-600">
                        <label>หมายเหตุ: </label>
                        <ul class="list-disc ps-5 text-sm text-gray-600">
                            <li>ช่องที่มีเครื่องหมาย <span class="text-red-500">*</span> จำเป็นต้องกรอก</li>
                            <li>วันที่และเวลาต่างๆ ใช้รูปแบบ ISO format (YYYY-MM-DDTHH:MM) เช่น 2024-12-31T23:59</li>
                            <li>หากเลือก "ปิดรับลงทะเบียนอัตโนมัติเมื่อที่นั่งเต็ม" ระบบจะปิดการลงทะเบียนทันทีเมื่อจำนวนผู้ลงทะเบียนถึงจำนวนที่นั่งทั้งหมด</li>
                            <li>หากเลือก "อนุมัติการลงทะเบียนอัตโนมัติ" ระบบจะอนุมัติการลงทะเบียนของผู้ใช้ทันทีที่มีการลงทะเบียนโดยไม่ต้องรอการอนุมัติจากผู้ดูแล</li>
                        </ul>
                    </div>

                    <div class="flex justify-center pt-4 gap-4">
                        <button type="submit"
                            class="text-gray-900 bg-blue-400 hover:bg-blue-500 focus:ring-4 focus:outline-none font-bold rounded-lg text-lg px-8 py-2.5 text-center shadow-md transition-all">
                            บันทึกการแก้ไข
                        </button>
                        <a href="{{ route('course-session.show', $courseSession->course_session_id) }}"
                            class="text-gray-900 bg-red-400 hover:bg-red-500 focus:ring-4 focus:outline-none font-bold rounded-lg text-lg px-8 py-2.5 text-center shadow-md transition-all">
                            ยกเลิก
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>

    @include('components.CourseSession.select-location-modal')

    <script>
        // 1. Logic สำหรับ Searchable Dropdown
        function toggleCourseDropdown() {
            const dropdown = document.getElementById('courseDropdown');
            dropdown.classList.toggle('hidden');
        }

        document.addEventListener('click', function(e) {
            const button = document.getElementById('courseDropdownButton');
            const dropdown = document.getElementById('courseDropdown');
            if (!button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        function filterCourses() {
            const input = document.getElementById('input-course-search');
            const filter = input.value.toLowerCase();
            const ul = document.getElementById('course_list');
            const li = ul.getElementsByTagName('li');

            for (let i = 0; i < li.length; i++) {
                const span = li[i].getElementsByTagName("span")[0];
                const txtValue = span.textContent || span.innerText;
                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    li[i].style.display = "";
                } else {
                    li[i].style.display = "none";
                }
            }
        }

        function selectCourse(id, name) {
            document.getElementById('course_name_input').value = id;
            document.getElementById('selected_course_text').textContent = name;
            document.getElementById('selected_course_text').classList.remove('text-gray-500');
            document.getElementById('selected_course_text').classList.add('text-gray-900');
            document.getElementById('courseDropdown').classList.add('hidden');
        }

        // Function สำหรับแสดงตัวอย่างรูปภาพทันที
        function previewImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('image_preview');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        // 2. Logic สำหรับเช็คชื่อ
        function toggleCheckName() {
            const checkbox = document.getElementById('is_check_name');
            const input = document.getElementById('check_name_count');

            if (checkbox.checked) {
                input.disabled = false;
                input.classList.remove('bg-gray-200', 'cursor-not-allowed', 'text-gray-500');
                input.classList.add('bg-gray-50', 'text-gray-900');
            } else {
                input.disabled = true;
                // input.value = ''; // ไม่ต้องเคลียร์ค่าตอนแก้ไข เผื่อ user กดผิด
                input.classList.add('bg-gray-200', 'cursor-not-allowed', 'text-gray-500');
                input.classList.remove('bg-gray-50', 'text-gray-900');
            }
        }

        // 3. ฟังก์ชันสำหรับ Modal เลือกสถานที่ (ต้องปรับให้เข้ากับ Component ที่มีอยู่)
        // ฟังก์ชันนี้จะถูกเรียกจากใน Modal เมื่อ user เลือกสถานที่
        function selectLocation(id, name) {
            document.getElementById('location_id').value = id;
            document.getElementById('selected_location_name').textContent = name;

            // ปิด Modal (วิธีขึ้นอยู่กับว่าใช้ library อะไร แต่ถ้าใช้ Flowbite data-attribute มันจะจัดการให้เองระดับนึง)
            // หรือถ้าใช้ custom js:
            const modal = document.getElementById('select-location-modal');
            if (modal) {
                // ซ่อน modal (logic นี้ขึ้นอยู่กับ component ของคุณ)
                // ตัวอย่าง: modal.classList.add('hidden');
                // หรือ click ที่ปุ่ม close
                const closeBtn = modal.querySelector('[data-modal-hide]');
                if (closeBtn) closeBtn.click();
            }
        }

        // Run Logic เช็คชื่อตอนโหลดหน้าเว็บ เพื่อให้ Input enable/disable ตามข้อมูลเดิม
        document.addEventListener("DOMContentLoaded", function() {
            toggleCheckName();
        });
    </script>

@endsection
