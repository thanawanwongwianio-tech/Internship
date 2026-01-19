@extends('layouts.main')
@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-white">สถานะการลงทะเบียน</span>
        </div>
    </div>

    <div class="p-4">
        <div class="px-4 py-3 bg-white rounded-lg shadow-md flex items-center justify-between">
            <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">ผลการลงทะเบียนเข้าร่วมอบรม</h2>
        </div>
    </div>
    <div class="relative w-full md:w-64 ml-4">
                    <form method="GET" action="{{ route('statusenrollment') }}" class="relative w-full md:w-64">
                        <input type="text" id="search" name="search" value="{{ request('search') }}"
                                class="bg-white border border-gray-400 text-sm rounded-lg block w-full pl-4 p-2.5"
                                placeholder="ค้นหาหลักสูตรอบรม" />
                    </form>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
    </div>

    <div class="px-4 py-4">

        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet">

<div id="enrollment-table">
        <div class="relative overflow-x-auto shadow-sm rounded-lg border border-gray-200">
            <table class="w-full text-sm text-left text-gray-800">
                {{-- ส่วนหัวตาราง --}}
                <thead class="text-sm text-body bg-yellow-300 border-b border-default-medium">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center w-12">
                            <div class="flex items-center justify-center">
                                ลำดับ
                                <a href="#">
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    </svg>
                                </a>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center min-w-[200px]">
                            <div class="flex items-center justify-center">
                                ชื่อหลักสูตรอบรม
                                <a href="#">
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    </svg>
                                </a>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center min-w-[200px]">
                            <div class="flex items-center justify-center">
                                สถานที่อบรม
                                <a href="#">
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    </svg>
                                </a>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                วันที่ลงทะเบียน
                                <a href="#">
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    </svg>
                                </a>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                ที่นั่ง/เหลือ
                                <a href="#">
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    </svg>
                                </a>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                ผลการยืนยัน
                                <a href="#">
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    </svg>
                                </a>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                            จัดการ
                        </th>
                    </tr>
                </thead>
                {{-- ส่วนของตัว body ตาราง --}}
                <tbody class="divide-y divide-gray-200">
                    @forelse ($enrollments as $enrollment)
                        <tr class="bg-white hover:bg-gray-50">
                            <td class="px-6 py-4 text-center font-medium">
                                {{ $enrollments->firstItem() + $loop->index }}
                            </td>
                            <td class="px-6 py-4">
                                {{ optional($enrollment->courseSession->course)->course_name_th ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                    @php
                                        $locations = $enrollment->courseSession->locations
                                            ->pluck('room_name')
                                            ->join(', ');
                                    @endphp
                                        {{ $locations ?: '-' }}
    
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{-- registration_date: format with Carbon --}}
                                {{ \Carbon\Carbon::parse($enrollment->registration_date)->locale('th')->addYears(543)->translatedFormat('j F Y') }}
                                <br>
                                <span
                                    class="text-gray-500">{{ $enrollment->registration_date ? \Carbon\Carbon::parse($enrollment->registration_date)->translatedFormat('H:i') : '-' }}
                                    น.</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{-- seats_total / booked should come from related session/course, placeholder if missing --}}
                                @php
                                    $courseSession = $enrollment->courseSession;
                                    // prefer enrollments_count when available (use withCount in controller for efficiency)
                                    $enrolledCount = $courseSession->enrollments
                                        ->where('registration_status', 1)
                                        ->count();

                                    $seatsTotal = $courseSession->seats_total ?? 0;
                                    $seatsLeft = max(0, $seatsTotal - $enrolledCount);
                                    $seatsDisplay = $seatsTotal . '/' . $seatsLeft;

                                @endphp
                                {{ $seatsDisplay }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $status = $enrollment->registration_status ?? '';
                                @endphp

                                @if ($status == 1)
                                    <span
                                        class="bg-[#CFFFD6] text-[#00A84D] text-xs font-bold px-4 py-1.5 rounded-full min-w-[80px] inline-block">สำเร็จ</span>
                                @elseif ($status == 2)
                                    <span
                                        class="bg-[#FFEBD2] text-[#B35A00] text-xs font-bold px-4 py-1.5 rounded-full min-w-[80px] inline-block">รอตรวจสอบ</span>
                                @elseif ($status == 3)
                                    <span
                                        class="bg-red-100 text-red-600 text-xs font-bold px-4 py-1.5 rounded-full min-w-[80px] inline-block">ยกเลิก</span>
                                @else
                                    <span
                                        class="bg-gray-100 text-gray-600 text-xs font-bold px-4 py-1.5 rounded-full min-w-[80px] inline-block">{{ $status ?: '-' }}</span>
                                @endif
                                
                                {{-- <span class="
    px-2 py-1 rounded text-xs font-semibold
    @if($enrollment->registration_status == 1) bg-green-100 text-green-700
    @elseif($enrollment->registration_status == 2) bg-yellow-100 text-yellow-700
    @elseif($enrollment->registration_status == 3) bg-red-100 text-red-700
    @endif
">
    {{ $enrollment->registration_status_text }}
</span> --}}

                            </td>
                           <td class="px-6 py-4">
    <div class="flex items-center justify-center gap-4">
                {{-- ปุ่มดูรายละเอียด --}}
                @php
    $course = $courseSession->course;
    $start = \Carbon\Carbon::parse($courseSession->session_start_datetime)->locale('th');
    $end = \Carbon\Carbon::parse($courseSession->session_end_datetime)->locale('th');
    $regStart = \Carbon\Carbon::parse($courseSession->registration_start)->locale('th');
    $regEnd = \Carbon\Carbon::parse($courseSession->registration_end)->locale('th');
@endphp
        <button
            data-modal-target="detailcourse-dg"
            data-modal-toggle="detailcourse-dg"
            data-course-name="{{ $enrollment->courseSession->course->course_name_th ?? '-' }}"
            data-course-desc="{{ $course->description ?? '-' }}"
            data-course-instructor="{{ $courseSession->lecturer_name ?? '-' }}"
            data-location=" @php
        $locations = $enrollment->courseSession->locations
            ->pluck('room_name')
            ->join(', ');
    @endphp
        {{ $locations ?: '-' }}"
            data-link="{{ $courseSession->online_link }}"
            data-start="{{ $start->copy()->addYears(543)->translatedFormat('j F Y H:i') }} น."
            data-end="{{ $end->copy()->addYears(543)->translatedFormat('j F Y H:i') }} น."
                data-status="{{ $enrollment->registration_status }}"
    data-note="{{ $enrollment->note ?? '' }}"
    data-cancel-by="{{ $enrollment->cancel_by ?? '' }}"
            class="open-detail-modal flex items-center text-blue-600 hover:text-blue-800 font-medium text-xs"
        >
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12H9m12 0A9 9 0 11 3 12a9 9 0 0121 0z"/>
            </svg>
            ดูรายละเอียด
        </button>
        @if($enrollment->registration_status !== 3)
        <button
            data-modal-target="cancelcourse-dg"
            data-modal-toggle="cancelcourse-dg"
            data-enrollment-id="{{ $enrollment->enrollment_id }}"
            class="open-cancel-modal flex items-center text-red-500 hover:text-red-700 font-medium text-xs">
            <svg class="w-4 h-4 mr-1 border border-red-500 rounded-sm p-[1px]" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                    d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            ยกเลิก
        </button>
        @endif
    </div>
</td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-4 text-center text-body">
                                ไม่มีรอบการอบรม
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
<nav class="flex items-center flex-wrap justify-between p-4 bg-white border-t border-gray-200">
            <span class="text-sm font-normal text-body mb-4 md:mb-0 block w-full md:inline md:w-auto">
                กำลังแสดงผล
                <span class="font-semibold text-heading">{{ $enrollments->firstItem() }}</span>
                -
                <span class="font-semibold text-heading">{{ $enrollments->lastItem() }}</span>
                จาก
                <span class="font-semibold text-heading">{{ $enrollments->total() }}</span>
            </span>
            {{ $enrollments->links('pagination::tailwind') }}
        </nav>
        </div>
    </div>

    {{-- ส่วนของ cancel-dg  --}}
<div id="cancelcourse-dg" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-50 backdrop-blur-sm">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white border border-gray-200 rounded-lg shadow-sm p-4 md:p-6">
                        {{-- ปุ่มกากบาท (X) มุมขวาบน --}}
            {{-- data-modal-hide="confirm-delete-modal": กดแล้วสั่งปิด Modal ตัวนี้ --}}
            <button type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="cancelcourse-dg">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="p-4 md:p-5 text-center">
                {{-- ไอคอนตกใจตรงกลาง --}}
                <svg class="mx-auto mb-4 text-gray-400 w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                    <h3 class="mb-5 text-lg font-normal text-gray-500">ต้องการยกเลิกการลงทะเบียนใช่หรือไม่?</h3>


            <form id="cancel-form" method="POST">
                @csrf
                @method('PATCH')
    {{-- เหตุผลการยกเลิก --}}
    <div class="mb-4 text-left">
        <label class="block text-sm font-medium text-gray-700 mb-1">
            เหตุผลในการยกเลิก <span class="text-red-500">*</span>
        </label>
        <textarea
            name="note"
            rows="3"
            required
            class="w-full rounded-lg border border-gray-300 text-sm p-2.5 focus:ring-blue-500 focus:border-blue-500"
            placeholder="กรุณาระบุเหตุผลในการยกเลิก"></textarea>
    </div>

    {{-- ใครเป็นคนยกเลิก --}}
    <input type="hidden" name="cancel_by" value="user">
                <div class="flex items-center justify-center gap-4">
                    <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-bold rounded-lg text-sm px-8 py-2.5 text-center shadow-md">
                        ใช่
                    </button>
                    <button type="button" data-modal-hide="cancelcourse-dg" class="text-white bg-red-500 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-bold rounded-lg text-sm px-8 py-2.5 text-center shadow-md">
                        ไม่
                    </button>
                </div>
            </form>
</div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.open-cancel-modal').forEach(button => {
    button.addEventListener('click', function () {
        const enrollmentId = this.dataset.enrollmentId;
        const form = document.getElementById('cancel-form');

        form.action = `/enrollment/${enrollmentId}/cancel`;
    });
});
</script>
<script>
const searchInput = document.getElementById('search');
let timer = null;

