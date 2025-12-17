@extends('layouts.main')

@php
// Helper function สำหรับสร้าง URL ลิงก์ Sort
function sortableUrl($column, $currentSortColumn, $currentSortDirection) {
    // หากคลิกคอลัมน์เดิม ให้สลับทิศทาง (asc/desc)
    if ($column === $currentSortColumn) {
        $direction = ($currentSortDirection === 'asc') ? 'desc' : 'asc';
    } else {
        // หากคลิกคอลัมน์ใหม่ ให้เริ่มต้นด้วย 'asc'
        $direction = 'asc';
    }

    // ใช้ request()->except('page') เพื่อไม่ส่งค่า page กลับไปในการ Sort ครั้งแรก
    // และใช้ request()->query() เพื่อรักษา Query Parameter อื่นๆ (เช่น search, filter)
    return request()->fullUrlWithQuery(array_merge(
        request()->except(['page', 'sort', 'direction']),
        ['sort' => $column, 'direction' => $direction]
        ));
}
@endphp

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('course-session.index') }}" class="text-white">รอบการอบรม</a>
    </div>
</div>

<div class="p-4">
    <h2 class="text-gray-800 text-lg font-bold hidden md:block">จัดการรอบการอบรม</h2>
</div>

<div class="px-4 mb-6 bg-gray-100 rounded-lg">
    <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
        <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto flex-1">
            <form action="{{ route('course-session.index') }}" method="GET" class="w-full md:w-96">
            <div class="relative w-full">
                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-4 p-2.5"
                    placeholder="ค้นหารอบการอบรม">
                <button type="submit" class="absolute inset-y-0 right-0 flex items-center pr-3">
                    <svg class="w-5 h-5 text-gray-500 hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </div>
            </form>
        </div>

        <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto flex-1">
            <ul class="items-center w-full text-sm font-medium text-heading bg-neutral-primary-soft border border-default rounded-lg sm:flex">
        
                {{-- *** Main Form สำหรับ Filter (ใช้ GET) *** --}}
                <form id="filterForm" action="{{ route('course-session.index') }}" method="GET" style="display: contents;">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                    <input type="hidden" name="direction" value="{{ request('direction') }}">

                    {{-- รอบการอบรมทั้งหมด (all) --}}
                    <li class="w-full border-b border-default sm:border-b-0 sm:border-r">
                        <div class="flex items-center ps-3">
                            <input 
                                id="filter-all" 
                                type="radio" 
                                value="all" 
                                name="filter" 
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-4 h-4 text-neutral-primary border border-default-medium rounded-full"
                                {{ $filter === 'all' ? 'checked' : '' }}
                            >
                            <label for="filter-all" class="w-full py-3 select-none ms-2 text-sm font-medium text-heading">รอบการอบรมทั้งหมด</label>
                        </div>
                    </li>

                    {{-- รอบการอบรมที่เปิดเท่านั้น (open) --}}
                    <li class="w-full border-b border-default sm:border-b-0 sm:border-r">
                        <div class="flex items-center ps-3">
                            <input 
                                id="filter-open" 
                                type="radio" 
                                value="open" 
                                name="filter" 
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-4 h-4 text-neutral-primary border border-default-medium rounded-full"
                                {{ $filter === 'open' ? 'checked' : '' }}
                            >
                            <label for="filter-open" class="w-full py-3 select-none ms-2 text-sm font-medium text-heading">รอบการอบรมที่เปิด</label>
                        </div>
                    </li>

                    {{-- รอบการอบรมที่ปิดเท่านั้น (close) --}}
                    <li class="w-full border-b border-default sm:border-b-0 sm:border-r">
                        <div class="flex items-center ps-3">
                            <input 
                                id="filter-close" 
                                type="radio" 
                                value="close" 
                                name="filter" 
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-4 h-4 text-neutral-primary border border-default-medium rounded-full"
                                {{ $filter === 'close' ? 'checked' : '' }}
                            >
                            <label for="filter-close" class="w-full py-3 select-none ms-2 text-sm font-medium text-heading">รอบการอบรมที่ปิด</label>
                        </div>
                    </li>
                </form>
            </ul>
        </div>

        <div class="flex items-center justify-end gap-2">
            <a href="{{ route('course-session.create') }}"
                class="text-blue-600 bg-white border border-blue-600 hover:bg-blue-400 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                <svg class="w-6 h-6 text-blue-600 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5" />
                </svg>
                เพิ่มรอบการอบรม
            </a>
        </div>
    </div>
