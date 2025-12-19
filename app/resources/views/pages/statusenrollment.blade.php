@extends('layouts.main')
@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-white">สถานะการลงทะเบียน</span>
        </div>
    </div>

    <div class="p-4">
        <h2 class="text-gray-800 text-lg font-bold hidden md:block">ผลการลงทะเบียนเข้าร่วมอบรม</h2>
    </div>

    <div class="relative w-full md:w-64 ml-4">
        <input type="text"
            class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-4 p-2.5"
            placeholder="ค้นหาชื่อหลักสูตร">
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
                                จำนวนที่นั่ง/เหลือ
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
                                    $enrolledCount =
                                        $courseSession->enrollments_count ??
                                        ($courseSession->enrollments ? $courseSession->enrollments->count() : 0);
                                    $seatsTotal = $courseSession->seats_total ?? null;
                                    if (is_numeric($seatsTotal)) {
                                        $seatsLeft = max(0, (int) $seatsTotal - (int) $enrolledCount);
                                        $seatsDisplay = $seatsTotal . '/' . $seatsLeft;
                                    } else {
                                        $seatsDisplay = '-';
                                    }
                                @endphp
                                {{ $seatsDisplay }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $status = $enrollment->registration_status ?? '';
                                @endphp

                                @if ($status == 'สำเร็จ')
                                    <span
                                        class="bg-[#CFFFD6] text-[#00A84D] text-xs font-bold px-4 py-1.5 rounded-full min-w-[80px] inline-block">สำเร็จ</span>
                                @elseif ($status == 'รอยืนยัน')
                                    <span
                                        class="bg-[#FFEBD2] text-[#B35A00] text-xs font-bold px-4 py-1.5 rounded-full min-w-[80px] inline-block">รอยืนยัน</span>
                                @elseif ($status == 'ยกเลิก')
                                    <span
                                        class="bg-red-100 text-red-600 text-xs font-bold px-4 py-1.5 rounded-full min-w-[80px] inline-block">ยกเลิก</span>
                                @else
                                    <span
                                        class="bg-gray-100 text-gray-600 text-xs font-bold px-4 py-1.5 rounded-full min-w-[80px] inline-block">{{ $status ?: '-' }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-4">
                                    <button data-modal-target="cancelcourse-dg" data-modal-toggle="cancelcourse-dg"
                                        class="flex items-center text-red-500 hover:text-red-700 font-medium text-xs">
                                        <svg class="w-4 h-4 mr-1 border border-red-500 rounded-sm p-[1px]" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        ยกเลิก
                                    </button>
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
        </div>
    </div>

    {{-- ส่วนของ cancel-dg  --}}
    <div id="cancelcourse-dg" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white border border-gray-200 rounded-lg shadow-xl p-6">
                <div class="flex items-center justify-between pb-4">
                    <h3 class="text-lg font-normal text-gray-900"></h3>
                    <button type="button"
                        class="text-body bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-base text-sm w-9 h-9 inline-flex justify-center items-center"
                        data-modal-hide="cancelcourse-dg">
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18 17.94 6M18 18 6.06 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <div class="text-center">
                    <p class="mb-5 text-base text-gray-700">คุณแน่ใจหรือไม่ที่จะยกเลิกการลงทะเบียนอบรมนี้?</p>
                    <button data-modal-hide="cancelcourse-dg" type="button"
                        class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">
                        ตกลง
                    </button>
                    <button data-modal-hide="cancelcourse-dg" type="button"
                        class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10">
                        ยกเลิก
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
