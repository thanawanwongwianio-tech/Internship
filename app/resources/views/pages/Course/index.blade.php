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
        <a href="#" class="text-gray-400">การจัดการ / </a>
        <a href="{{ route('course.index') }}" class="text-white">หลักสูตรอบรม</a>
    </div>
</div>

<div class="p-4">
    <h2 class="text-gray-800 text-lg font-bold hidden md:block">จัดการหลักสูตรอบรม</h2>
</div>

<div class="px-4 mb-6 bg-gray-100 rounded-lg">
    <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
        <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto flex-1">
            <form action="{{ route('course.index') }}" method="GET" class="w-full md:w-96">
            <div class="relative w-full">
                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-4 p-2.5"
                    placeholder="ค้นหาหลักสูตรอบรม">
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
                <form id="filterForm" action="{{ route('course.index') }}" method="GET" style="display: contents;">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                    <input type="hidden" name="direction" value="{{ request('direction') }}">

                    {{-- หลักสูตรทั้งหมด (all) --}}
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
                            <label for="filter-all" class="w-full py-3 select-none ms-2 text-sm font-medium text-heading">หลักสูตรทั้งหมด</label>
                        </div>
                    </li>

                    {{-- หลักสูตรที่เปิดเท่านั้น (open) --}}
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
                            <label for="filter-open" class="w-full py-3 select-none ms-2 text-sm font-medium text-heading">หลักสูตรที่เปิดเท่านั้น</label>
                        </div>
                    </li>

                    {{-- หลักสูตรที่ปิดเท่านั้น (close) --}}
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
                            <label for="filter-close" class="w-full py-3 select-none ms-2 text-sm font-medium text-heading">หลักสูตรที่ปิดเท่านั้น</label>
                        </div>
                    </li>
                </form>
            </ul>

        </div>
        <div class="flex items-center justify-end gap-2">
            <a href="{{ route('course.create') }}"
                class="text-blue-600 bg-white border border-blue-600 hover:bg-yellow-400 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                <svg class="w-6 h-6 text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5" />
                </svg>
                เพิ่มหลักสูตรอบรม
            </a>
        </div>
    </div>
</div>

<div class="px-4 mb-6">
    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead class="text-sm text-body bg-yellow-300 border-b border-default-medium">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium text-heading">
                        <div class="flex items-center">
                            ลำดับ
                            <a href="{{ sortableUrl('course_id', $sortColumn, $sortDirection) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    {{-- สัญลักษณ์ Sort: แสดงลูกศรตามทิศทางปัจจุบัน --}}
                                    @if ($sortColumn == 'course_id' && $sortDirection == 'asc')
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium text-heading">
                        <div class="flex items-center">
                            ชื่อหลักสูตร (ภาษาไทย)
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
                    <th scope="col" class="px-6 py-3 font-medium text-heading">
                        <div class="flex items-center">
                            ชื่อหลักสูตร (ภาษาอังกฤษ)
                            <a href="{{ sortableUrl('course_name_en', $sortColumn, $sortDirection) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    {{-- สัญลักษณ์ Sort: แสดงลูกศรตามทิศทางปัจจุบัน --}}
                                    @if ($sortColumn == 'course_name_en' && $sortDirection == 'asc')
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium text-heading">
                        สถานะ
                    </th>
                    <th scope="col" class="px-6 py-4 text-center w-[200px]">
                        จัดการ
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-50">
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{ $courses->firstItem() + $loop->index }}
                    </th>
                    <td class="px-6 py-4">
                        {{ $course->course_name_th }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $course->course_name_en }}
                    </td>
                    <td class="px-6 py-4">
                        @if ($course->status == 1)
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-1.5 rounded-full">เปิดใช้งาน</span>
                        @else
                        <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-1.5 rounded-full">ปิดใช้งาน</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('course.edit', $course->course_id) }}" type="button"
                                class="text-blue-600 hover:bg-yellow-400 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                                <svg class="w-6 h-6 text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                </svg>
                                แก้ไข
                            </a>
                            <button 
                                data-modal-target="popup-modal" 
                                data-modal-toggle="popup-modal" 
                                type="button"
                                data-course-id="{{ $course->course_id }}" 
                                class="delete-btn text-red-600 hover:bg-yellow-400 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                                <svg class="w-6 h-6 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                </svg>
                                ลบ
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                        <tr class="bg-white">
                            <td class="px-6 py-4 text-center" colspan="6">ไม่มีข้อมูลหลักสูตรอบรม</td>
                        </tr>
                @endforelse
            </tbody>
        </table>
        <nav class="flex items-center flex-column flex-wrap md:flex-row justify-between p-4" aria-label="Table navigation">
            <span class="text-sm font-normal text-body mb-4 md:mb-0 block w-full md:inline md:w-auto">
                กำลังแสดงผล
                <span class="font-semibold text-heading">{{ $courses->firstItem() }}</span>
                -
                <span class="font-semibold text-heading">{{ $courses->lastItem() }}</span>
                จาก
                <span class="font-semibold text-heading">{{ $courses->total() }}</span>
            </span>
            {{ $courses->links('pagination::tailwind') }}
        </nav>
    </div>
</div>

@include('components.Course.delete-modal')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteForm = document.getElementById('deleteForm');

        // *** กำหนด ID Placeholder ให้ง่ายและแน่นอน ***
        const deleteUrl = '{{ route("course.destroy", ["id" => "__id__"]) }}'; 

        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function () {
                const courseId = this.getAttribute('data-course-id');
                
                // *** แทนที่ Placeholder ที่แน่นอนด้วย ID ***
                const finalUrl = deleteUrl.replace('__id__', courseId);
                
                deleteForm.setAttribute('action', finalUrl);
            });
        });
    });
</script>

@endsection