@extends('layouts.main')
@php
    // Helper function สำหรับสร้าง URL ลิงก์ Sort
    function sortableUrl($column, $currentSortColumn, $currentSortDirection)
    {
        // หากคลิกคอลัมน์เดิม ให้สลับทิศทาง (asc/desc)
        if ($column === $currentSortColumn) {
            $direction = $currentSortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            // หากคลิกคอลัมน์ใหม่ ให้เริ่มต้นด้วย 'asc'
            $direction = 'asc';
        }

        // ใช้ request()->except('page') เพื่อไม่ส่งค่า page กลับไปในการ Sort ครั้งแรก
        // และใช้ request()->query() เพื่อรักษา Query Parameter อื่นๆ (เช่น search, filter)
        return request()->fullUrlWithQuery(
            array_merge(request()->except(['page', 'sort', 'direction']), [
                'sort' => $column,
                'direction' => $direction,
            ]),
        );
    }
@endphp
@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-gray-400">การจัดการ / </span>
            <a href="{{ route('location') }}" class="text-white">สถานที่อบรม</a>
        </div>
    </div>

    <div class="p-4">
        <h2 class="text-gray-800 text-lg font-bold hidden md:block">ประเภทการอบรม</h2>
    </div>

    <div class="px-4 mb-6 bg-gray-100 rounded-lg">
        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto flex-1">
                <form action="{{ route('location') }}" method="GET" class="w-full md:w-96">
                    <div class="relative w-full">
                        <input type="text" name="search" value="{{ request('search') ?? ($search ?? '') }}"
                            class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-4 p-2.5"
                            placeholder="ค้นหาสถานที่อบรม">
                        <button type="submit" class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <svg class="w-5 h-5 text-gray-500 hover:text-gray-700" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto flex-1">
                <ul
                    class="items-center w-full text-sm font-medium text-heading bg-neutral-primary-soft border border-default rounded-lg sm:flex">
                    <form id="filterForm" action="{{ route('location') }}" method="GET" style="display: contents;">
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        <input type="hidden" name="direction" value="{{ request('direction') }}">

                        <li class="w-full border-b border-default sm:border-b-0 sm:border-r">
                            <div class="flex items-center ps-3">
                                <input id="filter-all" type="radio" value="all" name="filter"
                                    onchange="document.getElementById('filterForm').submit()"
                                    class="w-4 h-4 text-neutral-primary border-default-medium bg-neutral-secondary-medium rounded-full checked:border-brand focus:ring-2 focus:outline-none focus:ring-brand-subtle border border-default appearance-none"
                                    {{ isset($filter) && $filter === 'all' ? 'checked' : '' }}>
                                <label for="filter-all"
                                    class="w-full py-3 select-none ms-2 text-sm font-medium text-heading">สถานะทั้งหมด</label>
                            </div>
                        </li>

                        <li class="w-full border-b border-default sm:border-b-0 sm:border-r">
                            <div class="flex items-center ps-3">
                                <input id="filter-open" type="radio" value="open" name="filter"
                                    onchange="document.getElementById('filterForm').submit()"
                                    class="w-4 h-4 text-neutral-primary border-default-medium bg-neutral-secondary-medium rounded-full checked:border-brand focus:ring-2 focus:outline-none focus:ring-brand-subtle border border-default appearance-none"
                                    {{ isset($filter) && $filter === 'open' ? 'checked' : '' }}>
                                <label for="filter-open"
                                    class="w-full py-3 select-none ms-2 text-sm font-medium text-heading">สถานะที่เปิดใช้งาน</label>
                            </div>
                        </li>

                        <li class="w-full border-b border-default sm:border-b-0 sm:border-r">
                            <div class="flex items-center ps-3">
                                <input id="filter-closed" type="radio" value="close" name="filter"
                                    onchange="document.getElementById('filterForm').submit()"
                                    class="w-4 h-4 text-neutral-primary border-default-medium bg-neutral-secondary-medium rounded-full checked:border-brand focus:ring-2 focus:outline-none focus:ring-brand-subtle border border-default appearance-none"
                                    {{ isset($filter) && $filter === 'close' ? 'checked' : '' }}>
                                <label for="filter-closed"
                                    class="w-full py-3 select-none ms-2 text-sm font-medium text-heading">สถานะที่ปิดใช้งาน</label>
                            </div>
                        </li>
                    </form>
                </ul>
            </div>
            {{-- Dialog เพิ่ม --}}
            <button type="button" data-modal-toggle="addlocation-dg"
                class="text-blue-600 bg-white border border-blue-600 hover:bg-blue-400 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                <svg class="w-6 h-6 text-blue-600 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                    height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 12h14m-7 7V5" />
                </svg>
                เพิ่มสถานที่อบรม
            </button>
        </div>
    </div>

    <div class="px-4 pb-8">
        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
            <table class="w-full text-sm text-left rtl:text-right text-body">
                <thead class="text-sm text-body bg-yellow-300 border-b border-default-medium">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center w-12">
                            <div class="flex items-center justify-center">
                                ลำดับ
                                <a href="{{ sortableUrl('location_id', $sortColumn, $sortDirection) }}">
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        {{-- สัญลักษณ์ Sort: แสดงลูกศรตามทิศทางปัจจุบัน --}}
                                        @if ($sortColumn == 'location_id' && $sortDirection == 'asc')
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                        @else
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                        @endif
                                    </svg>
                                </a>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center min-w-[200px]">
                            <div class="flex items-center justify-center">
                                ประเภท/สถานที่
                                <a href="{{ sortableUrl('location_type', $sortColumn, $sortDirection) }}">
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        {{-- สัญลักษณ์ Sort: แสดงลูกศรตามทิศทางปัจจุบัน --}}
                                        @if ($sortColumn == 'course_name_th' && $sortDirection == 'asc')
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                        @else
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                        @endif
                                    </svg>
                                </a>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                ชื่อห้อง
                                <a href="{{ sortableUrl('room_name', $sortColumn, $sortDirection) }}">
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        {{-- สัญลักษณ์ Sort: แสดงลูกศรตามทิศทางปัจจุบัน --}}
                                        @if ($sortColumn == 'course_name_th' && $sortDirection == 'asc')
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                        @else
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                        @endif
                                    </svg>
                                </a>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                ชั้น
                                <a href="{{ sortableUrl('floor', $sortColumn, $sortDirection) }}">
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        {{-- สัญลักษณ์ Sort: แสดงลูกศรตามทิศทางปัจจุบัน --}}
                                        @if ($sortColumn == 'course_name_th' && $sortDirection == 'asc')
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                        @else
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                        @endif
                                    </svg>
                                </a>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                ตารางการใช้ห้อง
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                            จัดการ
                        </th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($locations as $loc)
                        <tr class="border-b bg-white hover:bg-gray-50">
                            <td class="px-6 py-4 text-center font-medium">{{ $locations->firstItem() + $loop->index }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{ $loc->location_type ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{ $loc->room_name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{ $loc->floor ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{-- ตารางการใช้ห้อง (ยังไม่มีข้อมูล) --}}
                                -
                            </td>

                            <td class="items-center px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer toggle-switch"
                                            data-id="{{ $loc->location_id }}" {{ $loc->is_active ? 'checked' : '' }}>
                                        <div
                                            class="relative w-9 h-5 bg-neutral-quaternary rounded-full peer dark:bg-gray-700
                                                    peer-checked:after:translate-x-4 after:content-[''] after:absolute after:top-0.5
                                                    after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4
                                                    after:transition-all peer-checked:bg-green-600">
                                        </div>
                                    </label>

                                    <button data-modal-target="popup-location-modal"
                                        data-modal-toggle="popup-location-modal" type="button"
                                        data-location-id="{{ $loc->location_id }}"
                                        class="delete-btn text-red-600 hover:underline flex items-center gap-1">
                                        <svg class="w-6 h-6 text-red-600" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                        </svg>
                                        ลบ
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white">
                            <td class="px-6 py-4 text-center" colspan="6">ไม่มีข้อมูลสถานที่</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <nav class="flex items-center flex-column flex-wrap md:flex-row justify-between p-4" aria-label="Table navigation">
            <span class="text-sm font-normal text-body mb-4 md:mb-0 block w-full md:inline md:w-auto">
                กำลังแสดงผล
                <span class="font-semibold text-heading">{{ $locations->firstItem() }}</span>
                -
                <span class="font-semibold text-heading">{{ $locations->lastItem() }}</span>
                จาก
                <span class="font-semibold text-heading">{{ $locations->total() }}</span>
            </span>
            {{ $locations->links('pagination::tailwind') }}
        </nav>
        </div>
    </div>
    @include('pages.Location.dialogAddlocation')

    {{-- ส่วนของ อัปเดต toggle สถานะ --}}
    <script>
        document.addEventListener("change", function(e) {
            if (e.target.classList.contains("toggle-switch")) {

                let id = e.target.dataset.id;

                fetch("/location/toggle/" + id, {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Content-Type": "application/json",
                        },
                    })
                    .then(res => res.json())
                    .then(data => {
                        console.log("Status updated:", data.status);
                    })
                    .catch(err => console.error(err));
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForm = document.getElementById('deleteForm');
            const deleteUrl = '{{ route('location.destroy', ['id' => '__id__']) }}';

            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const locationId = this.dataset.locationId || this.getAttribute(
                        'data-location-id') || this.getAttribute('data-course-id');
                    if (!locationId) return;
                    const finalUrl = deleteUrl.replace('__id__', locationId);
                    deleteForm.setAttribute('action', finalUrl);

                    // show modal
                    const modal = document.getElementById('popup-location-modal');
                    if (modal) {
                        modal.classList.remove('hidden');
                        document.body.style.overflow = 'hidden';
                    }
                });
            });
            // hide modal when clicking data-modal-hide or clicking outside
            document.addEventListener('click', function(e) {
                const closeBtn = e.target.closest('[data-modal-hide="popup-location-modal"]');
                const modal = document.getElementById('popup-location-modal');
                if (closeBtn && modal) {
                    modal.classList.add('hidden');
                    document.body.style.overflow = '';
                }
                // clicking the backdrop directly (id or class) - fallback
                if (e.target.id === 'popup-location-modal' && modal) {
                    modal.classList.add('hidden');
                    document.body.style.overflow = '';
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    const modal = document.getElementById('popup-location-modal');
                    if (modal && !modal.classList.contains('hidden')) {
                        modal.classList.add('hidden');
                        document.body.style.overflow = '';
                    }
                }
            });
        });
    </script>

    @include('components.Location.delete-location-modal')
@endsection
