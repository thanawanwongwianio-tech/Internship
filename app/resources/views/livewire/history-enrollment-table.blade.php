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
                        wire:click="sortBy('session_start_datetime')">
                        <div class="flex items-center justify-center">
                            {{ __('messages.DateStart') }}
                            @if ($sortColumn === 'session_start_datetime')
                                <span class="ms-1">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif

                        </div>
                    </th>
                    <th scope="col"
                        class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap cursor-pointer hover:bg-yellow-400"
                        wire:click="sortBy('session_end_datetime')">
                        <div class="flex items-center justify-center">
                            {{ __('messages.DateEnd') }}
                            @if ($sortColumn === 'session_end_datetime')
                                <span class="ms-1">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif

                        </div>
                    </th>
                    <th scope="col"
                        class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap cursor-pointer hover:bg-yellow-400"
                        wire:click="sortBy('completion_status')">
                        <div class="flex items-center justify-center">
                            {{ __('messages.Results_enrollment') }}
                            @if ($sortColumn === 'completion_status')
                                <span class="ms-1">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif

                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                        {{ __('messages.manage') }}
                    </th>
                </tr>
            </thead>
            {{-- ส่วนเนื้อหาตาราง --}}
            <tbody>
                @forelse ($enrollments as $enrollment)
                    @php
                        $start = \Carbon\Carbon::parse($enrollment->courseSession->session_start_datetime);
                        $end = \Carbon\Carbon::parse($enrollment->courseSession->session_end_datetime);

                        if (app()->getLocale() === 'th') {
                            $start->locale('th')->addYears(543);
                            $end->locale('th')->addYears(543);
                        } else {
                            $start->locale('en');
                            $end->locale('en');
                        }

                        $start_date = $start->translatedFormat('j F Y');
                        $start_time = $start->translatedFormat('H:i');

                        $end_date = $end->translatedFormat('j F Y');
                        $end_time = $end->translatedFormat('H:i');

                        $locations = $enrollment->courseSession->locations->pluck('room_name')->join(', ');
                    @endphp
                    <tr class="bg-white hover:bg-gray-50">
                        <td class="px-6 py-4 text-center font-medium">
                            {{ $enrollments->firstItem() + $loop->index }}
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $course = optional($enrollment->courseSession?->course);
                                $locale = app()->getLocale();

                                if ($locale === 'th') {
                                    $courseName = $course->course_name_th ?: $course->course_name_en ?? '-';
                                } else {
                                    $courseName = $course->course_name_en ?: $course->course_name_th ?? '-';
                                }
                            @endphp

                            {{ $courseName }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $locations ?: '-' }}
                        </td>
                        <td class="px-6 py-4 text-center">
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
                            <span
                                class="px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $enrollment->completion_status == 1 ? 'bg-green-100 text-green-700' : ($enrollment->completion_status == 2 ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500') }}">
                                {{ $enrollment->completion_status == 0 ? __('messages.no_status') : ($enrollment->completion_status == 1 ? __('messages.pass') : __('messages.not_pass')) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            @if ($enrollment->courseSession->uuid !== null)
                                <div class="flex items-center justify-center gap-6">
                                    <!-- ประเมิน -->
                                    @if ($enrollment->evaluation_status == 1)
                                        <button disabled class="flex flex-col items-center text-gray-600  cursor-not-allowed">
                                            <span class="w-9 h-9 rounded-full  flex items-center justify-center shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5h6M4 7v12a2 2 0 002 2h12a2 2 0 002-2V7M7 7l10 0M9 11l6 0M9 15l6 0" />
                                                </svg>
                                            </span>
                                            <span class="text-xs mt-1">{{ __('messages.assessed') }}</span>
                                        </button>
                                    @elseif($enrollment->completion_status != 1)
                                        <button disabled class="flex flex-col items-center text-gray-400  cursor-not-allowed">
                                            <span class="w-9 h-9 rounded-full  flex items-center justify-center shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5h6M4 7v12a2 2 0 002 2h12a2 2 0 002-2V7M7 7l10 0M9 11l6 0M9 15l6 0" />
                                                </svg>
                                            </span>
                                            <span class="text-xs mt-1">{{ __('messages.not_pass') }}</span>
                                        </button>
                                    @else
                                        <form method="POST" action="{{ route('sendtoassess') }}" target="_blank">
                                            @csrf
                                            <input type="hidden" name="enrollment_id" value="{{ $enrollment->enrollment_id }}">
                                            <input type="hidden" name="course_session_uuid"
                                                value="{{ $enrollment->courseSession->uuid }}">

                                            <button aria-label="ประเมิน"
                                                class="flex flex-col items-center text-gray-600 hover:text-gray-900">
                                                <span
                                                    class="w-9 h-9 rounded-full bg-white hover:bg-gray-100 flex items-center justify-center shadow-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M11 5h6M4 7v12a2 2 0 002 2h12a2 2 0 002-2V7M7 7l10 0M9 11l6 0M9 15l6 0" />
                                                    </svg>
                                                </span>
                                                <span class="text-xs mt-1">{{ __('messages.assess') }}</span>
                                            </button>
                                        </form>
                                    @endif
                            @endif

                                <!-- วุฒิบัตร / ดาวน์โหลด -->
                            @if (isset($enrollment->certificate->cert_number))
                                @if ($enrollment->certificate_status == 1)
                                    {{-- ตรวจสอบว่ามีข้อมูล Cert และ ยืนยันชื่อไปแล้วหรือยัง --}}
                                    @if($enrollment->certificate && $enrollment->certificate->is_change_name == 1)

                                        {{-- ยืนยันแล้ว -> เป็น Link เปิด PDF ทันที (ส่ง cert_number) --}}
                                        <a href="{{ route('enrollment.certificate', $enrollment->certificate->cert_number) }}"
                                            target="_blank" title="ดาวน์โหลดวุฒิบัตร"
                                            class="flex flex-col items-center text-green-600 hover:text-green-800 cursor-pointer">
                                            <span
                                                class="w-9 h-9 rounded-full bg-white hover:bg-gray-100 flex items-center justify-center shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8v8m0 0l3-3m-3 3l-3-3M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </span>
                                            <span class="text-xs mt-1">{{ __('messages.certificate') }}</span>
                                        </a>

                                    @else

                                        {{-- CASE 2: ยังไม่ยืนยัน -> เป็นปุ่มเปิด Modal (ส่ง cert_number ไปที่ Modal Action) --}}
                                        <button type="button" data-modal-target="confirmName" data-modal-toggle="confirmName"
                                            title="ตรวจสอบข้อมูลและดาวน์โหลด"
                                            onclick="openCertificateModal('{{ route('enrollment.certificate', $enrollment->certificate->cert_number) }}',
                                                '{{ $enrollment->userInformation->firstname ?? '' }}',
                                                '{{ $enrollment->userInformation->lastname ?? '' }}',
                                                '{{ $enrollment->userInformation->firstname_en ?? '' }}',
                                                '{{ $enrollment->userInformation->lastname_en ?? '' }}'
                                                )"
                                            class="flex flex-col items-center text-green-600 hover:text-green-800 cursor-pointer">

                                            <span
                                                class="w-9 h-9 rounded-full bg-white hover:bg-gray-100 flex items-center justify-center shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8v8m0 0l3-3m-3 3l-3-3M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </span>
                                            <span class="text-xs mt-1">{{ __('messages.certificate') }}</span>
                                        </button>

                                    @endif

                                @else
                                    {{-- ปุ่ม Disabled (รออนุมัติ / ไม่อนุมัติ) --}}
                                    <button type="button" disabled
                                        title="{{ $enrollment->certificate_status === 0 ? 'ไม่อนุมัติ' : 'รออนุมัติ' }}"
                                        class="flex flex-col items-center text-gray-400 cursor-not-allowed">
                                        <span class="w-9 h-9 rounded-full bg-white flex items-center justify-center shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v8m0 0l3-3m-3 3l-3-3M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </span>
                                        <span class="text-xs mt-1">{{ __('messages.certificate') }}</span>
                                    </button>
                                @endif
                            @endif
                                <!-- ดูเพิ่มเติม -->
                                <button
                                    onclick="
                                                                                                                            @php
                                                                                                                                $course = optional($enrollment->courseSession?->course);
                                                                                                                                $locale = app()->getLocale();

                                                                                                                                if ($locale === 'en') {
                                                                                                                                    $courseTitle = $course->course_name_en ?: ($course->course_name_th ?? '-');
                                                                                                                                } else {
                                                                                                                                    $courseTitle = $course->course_name_th ?: ($course->course_name_en ?? '-');
                                                                                                                            } @endphp
                                                                                        document.getElementById('dg-title').innerText = '{{ addslashes($courseTitle) }}';
                                                                                                                                document.getElementById('dg-detail').innerText  = '{{ addslashes(optional($enrollment->courseSession?->course)->description ?? '-') }}';
                                                                                                                                document.getElementById('dg-speaker').innerText = '{{ addslashes(optional($enrollment->courseSession?->course)->speaker ?? '-') }}';
                                                                                                                                document.getElementById('dg-location').innerText= '{{ addslashes($locations ?: '-') }}';
                                                                                                                                document.getElementById('dg-start').innerText   = '{{ addslashes($start_date . ' ' . $start_time . ' น.') }}';
                                                                                                                                document.getElementById('dg-end').innerText     = '{{ addslashes($end_date . ' ' . $end_time . ' น.') }}';
                                                                                                                                document.getElementById('dg-result').innerText  = '{{ $enrollment->completion_status == 1 ? __('messages.pass') : __('messages.not_pass') }}';
                                                                                                                                document.getElementById('dg-eval').innerText    = '{{ $enrollment->evaluation_status == 1 ? __('messages.assessed') : __('messages.not_assessed') }}';
                                                                                                                                document.getElementById('dg-cert').innerText    = '{{ $enrollment->certificate_status == 1 ? __('messages.can_receive') : __('messages.cannot_receive') }}';
                                                                                                                                document.getElementById('dg-download').href     = '{{ $enrollment->certificate_status == 1 ? route('enrollment.certificate', $enrollment->enrollment_id) : '#' }}';
                                                                                                                            "
                                    data-modal-target="detailcourse-dg" data-modal-toggle="detailcourse-dg"
                                    class="flex flex-col items-center text-blue-600 hover:text-blue-800">

                                    <span
                                        class="w-9 h-9 rounded-full bg-white hover:bg-gray-100 flex items-center justify-center shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </span>
                                    <span class="text-xs mt-1">{{ __('messages.details') }}</span>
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
                {{ __('messages.display') }}
                <span class="font-semibold text-heading">{{ $enrollments->firstItem() ?? 0 }}</span>
                -
                <span class="font-semibold text-heading">{{ $enrollments->lastItem() ?? 0 }}</span>
                {{ __('messages.jak') }}
                <span class="font-semibold text-heading">{{ $enrollments->total() }}</span>
            </span>
            {{ $enrollments->links() }}
        </nav>
    </div>
</div>