searchInput.addEventListener('keyup', function () {
    clearTimeout(timer);

    timer = setTimeout(() => {
        const search = this.value;

        fetch(`{{ route('statusenrollment') }}?search=${encodeURIComponent(search)}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            document.getElementById('enrollment-table').innerHTML =
                doc.getElementById('enrollment-table').innerHTML;
        });
    }, 300); // debounce
});
</script>

<div id="detailcourse-dg" tabindex="-1"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="relative bg-white rounded-lg shadow-lg w-full max-w-2xl p-6">

        {{-- ปุ่มปิด --}}
        <button type="button"
            class="absolute top-3 right-3 text-gray-400 hover:text-gray-700"
            data-modal-hide="detailcourse-dg">
            ✕
        </button>

        <h3 id="dc-title" class="text-xl font-semibold text-center mb-6">
            ชื่อหลักสูตร
        </h3>

        <div class="space-y-3 text-sm">
            <div class="flex">
                <span class="w-28 font-medium">รายละเอียด :</span>
                <span id="dc-desc">-</span>
            </div>

            <div class="flex">
                <span class="w-28 font-medium">ชื่อวิทยากร :</span>
                <span id="dc-instructor">-</span>
            </div>

            <div class="flex">
                <span class="w-28 font-medium">สถานที่ :</span>
                <span id="dc-location">-</span>
            </div>

            <div class="flex">
                <span class="w-28 font-medium">ลิงก์อบรม :</span>
                <a id="dc-link" href="#" target="_blank"
                   class="text-blue-600 hover:underline">-</a>
            </div>

            <div class="flex">
                <span class="w-28 font-medium">วันที่เริ่ม :</span>
                <span id="dc-start">-</span>
            </div>

            <div class="flex">
                <span class="w-28 font-medium">วันที่สิ้นสุด :</span>
                <span id="dc-end">-</span>
            </div>

<div id="cancel-wrapper" class="hidden">
    <div class="mb-2">
        <span class="font-medium text-red-700">เหตุผลการยกเลิก :</span>
        <span id="cancel-note" class="text-gray-700"></span>
        <span class="font-medium text-red-700">By : </span>
        <span id="cancel-by"></span>
    </div>

    {{-- <div class="text-xs text-gray-500">
        By <span id="cancel-by"></span>
    </div> --}}
</div>

            
        </div>
    </div>
</div>
<script>
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.open-detail-modal');
    if (!btn) return;

    document.getElementById('dc-title').textContent = btn.dataset.courseName;
    document.getElementById('dc-desc').textContent = btn.dataset.courseDesc;
    document.getElementById('dc-instructor').textContent = btn.dataset.courseInstructor;
    document.getElementById('dc-location').textContent = btn.dataset.location;

    const linkEl = document.getElementById('dc-link');
    if (btn.dataset.link && btn.dataset.link !== '-') {
        linkEl.href = btn.dataset.link;
        linkEl.textContent = btn.dataset.link;
    } else {
        linkEl.textContent = '-';
        linkEl.removeAttribute('href');
    }

    document.getElementById('dc-start').textContent = btn.dataset.start;
    document.getElementById('dc-end').textContent = btn.dataset.end;
        const status = btn.dataset.status;
    const note = btn.dataset.note;
    const cancelBy = btn.dataset.cancelBy;

    const cancelBox = document.getElementById('cancel-info');
    const wrapper = document.getElementById('cancel-wrapper');

    document.getElementById('cancel-by').innerText =
    cancelBy === 'admin' ? 'Admin' : 'User';

    // เงื่อนไข: แสดงเฉพาะสถานะ "ยกเลิก"
    // ซ่อนก่อนทุกครั้ง
    wrapper.classList.add('hidden');

    if (status === '3') {
        document.getElementById('cancel-note').innerText = note || '-';
        document.getElementById('cancel-by').innerText = cancelBy || '-';

        wrapper.classList.remove('hidden');
    }

    // เปิด dialog (ถ้าใช้ Flowbite)
    document.getElementById('detail-modal').classList.remove('hidden');
});
function closeDetailModal() {
    document.getElementById('detail-modal').classList.add('hidden');

    // reset cancel info
    document.getElementById('cancel-info').classList.add('hidden');
    document.getElementById('cancel-note').textContent = '';
    document.getElementById('cancel-by').textContent = '';
}

</script>



@endsection