</div>
<!-- ตาราง -->
<div class="px-4 mb-6">
    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead class="text-sm text-body bg-yellow-300 border-b border-default-medium">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                        <div class="flex items-center justify-center">
                            ลำดับ
                            <a href="{{ sortableUrl('course_session_id', $sortColumn, $sortDirection) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    {{-- สัญลักษณ์ Sort: แสดงลูกศรตามทิศทางปัจจุบัน --}}
                                    @if ($sortColumn == 'course_session_id' && $sortDirection == 'asc')
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center min-w-[200px]">
                        <div class="flex items-center justify-center">
                            ชื่อหลักสูตรอบรม
                            <a href="{{ sortableUrl('course_name_th', $sortColumn, $sortDirection) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    {{-- สัญลักษณ์ Sort: แสดงลูกศรตามทิศทางปัจจุบัน --}}
                                    @if ($sortColumn == 'course_name_th' && $sortDirection == 'asc')
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center">
                            สถานที่
                            <a href="{{ sortableUrl('room_name', $sortColumn, $sortDirection) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    {{-- สัญลักษณ์ Sort: แสดงลูกศรตามทิศทางปัจจุบัน --}}
                                    @if ($sortColumn == 'room_name' && $sortDirection == 'asc')
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center">
                            วันที่เริ่ม
                            <a href="{{ sortableUrl('session_start_datetime', $sortColumn, $sortDirection) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    {{-- สัญลักษณ์ Sort: แสดงลูกศรตามทิศทางปัจจุบัน --}}
                                    @if ($sortColumn == 'session_start_datetime' && $sortDirection == 'asc')
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center">
                            วันที่สิ้นสุด
                            <a href="{{ sortableUrl('session_end_datetime', $sortColumn, $sortDirection) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    {{-- สัญลักษณ์ Sort: แสดงลูกศรตามทิศทางปัจจุบัน --}}
                                    @if ($sortColumn == 'session_end_datetime' && $sortDirection == 'asc')
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center">
                            ที่นั่ง/เหลือ
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                        <div class="flex items-center justify-center">
                            สถานะ
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                        จัดการ
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courseSessions as $courseSession)
                <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-50">
                    <th scope="row" class="px-4 py-4 font-medium text-heading whitespace-nowrap text-center">
                        {{ $courseSessions->firstItem() + $loop->index }}
                    </th>
                    <td class="px-4 py-4 font-medium text-heading text-center">
                        {{ $courseSession->course->course_name_th }}<br>
                        <span class="text-xs text-gray-500">{{ $courseSession->course->course_name_en }}</span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        {{-- วนลูปผ่าน Locations ที่เกี่ยวข้อง --}}
                        @forelse ($courseSession->locations as $location)
                            <span class="block text-sm">
                                {{ $location->room_name }}<br>
                            </span>
                        @empty
                            <span class="text-xs text-gray-500">ไม่ระบุ</span>
                        @endforelse
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        @php
                            $start_datetime = \Carbon\Carbon::parse($courseSession->session_start_datetime)->locale('th');
                            $start_date = $start_datetime->translatedFormat('d F Y');
                            $start_time = $start_datetime->translatedFormat('H:i น.');
                        @endphp
                        
                        {{ $start_date }}
                        <p class="mt-1 text-sm text-gray-700">{{ $start_time }}</p>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        @php
                            $end_datetime = \Carbon\Carbon::parse($courseSession->session_end_datetime)->locale('th');
                            $end_date = $end_datetime->translatedFormat('d F Y');
                            $end_time = $end_datetime->translatedFormat('H:i น.');
                        @endphp
                        {{ $end_date }}
                        <p class="mt-1 text-sm text-gray-700">{{ $end_time }}</p>
                    </td>
                    <td class="px-4 py-4 text-center">
                        @php
                            $enrolledCount = $courseSession->enrollments_count;
                            $seatsLeft = $courseSession->seats_total - $enrolledCount;
                        @endphp
                        {{ $courseSession->seats_total }} / {{ $seatsLeft }}
                    </td>
                    <td class="text-center">
                        @if ($courseSession->session_status == 'open')
                        <span class="text-green-600 font-medium">เปิดลงทะเบียน</span>
                        @else
                        <span class="text-red-600 font-medium">ปิดลงทะเบียน</span>
                        @endif
                    </td>
                    <td class="text-right px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('course-session.show', $courseSession->course_session_id) }}" 
                               class="text-blue-600 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center transition-colors">
                                <svg class="w-6 h-6 text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                </svg>
                            </a>
                            
                            <button type="button" class="text-red-600 hover:bg-yellow-400 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center">
                                <svg class="w-6 h-6 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-4 text-center text-body">
                        ไม่มีรอบการอบรม
                    </td>
                @endforelse
            </tbody>
        </table>
        <nav class="flex items-center flex-column flex-wrap md:flex-row justify-between p-4" aria-label="Table navigation">
            <span class="text-sm font-normal text-body mb-4 md:mb-0 block w-full md:inline md:w-auto">
                กำลังแสดงผล
                <span class="font-semibold text-heading">{{ $courseSessions->firstItem() }}</span>
                -
                <span class="font-semibold text-heading">{{ $courseSessions->lastItem() }}</span>
                จาก
                <span class="font-semibold text-heading">{{ $courseSessions->total() }}</span>
            </span>
            {{ $courseSessions->links('pagination::tailwind') }}
        </nav>
    </div>
</div>
@endsection