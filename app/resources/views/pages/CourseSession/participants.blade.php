@extends('layouts.main')

@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-gray-400">การจัดการ /</span>
            <a href="{{ route('course-session.index') }}" class="text-gray-400 hover:text-white transition"> การอบรม / </a>
            <a href="{{ route('course-session.show', $courseSession->course_session_id) }}"
                class="text-gray-400 hover:text-white transition">รายละเอียดการอบรม / </a>
            <a href="{{ route('course-session.participants', $courseSession->course_session_id) }}"
                class="text-white"> รายชื่อผู้เข้าอบรม</a>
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
            <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">จัดการรายชื่อผู้เข้าอบรม หลักสูตร
                {{ $courseSession->course->course_name_th }}</h2>
        </div>
    </div>

    <div class="px-4 mb-4 bg-gray-100 rounded-lg">
        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">

            {{-- ช่องค้นหา --}}
            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto">
                <form action="{{ route('course-session.participants', $courseSession->course_session_id) }}" method="GET"
                    class="w-full md:w-96">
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
                {{-- ปุ่มยืนยันทั้งหมด (แก้ onsubmit message ให้สอดคล้องกับ Logic ใหม่) --}}
                <form action="{{ route('course-session.participants.confirm-all', $courseSession->course_session_id) }}"
                    method="POST" onsubmit="return confirm('ยืนยันผู้เข้าร่วมที่มีสถานะ \'รอยืนยัน\' ทั้งหมดหรือไม่?');">
                    @csrf
                    <button type="submit"
                        class="text-green-600 bg-white border border-green-600 hover:bg-green-400 hover:text-white font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        ยืนยันทั้งหมด
                    </button>
                </form>

                {{-- ปุ่มเพิ่มผู้เข้าอบรม --}}
                <button type="button" data-modal-target="add-participant-modal" data-modal-toggle="add-participant-modal"
                    class="text-blue-600 bg-white border border-blue-600 hover:bg-blue-400 hover:text-white font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    เพิ่มผู้เข้าอบรม
                </button>
            </div>
        </div>
    </div>

    <div class="px-4 mb-6">
        <div class="relative overflow-x-auto bg-white shadow-sm rounded-lg border border-gray-200">
            <table class="w-full text-sm text-left text-gray-700">
                <thead class="text-sm text-gray-700 bg-yellow-300 border-b border-gray-200 uppercase">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-bold text-center">ลำดับที่</th>
                        <th scope="col" class="px-6 py-3 font-bold">ชื่อ-นามสกุล</th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">สถานะผู้เข้าร่วม</th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">คณะ/หน่วยงาน</th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">วันที่ลงทะเบียน</th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">สถานะการลงทะเบียน</th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $index => $enrollment)
                        <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-center font-medium">
                                {{ $enrollments->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                @php
                                    $userInfo = $enrollment->user->information;
                                    
                                    if ($userInfo->firstname || $userInfo->lastname) {
                                        $fullName = trim($userInfo->firstname . ' ' . $userInfo->lastname);
                                    } elseif ($userInfo->firstname_en || $userInfo->lastname_en) {
                                        $fullName = trim($userInfo->firstname_en . ' ' . $userInfo->lastname_en);
                                    } else {
                                        $fullName = $enrollment->username; // fallback เป็น username ถ้าไม่มีชื่อจริง
                                    }
                                @endphp
                                <div class="font-bold text-gray-900">{{ $fullName }}</div>
                                <div class="text-xs text-gray-500">{{ $enrollment->username }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $userStatus = $enrollment->user->status ?? '-';
                                    $statusLabel = '';

                                    if (in_array($userStatus, ['student', 'internal', 'นิสิต', 'บุคคลภายใน'])) {
                                        $statusLabel = 'ภายใน';
                                    } else {
                                        $statusLabel = 'ภายนอก';
                                    }
                                @endphp
                                <span class="text-gray-900 font-medium">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($enrollment->user && $enrollment->user->information)
                                    @if(in_array($userStatus, ['student', 'internal', 'นิสิต', 'บุคคลภายใน']))
                                        {{-- ภายใน: แสดงคณะ หรือ แผนก --}}
                                        {{ $enrollment->user->information->faculty->faculty_name ?? ($enrollment->user->information->department->department_name ?? '-') }}
                                    @else
                                        {{-- ภายนอก: แสดงสถาบัน หรือ - --}}
                                        {{ $enrollment->user->information->institute ?? '-' }}
                                    @endif
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if($enrollment->registration_date)
                                    {{ \Carbon\Carbon::parse($enrollment->registration_date)->locale('th')->addYears(543)->translatedFormat('d F Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if ($enrollment->registration_status == 1)
                                    <span class="text-green-600 font-bold flex items-center justify-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        ยืนยันแล้ว
                                    </span>
                                @elseif ($enrollment->registration_status == 2)
                                    <span class="text-yellow-600 font-bold flex items-center justify-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        รอยืนยัน
                                    </span>
                                @elseif ($enrollment->registration_status == 3)
                                    <span class="text-red-600 font-bold">ยกเลิก</span>
                                @else
                                    {{ $enrollment->registration_status }}
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">

                                    @if ($enrollment->registration_status != 3)
                                        {{-- ถ้าสถานะไม่ใช่ 'ยกเลิก' ถึงจะแสดงปุ่มนี้ --}}

                                        @if ($enrollment->registration_status == 1)
                                            {{-- ถ้าสำเร็จแล้ว ให้เป็นปุ่มสีเทา (Disabled) --}}
                                            <button type="button"
                                                class="text-white bg-gray-400 cursor-not-allowed font-medium rounded-lg text-xs px-3 py-1.5 text-center"
                                                disabled>
                                                ยืนยัน
                                            </button>
                                        @else
                                            {{-- ถ้ายังไม่สำเร็จ (เช่น รอยืนยัน) ให้เป็นปุ่มสีเขียว กดได้ --}}
                                            <form action="{{ route('enrollment.update-status', $enrollment->enrollment_id) }}"
                                                method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="1">
                                                <button type="submit"
                                                    class="text-white bg-green-500 hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-xs px-3 py-1.5 text-center transition-colors">
                                                    ยืนยัน
                                                </button>
                                            </form>
                                        @endif

                                    @else
                                        {{-- ถ้าสถานะเป็น 'ยกเลิก' ปุ่มยืนยันจะหายไปเลย (ว่างเปล่า) ตามที่คุณต้องการ --}}
                                    @endif


                                    @if ($enrollment->registration_status == 3)
                                        {{-- ถ้ายกเลิกแล้ว ให้เป็นปุ่มสีเทา (Disabled) --}}
                                        <button type="button"
                                            class="text-white bg-gray-400 cursor-not-allowed font-medium rounded-lg text-xs px-3 py-1.5 text-center"
                                            disabled>
                                            ยกเลิก
                                        </button>
                                    @else
                                        {{-- ถ้ายังไม่ยกเลิก ให้เป็นปุ่มสีแดง กดแล้ว Pop-up Modal --}}
                                        <form id="cancel-form-{{ $enrollment->enrollment_id }}"
                                            action="{{ route('enrollment.update-status', $enrollment->enrollment_id) }}"
                                            method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="3">
                                            <button type="button" 
                                                onclick="openCancelModal('{{ route('enrollment.update-status', $enrollment->enrollment_id) }}')"
                                                class="text-white bg-red-500 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-xs px-3 py-1.5 text-center transition-colors">
                                                ยกเลิก
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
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

    @include('components.CourseSession.add_participants_modal')

    @include('components.CourseSession.cancel_enrollment_modal')

    <script>
        function openCancelModal(actionUrl) {
            // 1. หา Modal Element
            const modalElement = document.getElementById('cancelEnrollmentModal');
            // 2. ใช้ Flowbite Modal Instance (ถ้ามี) หรือ Toggle class manual
            // แต่เพื่อให้ง่ายที่สุดกับ Flowbite ที่ import มาแล้ว:
            const modal = new Modal(modalElement);
            modal.show();

            // 3. ตั้งค่า Form Action
            const form = document.getElementById('cancelEnrollmentForm');
            form.action = actionUrl;
            
            // 4. Admin ใช้ POST ตาม Route เดิม
            document.getElementById('formMethod').value = 'POST'; 

            // 5. จัดการปุ่มปิด Modal (Optional ถ้าปุ่มกากบาทไม่ทำงาน)
            const closeBtns = modalElement.querySelectorAll('[data-modal-toggle="cancelEnrollmentModal"]');
            closeBtns.forEach(btn => {
                btn.onclick = () => modal.hide();
            });
        }
    </script>

@endsection