@extends('layouts.main')

@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-gray-400">การจัดการ /</span>
            <a href="{{ route('course-session.index') }}" class="text-gray-400 hover:text-white transition"> การอบรม / </a>
            <a href="{{ route('course-session.show', $courseSession->course_session_id) }}"
                class="text-gray-400 hover:text-white transition">รายละเอียดการอบรม / </a>
            <a href="{{ route('course-session.certificate-approval', $courseSession->course_session_id) }}"
                class="text-white">อนุมัติรายชื่อผู้ได้รับวุฒิบัตร</a>
        </div>
    </div>

    <div class="p-4">
        <div class="mb-4 flex flex-col items-start gap-4">
            <a href="{{ route('course-session.show', $courseSession->course_session_id) }}"
                class="flex items-center gap-2 bg-white border border-red-500 text-red-500 hover:bg-red-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                ย้อนกลับ
            </a>
        </div>
        <div class="px-4 py-3 bg-white rounded-lg shadow-md flex items-center justify-between">
            <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">อนุมัติรายชื่อผู้ได้รับวุฒิบัตร หลักสูตร
                {{ $courseSession->course->course_name_th }}
            </h2>
        </div>
    </div>

    <div class="px-4 mb-4 bg-gray-100 rounded-lg">
        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">

            {{-- ช่องค้นหา --}}
            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto">
                <form action="{{ route('course-session.certificate-approval', $courseSession->course_session_id) }}"
                    method="GET" class="w-full md:w-96">
                    <div class="relative w-full">
                        <input type="text" name="search" value="{{ $search }}"
                            class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5"
                            placeholder="ค้นหาผู้เข้าอบรม (ชื่อ, นามสกุล)">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                </form>
            </div>

            <div class="flex flex-col md:flex-row gap-2 w-full md:w-auto justify-end">


                {{-- ปุ่มอนุมัติทั้งหมด --}}
                <form action="{{ route('course-session.approve-all-certificates', $courseSession->course_session_id) }}"
                    method="POST" onsubmit="return confirm('ยืนยันที่จะอนุมัติวุฒิบัตรให้กับทุกคนในรายการนี้ใช่หรือไม่?');">
                    @csrf
                    <button type="submit"
                        class="text-green-600 bg-white border border-green-600 hover:bg-green-500 hover:text-white font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center transition-colors shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        อนุมัติทั้งหมด
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="px-4 mb-6">
        <div class="relative overflow-x-auto bg-white shadow-sm rounded-lg border border-gray-200">
            <table class="w-full text-sm text-left text-gray-700">
                <thead class="text-sm text-gray-700 bg-yellow-300 border-b border-gray-200 uppercase">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-bold text-center w-16">ลำดับ</th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">ชื่อ-นามสกุล</th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">สถานะการอบรม</th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">สถานะการประเมิน</th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">คะแนน</th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">สถานะการอนุมัติ</th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">วันที่อนุมัติ</th>
                        <th scope="col" class="px-6 py-3 font-bold text-center min-w-[140px]">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $index => $enrollment)
                        <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                            {{-- ลำดับ --}}
                            <td class="px-6 py-4 text-center font-medium">
                                {{ $enrollments->firstItem() + $index }}
                            </td>

                            {{-- ชื่อ --}}
                            <td class="px-6 py-4 text-center font-bold text-gray-900">
                                @if ($enrollment->user->information->firstname || $enrollment->user->information->lastname)
                                    {{ $enrollment->user->information->title->title_name ?? '' }}
                                    {{ $enrollment->user->information->firstname }} {{ $enrollment->user->information->lastname }}
                                @else
                                    {{ $enrollment->user->information->title->title_en ?? '' }}
                                    {{ $enrollment->user->information->firstname_en }}
                                    {{ $enrollment->user->information->lastname_en }}
                                @endif
                            </td>

                            {{-- สถานะการอบรม (completion_status) --}}
                            <td class="px-6 py-4 text-center">
                                @if($enrollment->completion_status == '1')
                                    <span class="text-green-600 font-bold">ผ่านการอบรม</span>
                                @elseif($enrollment->completion_status == '0')
                                    <span class="text-red-500">ยังไม่ผ่าน</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            {{--สถานะการประเมิน (evaluation_status) --}}
                            <td class="px-6 py-4 text-center">
                                @if($enrollment->evaluation_status == '1')
                                    <span class="text-green-600 font-bold">ประเมินแล้ว</span>
                                @elseif($enrollment->evaluation_status == '0')
                                    <span class="text-red-500">ยังไม่ประเมิน</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            {{-- คะแนน --}}
                            <td class="px-6 py-4 text-center font-bold">
                                {{ $enrollment->final_score ?? '-' }}
                            </td>

                            {{-- สถานะการอนุมัติ (certificate_status) --}}
                            <td class="px-6 py-4 text-center">
                                @if ($enrollment->certificate_status == '1')
                                    <span
                                        class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-0.5 rounded border border-green-400">
                                        อนุมัติ
                                    </span>
                                @elseif ($enrollment->certificate_status == '0')
                                    <span
                                        class="bg-red-100 text-red-800 text-xs font-bold px-2.5 py-0.5 rounded border border-red-400">
                                        ไม่อนุมัติ
                                    </span>
                                @else
                                    <span class="text-gray-400 font-light">-</span>
                                @endif
                            </td>

                            {{-- วันที่อนุมัติ --}}
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                @if($enrollment->certificate_date)
                                    @php
                                        $cer_datetime = \Carbon\Carbon::parse($enrollment->certificate_date)->locale('th');
                                        $cer_date = $cer_datetime->translatedFormat('d F Y');
                                    @endphp

                                    {{ $cer_date }}
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            {{-- จุดที่แก้ไข: จัดกลุ่มปุ่มแก้ไขชื่อ และปุ่มสถานะ --}}
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-3">

                                    <button type="button" onclick="openChangeNameModal(
                                                                            '{{ $enrollment->username }}',
                                                                            '{{ $enrollment->enrollment_id }}',
                                                                            '{{ addslashes($enrollment->user->information->firstname ?? '') }}',
                                                                            '{{ addslashes($enrollment->user->information->lastname ?? '') }}',
                                                                            '{{ addslashes($enrollment->user->information->firstname_en ?? '') }}',
                                                                            '{{ addslashes($enrollment->user->information->lastname_en ?? '') }}'
                                                                        )"
                                        class="w-full text-white bg-orange-500 hover:bg-orange-600 font-medium rounded-lg text-xs px-3 py-1.5 text-center shadow-sm transition-colors"
                                        title="แก้ไขชื่อ-นามสกุล">
                                        แก้ไขชื่อ
                                    </button>

                                    <div class="flex flex-col gap-2 items-center w-full max-w-[80px]">
                                        {{-- ปุ่มอนุมัติ (ซ่อนถ้าอนุมัติแล้ว) --}}
                                        @if ($enrollment->certificate_status != '1')
                                            <form action="{{ route('enrollment.update-certificate', $enrollment->enrollment_id) }}"
                                                method="POST" class="w-full m-0">
                                                @csrf
                                                <input type="hidden" name="certificate_status" value="1">
                                                <button type="submit"
                                                    class="w-full text-white bg-green-500 hover:bg-green-600 font-medium rounded-lg text-xs px-3 py-1.5 text-center shadow-sm transition-colors">
                                                    อนุมัติ
                                                </button>
                                            </form>
                                        @endif

                                        {{-- ปุ่มยกเลิก/ไม่อนุมัติ (ซ่อนถ้าไม่อนุมัติแล้ว) --}}
                                        @if ($enrollment->certificate_status != '0')
                                            <form action="{{ route('enrollment.update-certificate', $enrollment->enrollment_id) }}"
                                                method="POST" class="w-full m-0">
                                                @csrf
                                                <input type="hidden" name="certificate_status" value="0">
                                                <button type="submit"
                                                    class="w-full text-white bg-red-500 hover:bg-red-600 font-medium rounded-lg text-xs px-3 py-1.5 text-center shadow-sm transition-colors">
                                                    {{ $enrollment->certificate_status == '1' ? 'ยกเลิก' : 'ไม่อนุมัติ' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                ไม่พบข้อมูลผู้เข้าอบรม
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $enrollments->links('pagination::tailwind') }}
        </div>
    </div>

    {{-- จุดที่แก้ไข: Include Modal และเพิ่ม Script เรียกใช้งาน --}}
    @include('components.CourseSession.change_name_modal')

    <script>
        function openChangeNameModal(username, enrollment_id, fname, lname, fname_en, lname_en) {
            // เซ็ตค่าลงในฟอร์ม
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_enrollment_id').value = enrollment_id;
            document.getElementById('edit_firstname').value = fname;
            document.getElementById('edit_lastname').value = lname;
            document.getElementById('edit_firstname_en').value = fname_en;
            document.getElementById('edit_lastname_en').value = lname_en;

            // เปิด Modal ของ Flowbite
            const modalElement = document.getElementById('changeNameModal');
            const modal = new Modal(modalElement);
            modal.show();

            // จัดการปุ่มปิด Modal
            const closeButtons = modalElement.querySelectorAll('[data-modal-hide="changeNameModal"]');
            closeButtons.forEach(button => {
                button.addEventListener('click', () => {
                    modal.hide();
                });
            });
        }
    </script>
@endsection