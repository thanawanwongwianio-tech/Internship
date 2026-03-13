<div>
    <div class="relative w-full md:w-64 mb-4 -mt-4">
        <input type="text" wire:model.live.debounce.300ms="search"
            class="bg-white border border-gray-400 text-sm rounded-lg block w-full pl-4 p-2.5"
            placeholder="{{ __('messages.search_training') }}" />
        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
    </div>

    <div class="relative overflow-x-auto shadow-sm rounded-lg border border-gray-200">
        <table class="w-full text-sm text-left text-gray-800">
            {{-- ส่วนหัวตาราง --}}
            <thead class="text-sm text-body bg-yellow-300 border-b border-default-medium">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center w-12">
                        <div class="flex items-center justify-center">
                            {{ __('messages.No.') }}
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center min-w-[200px]">
                        <div class="flex items-center justify-center">
                            {{ __('messages.Course Title') }}
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center min-w-[200px]">
                        <div class="flex items-center justify-center">
                            {{ __('messages.Location') }}
                        </div>
                    </th>
                    <th scope="col"
                        class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap cursor-pointer hover:bg-yellow-400"
                        wire:click="sortBy('registration_date')">
                        <div class="flex items-center justify-center">
                            {{ __('messages.Enrollment Date') }}
                            @if ($sortColumn === 'registration_date')
                                <div class="text-lg ml-1">
                                    {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                                </div>
                            @endif
                        </div>
                    </th>
                    <th scope="col"
                        class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap cursor-pointer hover:bg-yellow-400"
                        wire:click="sortBy('seats_total')">
                        <div class="flex items-center justify-center">
                            {{ __('messages.MaxEnroll') }}
                            @if ($sortColumn === 'seats_total')
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            @endif
                        </div>
                    </th>
                    <th scope="col"
                        class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap cursor-pointer hover:bg-yellow-400"
                        wire:click="sortBy('registration_status')">
                        <div class="flex items-center justify-center">
                            {{ __('messages.Status') }}
                            @if ($sortColumn === 'registration_status')
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            @endif
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                        {{ __('messages.manage') }}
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
                            @php
                                $locale = app()->getLocale();

                                $course = optional($enrollment->courseSession?->course);

                                if ($locale === 'th') {
                                    $courseTitle = $course->course_name_th ?: $course->course_name_en ?? '-';
                                } else {
                                    $courseTitle = $course->course_name_en ?: $course->course_name_th ?? '-';
                                }
                            @endphp
                            {{ $courseTitle }}
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $locations = $enrollment->courseSession->locations->pluck('room_name')->join(', ');
                            @endphp
                            {{ $locations ?: '-' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            {{-- registration_date: format with Carbon
                            {{ \Carbon\Carbon::parse($enrollment->registration_date)->locale('th')->addYears(543)->translatedFormat('j F Y') }}
                            <br>
                            <span
                                class="text-gray-500">{{ $enrollment->registration_date ? \Carbon\Carbon::parse($enrollment->registration_date)->translatedFormat('H:i') : '-' }}
                                น.</span> --}}
                            @php
                                $date = $enrollment->registration_date
                                    ? \Carbon\Carbon::parse($enrollment->registration_date)
                                    : null;

                                if ($date) {
                                    if (app()->getLocale() === 'th') {
                                        $date->locale('th')->addYears(543);
                                    } else {
                                        $date->locale('en'); // ค.ศ. ปกติ
                                    }
                                }
                            @endphp

                            @if ($date)
                                {{ $date->translatedFormat('j F Y') }}
                                <br>
                                <span class="text-gray-500">
                                    {{ $date->translatedFormat('H:i') }} น.
                                </span>
                            @else
                                -
                            @endif

                        </td>
                        <td class="px-6 py-4 text-center">
                            {{-- seats_total / booked should come from related session/course, placeholder if missing --}}
                            @php
                                $courseSession = $enrollment->courseSession;
                                // prefer enrollments_count when available (use withCount in controller for efficiency)
                                $enrolledCount = $courseSession->enrollments->where('registration_status', 1)->count();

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
                                    class="bg-[#CFFFD6] text-[#00A84D] text-xs font-bold px-4 py-1.5 rounded-full min-w-[80px] inline-block">{{ __('messages.success') }}</span>
                            @elseif ($status == 2)
                                <span
                                    class="bg-[#FFEBD2] text-[#B35A00] text-xs font-bold px-4 py-1.5 rounded-full min-w-[80px] inline-block">{{ __('messages.pending') }}</span>
                            @elseif ($status == 3)
                                <span
                                    class="bg-red-100 text-red-600 text-xs font-bold px-4 py-1.5 rounded-full min-w-[80px] inline-block">{{ __('messages.rejected') }}</span>
                            @else
                                <span
                                    class="bg-gray-100 text-gray-600 text-xs font-bold px-4 py-1.5 rounded-full min-w-[80px] inline-block">{{ $status ?: '-' }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-4">
                                {{-- ปุ่มดูรายละเอียด --}}
                                @php
                                    $course = $courseSession->course;

                                    $start = \Carbon\Carbon::parse($courseSession->session_start_datetime);
                                    $end = \Carbon\Carbon::parse($courseSession->session_end_datetime);

                                    if (app()->getLocale() === 'th') {
                                        $start->locale('th')->addYears(543);
                                        $end->locale('th')->addYears(543);
                                    } else {
                                        $start->locale('en');
                                        $end->locale('en');
                                    }

                                    // --- 🟢 เพิ่ม Logic ตรวจสอบสิทธิ์การยกเลิก ---
                                    $deadlineDays = $courseSession->cancellation_deadline_days ?? 0;
                                    $sessionStartReal = \Carbon\Carbon::parse($courseSession->session_start_datetime);

                                    // สามารถยกเลิกได้เมื่อ:
                                    // 1. สถานะยังไม่ใช่ "ยกเลิกแล้ว" (3)
                                    // 2. เวลาปัจจุบัน + จำนวนวัน deadline ต้องน้อยกว่าหรือเท่ากับ เวลาที่เริ่มอบรม
                                    $canCancel =
                                        $enrollment->registration_status != 3 &&
                                        now()->addDays($deadlineDays)->lte($sessionStartReal);
                                @endphp

                                <button data-modal-target="detailcourse-dg" data-modal-toggle="detailcourse-dg"
                                    @php
$course = optional($enrollment->courseSession?->course);
                                            $locale = app()->getLocale();

                                            if ($locale === 'en') {
                                                $courseName = $course->course_name_en ?: ($course->course_name_th ?? '-');
                                            } else {
                                                $courseName = $course->course_name_th ?: ($course->course_name_en ?? '-');
                                            } @endphp
                                    data-course-name="{{ $courseName }}"
                                    data-course-desc="{{ $course->description ?? '-' }}"
                                    data-course-instructor="{{ $courseSession->lecturer_name ?? '-' }}"
                                    data-location=" @php
$locations = $enrollment->courseSession->locations
                                                    ->pluck('room_name')
                                                    ->join(', '); @endphp
                                                {{ $locations ?: '-' }}"
                                    data-link="{{ $courseSession->online_link }}"
                                    data-start="{{ $start->translatedFormat('j F Y H:i') }} {{ app()->getLocale() === 'th' ? 'น.' : '' }}"
                                    data-end="{{ $end->translatedFormat('j F Y H:i') }} {{ app()->getLocale() === 'th' ? 'น.' : '' }}"
                                    data-status="{{ $enrollment->registration_status }}"
                                    data-note="{{ $enrollment->note ?? '' }}"
                                    data-cancel-by="{{ $enrollment->cancel_by_text }}"
                                    class="open-detail-modal flex flex-col items-center text-blue-600 hover:text-blue-800 font-medium text-xs whitespace-nowrap">
                                    <span
                                        class="w-9 h-9 rounded-full bg-white hover:bg-gray-100 flex items-center justify-center shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </span>
                                    <span class="text-xs mt-1">{{ __('messages.details') }}</span>
                                </button>

                                {{-- 🟢 เปลี่ยนจากเช็คแค่ status มาใช้ตัวแปร $canCancel ที่เราตั้งไว้แทน --}}
                                @if ($canCancel)
                                    <button data-modal-target="cancelcourse-dg" data-modal-toggle="cancelcourse-dg"
                                        data-enrollment-id="{{ $enrollment->enrollment_id }}"
                                        class="open-cancel-modal flex items-center text-red-500 hover:text-red-700 font-medium text-xs">
                                        <svg class="w-4 h-4 mr-1 border border-red-500 rounded-sm p-[1px]"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        {{ __('messages.cancel') }}
                                    </button>
                                @else
                                    <div class="flex items-center text-gray-400 font-medium text-xs cursor-not-allowed">
                                        <svg class="w-4 h-4 mr-1 border border-gray-400 rounded-sm p-[1px]"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        {{ __('messages.cancel') }}
                                    </div>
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

        <!-- Pagination -->
        <nav class="flex items-center flex-wrap justify-between p-4 bg-white border-t border-gray-200">
            <span class="text-sm font-normal text-body mb-4 md:mb-0 block w-full md:inline md:w-auto">
                {{ __('messages.display') }}
                <span class="font-semibold text-heading">{{ $enrollments->firstItem() }}</span>
                -
                <span class="font-semibold text-heading">{{ $enrollments->lastItem() }}</span>
                {{ __('messages.jak') }}
                <span class="font-semibold text-heading">{{ $enrollments->total() }}</span>
            </span>
            {{ $enrollments->links() }}
        </nav>
    </div>
</div>
