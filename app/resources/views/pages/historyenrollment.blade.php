@extends('layouts.main')
@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-white">ประวัติการอบรม</span>
        </div>
    </div>

    <div class="p-4">
        <div class="px-4 py-3 bg-white rounded-lg shadow-md flex items-center justify-between">
            <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">การอบรมที่เคยเข้าร่วม</h2>
        </div>
    </div>

    <div class="relative w-full md:w-64 ml-4">
        <form method="GET" action="{{ route('historyenrollment') }}" class="relative w-full md:w-64">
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
                                    วันที่เริ่ม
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
                                    วันที่สิ้นสุด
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
                                    ผลการอบรม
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
                    {{-- ส่วนเนื้อหาตาราง --}}
                    <tbody>
                        @forelse ($enrollments as $enrollment)
                            <tr class="bg-white hover:bg-gray-50">
                                <td class="px-6 py-4 text-center font-medium">
                                    {{ $enrollments->firstItem() + $loop->index }}</td>
                                <td class="px-6 py-4">
                                    {{ optional($enrollment->courseSession?->course)->course_name_th ?? '-' }}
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
                                    @php
                                        $start = \Carbon\Carbon::parse(
                                            $enrollment->courseSession->session_start_datetime,
                                        )->locale('th');
                                        $end = \Carbon\Carbon::parse(
                                            $enrollment->courseSession->session_end_datetime,
                                        )->locale('th');

                                        $start_date = $start->copy()->addYears(543)->translatedFormat('j F Y');
                                        $start_time = $start->translatedFormat('H:i');

                                        $end_date = $end->copy()->addYears(543)->translatedFormat('j F Y');
                                        $end_time = $end->translatedFormat('H:i');
                                    @endphp
                                    {{ $start_date }}
                                    <br>
                                    <span class="text-gray-500">{{ $start_time }} น.</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    {{ $end_date }}
                                    <br>
                                    <span class="text-gray-500">{{ $end_time }} น.</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    {{ $enrollment->completion_status == 1 ? 'ผ่าน' : 'ไม่ผ่าน' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-6">
                                        <!-- ประเมิน -->
                                        @if ($enrollment->evaluation_status == 1)
                                            <button disabled
                                                class="flex flex-col items-center text-gray-600  cursor-not-allowed">
                                                <span
                                                    class="w-9 h-9 rounded-full  flex items-center justify-center shadow-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5h6M4 7v12a2 2 0 002 2h12a2 2 0 002-2V7M7 7l10 0M9 11l6 0M9 15l6 0" />
                                                    </svg>
                                                </span>
                                                <span class="text-xs mt-1">ประเมินแล้ว</span>
                                            </button>
                                        @elseif($enrollment->completion_status != 1)
                                            <button disabled
                                                class="flex flex-col items-center text-gray-400  cursor-not-allowed">
                                                <span
                                                    class="w-9 h-9 rounded-full  flex items-center justify-center shadow-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5h6M4 7v12a2 2 0 002 2h12a2 2 0 002-2V7M7 7l10 0M9 11l6 0M9 15l6 0" />
                                                    </svg>
                                                </span>
                                                <span class="text-xs mt-1">ยังไม่ผ่านการอบรม</span>
                                            </button>
                                        @else
                                            <form method="POST" action="{{ route('sendtoassess') }}" target="_blank">
                                                @csrf
                                                <input type="hidden" name="enrollment_id"
                                                    value="{{ $enrollment->enrollment_id }}">
                                                <input type="hidden" name="course_session_uuid"
                                                    value="{{ $enrollment->courseSession->uuid }}">

                                                <button aria-label="ประเมิน"
                                                    class="flex flex-col items-center text-gray-600 hover:text-gray-900">
                                                    <span
                                                        class="w-9 h-9 rounded-full bg-white hover:bg-gray-100 flex items-center justify-center shadow-sm">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5h6M4 7v12a2 2 0 002 2h12a2 2 0 002-2V7M7 7l10 0M9 11l6 0M9 15l6 0" />
                                                        </svg>
                                                    </span>
                                                    <span class="text-xs mt-1">ประเมิน</span>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- วุฒิบัตร / ดาวน์โหลด -->
                                        {{-- <button data-modal-target="certificate-dg" data-modal-toggle="certificate-dg" title="วุฒิบัตร" aria-label="วุฒิบัตร" class="flex flex-col items-center text-green-600 hover:text-green-800">
                                    <span class="w-9 h-9 rounded-full bg-white hover:bg-gray-100 flex items-center justify-center shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m0 0l3-3m-3 3l-3-3M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </span>
                                    <span class="text-xs mt-1">วุฒิบัตร</span>
                                </button> --}}
                                        @if ($enrollment->certificate_status == 1)
                                            {{-- 1. กรณีอนุมัติ (Status=1): ปุ่มสีเขียว ลิงก์ไป Download --}}
                                            <a href="{{ route('enrollment.certificate', $enrollment->enrollment_id) }}"
                                                target="_blank" title="ดาวน์โหลดวุฒิบัตร"
                                                class="flex flex-col items-center text-green-600 hover:text-green-800 cursor-pointer">
                                                <span
                                                    class="w-9 h-9 rounded-full bg-white hover:bg-gray-100 flex items-center justify-center shadow-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v8m0 0l3-3m-3 3l-3-3M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </span>
                                                <span class="text-xs mt-1">วุฒิบัตร</span>
                                            </a>
                                        @else
                                            {{-- 2. กรณีอื่นๆ (Status=0, Null): ปุ่มสีเทา กดไม่ได้ (แต่หน้าตาเหมือนเดิม) --}}
                                            <button type="button" disabled
                                                title="{{ $enrollment->certificate_status === 0 ? 'ไม่อนุมัติ' : 'รออนุมัติ' }}"
                                                class="flex flex-col items-center text-gray-400 cursor-not-allowed">
                                                <span
                                                    class="w-9 h-9 rounded-full bg-white flex items-center justify-center shadow-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v8m0 0l3-3m-3 3l-3-3M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </span>
                                                <span class="text-xs mt-1">วุฒิบัตร</span>
                                            </button>
                                        @endif

                                        <!-- ดูเพิ่มเติม -->
                                        <button
                                            onclick="
    document.getElementById('dg-title').innerText   = '{{ addslashes(optional($enrollment->courseSession?->course)->course_name_th ?? '-') }}';
    document.getElementById('dg-detail').innerText  = '{{ addslashes(optional($enrollment->courseSession?->course)->course_name_th ?? '-') }}';
    document.getElementById('dg-speaker').innerText = '{{ addslashes(optional($enrollment->courseSession?->course)->speaker ?? '-') }}';
    document.getElementById('dg-location').innerText= '{{ addslashes($locations ?: '-') }}';
    document.getElementById('dg-start').innerText   = '{{ addslashes($start_date . ' ' . $start_time . ' น.') }}';
    document.getElementById('dg-end').innerText     = '{{ addslashes($end_date . ' ' . $end_time . ' น.') }}';
    document.getElementById('dg-result').innerText  = '{{ $enrollment->completion_status == 1 ? 'ผ่าน' : 'ไม่ผ่าน' }}';
    document.getElementById('dg-eval').innerText    = '{{ $enrollment->evaluation_status == 1 ? 'ประเมินแล้ว' : 'ยังไม่ประเมิน' }}';
    document.getElementById('dg-cert').innerText    = '{{ $enrollment->certificate_status == 1 ? 'สามารถรับวุฒิบัตรได้' : 'ยังไม่สามารถรับวุฒิบัตรได้' }}';
    document.getElementById('dg-download').href     = '{{ $enrollment->certificate_status == 1 ? route('enrollment.certificate', $enrollment->enrollment_id) : '#' }}';
"
                                            data-modal-target="detailcourse-dg" data-modal-toggle="detailcourse-dg"
                                            class="flex flex-col items-center text-blue-600 hover:text-blue-800">


                                            <span
                                                class="w-9 h-9 rounded-full bg-white hover:bg-gray-100 flex items-center justify-center shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                </svg>
                                            </span>
                                            <span class="text-xs mt-1">ดูเพิ่มเติม</span>
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-4 text-center text-body">
                                    ไม่มีรอบการอบรมที่เคยเข้าร่วม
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
    </div>
    <script>
        const searchInput = document.getElementById('search');
        let timer = null;

        searchInput.addEventListener('keyup', function() {
            clearTimeout(timer);

            timer = setTimeout(() => {
                const search = this.value;

                fetch(`{{ route('historyenrollment') }}?search=${encodeURIComponent(search)}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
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
    <!-- 🔹 Dialog: ดูรายละเอียดการอบรม -->
    <div id="detailcourse-dg" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40">

        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl p-6 relative">

            <!-- ปุ่มปิด -->
            <button type="button" data-modal-hide="detailcourse-dg"
                class="absolute top-4 right-4 text-gray-400 hover:text-black text-xl">
                ✕
            </button>

            <!-- Title -->
            <h2 id="dg-title" class="text-xl font-semibold text-center mb-6">
                ชื่อหลักสูตร
            </h2>

            <div class="space-y-3 text-sm text-gray-800">

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">รายละเอียด :</span>
                    <span id="dg-detail">-</span>
                </div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">ชื่อผู้บรรยาย :</span>
                    <span id="dg-speaker">-</span>
                </div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">สถานที่ :</span>
                    <span id="dg-location">-</span>
                </div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">วันที่เริ่ม :</span>
                    <span id="dg-start">-</span>
                </div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">วันที่สิ้นสุด :</span>
                    <span id="dg-end">-</span>
                </div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">ผลการอบรม :</span>
                    <span id="dg-result" class="text-green-500 font-medium">-</span>
                </div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">สถานะการประเมิน :</span>
                    <span id="dg-eval" class="text-green-500 font-medium">-</span>
                </div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">การรับวุฒิบัตร :</span>
                    <span id="dg-cert" class="text-green-500 font-medium">-</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-10 mt-6 text-sm">
                <button class="flex items-center gap-1 text-gray-400 hover:text-black">
                    📝 ประเมิน
                </button>

                <a id="dg-download" href="#" class="flex items-center gap-1 text-green-500 hover:underline">
                    ⬇ วุฒิบัตร
                </a>
            </div>

        </div>
    </div>
@endsection
