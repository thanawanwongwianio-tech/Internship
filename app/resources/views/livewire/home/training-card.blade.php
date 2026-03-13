<div>
    {{-- โหลด Assets สำหรับ Flatpickr เฉพาะที่ต้องใช้ --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script>

    <div class="p-4 mb-6 bg-gray-100 rounded-lg">
        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto flex-1">
                {{-- Search --}}
                <div class="relative w-full md:w-64">
                    <input type="text" wire:model.live.debounce.300ms="search"
                        class="bg-white border border-gray-400 text-sm rounded-lg block w-full pl-4 p-2.5"
                        placeholder="{{ __('messages.search_courses') }}">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                {{-- Date Start --}}
                <div class="flex items-center w-full gap-2 md:w-auto">
                    <label class="text-sm font-medium text-gray-900 whitespace-nowrap">{{ __('messages.date') }}</label>
                    <div class="relative w-full md:w-40" wire:ignore>
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none z-10">
                            <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                        </div>
                        <input type="text" id="date_start_picker"
                            class="w-full bg-white border border-gray-400 text-sm rounded-lg pl-10 p-2.5"
                            placeholder="{{ __('messages.date') }}">
                        <button type="button" onclick="clearPicker('start')"
                            class="absolute inset-y-0 right-2 flex items-center text-gray-400 hover:text-red-500 z-10">✕</button>
                    </div>
                </div>

                {{-- Date End --}}
                <div class="flex items-center w-full gap-2 md:w-auto">
                    <label class="text-sm font-medium text-gray-900 whitespace-nowrap">{{ __('messages.to') }}</label>
                    <div class="relative w-full md:w-40" wire:ignore>
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none z-10">
                            <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                        </div>
                        <input type="text" id="date_end_picker"
                            class="w-full bg-white border border-gray-400 text-sm rounded-lg pl-10 p-2.5"
                            placeholder="{{ __('messages.to') }}">
                        <button type="button" onclick="clearPicker('end')"
                            class="absolute inset-y-0 right-2 flex items-center text-gray-400 hover:text-red-500 z-10">✕</button>
                    </div>
                </div>
            </div>

            {{-- Calendar Button --}}
            <a href="{{ route('calendar') }}"
                class="text-gray-900 bg-white border border-gray-400 hover:bg-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 inline-flex items-center transition-colors shadow-sm">
                <svg class="w-5 h-5 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                </svg>
                <span class="ml-2">{{ __('messages.calandar') }}</span>
            </a>
        </div>
    </div>

    <div id="session-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 -mt-6 place-items-stretch">
        @forelse ($sessions as $session)
            @php
                $course = $session->course;
                $start = $session->session_start_datetime
                    ? \Carbon\Carbon::parse($session->session_start_datetime)
                    : null;
                $end = $session->session_end_datetime ? \Carbon\Carbon::parse($session->session_end_datetime) : null;
                $booked = $session->approved_enrollments_count ?? 0;
                $total = $session->seats_total ?? 0;
                $remaining = max(0, $total - $booked);
                $location = $session->locations->pluck('room_name')->join(', ');
            @endphp

            <div wire:key="session-item-{{ $session->course_session_id }}"
                class="bg-white rounded-xl border border-gray-200 drop-shadow p-5 w-full max-w-sm mx-auto h-full flex flex-col hover:shadow-md transition-shadow duration-300">
<div class="relative h-40 bg-gray-200 overflow-hidden rounded-lg">
    {{-- ปุ่มแชร์ --}}
    {{-- <button
        class="absolute top-2 right-2 z-10 flex items-center gap-1 px-3 py-1.5
               text-xs text-white bg-black/60 rounded-full hover:bg-black/80 transition">
    แชร์
    </button> --}}
    @php
    $locale = app()->currentLocale();
@endphp
<button
    onclick="shareTraining(
        '{{ route('training.detail', $session->course_session_id) }}',
        '{{ $locale === 'th'
            ? ($course->course_name_th ?? $course->course_name_en)
            : ($course->course_name_en ?? $course->course_name_th) }}'
    )"
    class="absolute top-2 right-2 z-10 flex items-center gap-1
           px-3 py-1.5 text-xs text-white
           bg-black/60 rounded-full hover:bg-black/80 transition">
    แชร์
</button>

    {{-- รูป --}}
    @if ($session->image_path)
        <img src="{{ asset('storage/' . $session->image_path) }}"
            class="w-full h-full object-cover object-center block" alt="รูปคอร์ส">
    @else
        <img src="{{ asset('asset/images/default.jpg') }}"
            class="w-full h-full object-cover object-center block" alt="default">
    @endif
</div>
                {{-- <div class="flex justify-end mt-6 gap-2">
    <button
        class="flex items-center gap-1 px-3 py-1.5 text-sm text-blue-600 border border-blue-600 rounded-full hover:bg-blue-50 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 12v.01M12 4v.01M20 12v.01M12 20v.01M16.24 7.76l-8.48 8.48" />
        </svg>
        แชร์
    </button>
</div>

                {{-- รูป --}}
                {{-- <div class="h-40 bg-gray-200 overflow-hidden rounded-lg">
                    @if ($session->image_path)
                        <img src="{{ asset('storage/' . $session->image_path) }}" class="w-full h-full object-cover"
                            alt="รูปคอร์ส">
                    @else
                        <img src="{{ asset('asset/images/default.jpg') }}" class="w-full h-full object-cover"
                            alt="default">
                    @endif
                </div> --}}

                <div class="space-y-4 mt-4 flex-grow">
                    <div class="flex items-start gap-3">
                        <p class="text-gray-900 font-semibold leading-snug">
                            @php $locale = app()->getLocale(); @endphp

                            {{ $locale === 'th'
                                ? $course->course_name_th ?? ($course->course_name_en ?? '-')
                                : $course->course_name_en ?? ($course->course_name_th ?? '-') }}
                        </p>
                    </div>

                    {{-- วันที่และเวลา (ปรับ พ.ศ. เรียบร้อย)
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <p class="text-gray-700 text-sm">
                            @php
                                $start_dt = \Carbon\Carbon::parse($session->session_start_datetime)->locale('th');
                                $end_dt = \Carbon\Carbon::parse($session->session_end_datetime)->locale('th');
                            @endphp
                            {{ $start_dt->copy()->addYears(543)->translatedFormat('j F Y') }}
                            {{ $start_dt->format('H:i') }} -
                            {{ $end_dt->copy()->addYears(543)->translatedFormat('j F Y') }}
                            {{ $end_dt->format('H:i') }}
                        </p>
                    </div> --}}
                    {{-- วันที่และเวลา (รองรับ th / en อัตโนมัติ) --}}
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <p class="text-gray-700 text-sm">
                            @php
                                $locale = app()->getLocale();
                                $start_dt = \Carbon\Carbon::parse($session->session_start_datetime)->locale($locale);
                                $end_dt = \Carbon\Carbon::parse($session->session_end_datetime)->locale($locale);
                            @endphp

                            {{ $locale === 'th'
                                ? $start_dt->copy()->addYears(543)->translatedFormat('j F Y') . ' ' . $start_dt->format('H:i')
                                : $start_dt->translatedFormat('j F Y H:i') }}
                            -
                            {{ $locale === 'th'
                                ? $end_dt->copy()->addYears(543)->translatedFormat('j F Y') . ' ' . $end_dt->format('H:i')
                                : $end_dt->translatedFormat('j F Y H:i') }}
                        </p>
                    </div>


                    {{-- สถานะที่นั่ง --}}
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0">
                            <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <p class="text-sm flex items-center gap-2">
                            <span
                                class="px-2 py-0.5 text-xs font-semibold text-white {{ $remaining <= 0 ? 'bg-red-500' : 'bg-green-500' }} rounded-full">
                                {{ $remaining <= 0 ? __('messages.max') : __('messages.free') }}
                            </span>
                            <span class="text-gray-600">{{ $booked }} / {{ $total }}</span>
                        </p>
                    </div>

                    {{-- สถานที่ --}}
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <p class="text-gray-700 text-sm">{{ $location ?: 'ไม่ระบุสถานที่' }}</p>
                    </div>
                </div>

                {{-- ปุ่มรายละเอียด --}}
                <div class="flex justify-end mt-6">
                    <a href="{{ route('training.detail', $session->course_session_id) }}" wire:navigate
                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full border border-blue-500 text-blue-600 text-sm font-medium hover:bg-blue-50 transition-colors">
                        {{ __('messages.details') }}
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                ไม่มีรอบการอบรมที่เปิดอยู่ในขณะนี้
            </div>
        @endforelse
    </div>

    {{-- Pagination ย้ายมาไว้ข้างใน Div หลัก --}}
    <div id="pagination" class="mt-8 mb-8 flex justify-center">
        {{ $sessions->links() }}
    </div>
<dialog id="shareDialog"
    class="rounded-xl p-0 w-[90%] max-w-sm
           fixed inset-0 m-auto
           backdrop:bg-black/50">

    <!-- Header -->
    <div class="flex items-center justify-between bg-yellow-400 px-4 py-3">
      <h3 id="shareTitle"
    class="text-lg font-semibold text-gray-900 text-center mb-4">
    ชื่อคอร์สอบรม
</h3>
        <button onclick="closeShareDialog()"
                class="text-gray-800 hover:text-red-600 text-xl leading-none">
            ✕
        </button>
    </div>

    <!-- Body -->
    <div class="p-6 space-y-5 text-center">

        <!-- QR Code -->
        <div class="flex justify-center">
            <img id="shareQr"
                 class="w-40 h-40 border rounded-md"
                 alt="QR Code">
        </div>

        <!-- Link + Copy -->
        <div class="flex gap-2">
            <input id="shareLink"
                   readonly
                   class="flex-1 text-sm border rounded-lg px-3 py-2 bg-gray-50">

            <button onclick="copyShareLink()"
                    class="px-4 py-2 text-sm rounded-lg
                           bg-gray-800 text-white hover:bg-gray-900 transition">
                Copy
            </button>
        </div>

        <!-- Close -->
        <button onclick="closeShareDialog()"
                class="w-full py-2 text-sm rounded-lg
                       bg-gray-200 hover:bg-gray-300 transition">
            ปิด
        </button>
    </div>
</dialog>
<script>
function shareTraining(url, title = 'คอร์สอบรม') {

    const isMobile = /Android|iPhone|iPad/i.test(navigator.userAgent);

    // 📱 Mobile → Native Share
    if (isMobile && navigator.share) {
        navigator.share({
            title: title,
            text: 'ขอเชิญเข้าร่วมอบรม',
            url: url
        }).catch(() => {});
        return;
    }

    // 🖥 Desktop → Custom Dialog
    const dialog = document.getElementById('shareDialog');

    // 🔹 ใส่ชื่อคอร์สในหัว Dialog
    const titleEl = document.getElementById('shareTitle');
    if (titleEl) {
        titleEl.innerText = title;
    }

    // 🔹 ใส่ลิงก์
    document.getElementById('shareLink').value = url;

    // 🔹 สร้าง QR Code
    document.getElementById('shareQr').src =
        'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='
        + encodeURIComponent(url);

    dialog.showModal();
}

function closeShareDialog() {
    document.getElementById('shareDialog').close();
}

function copyShareLink() {
    const input = document.getElementById('shareLink');
    input.select();
    input.setSelectionRange(0, 99999);
    document.execCommand('copy');

    // UX แบบเว็บองค์กร (ไม่ใช้ alert ก็ได้)
    input.classList.add('ring', 'ring-green-400');
    setTimeout(() => input.classList.remove('ring', 'ring-green-400'), 800);
}
</script>
    {{-- Script สำหรับ Flatpickr ที่ทำงานร่วมกับ Livewire --}}
    <script>
        let startPicker, endPicker;

        // รองรับทั้งการโหลดหน้าปกติและ wire:navigate
        document.addEventListener('livewire:navigated', () => {
            initThaiPickers();
        });
        document.addEventListener('DOMContentLoaded', () => {
            initThaiPickers();
        });

        function initThaiPickers() {
            if (startPicker && endPicker) return; // 👈 กันไม่ให้ init ซ้ำ

            const thaiConfig = {
                locale: 'th',
                dateFormat: "Y-m-d",
                altInput: true,
                allowInput: false,
                onReady: (selectedDates, dateStr, instance) => {
                    convertYearToThai(instance);
                    formatAltInputThai(instance);
                },
                onMonthChange: (selectedDates, dateStr, instance) => {
                    setTimeout(() => convertYearToThai(instance), 0);
                },
                onYearChange: (selectedDates, dateStr, instance) => {
                    setTimeout(() => convertYearToThai(instance), 0);
                },
                onChange: (selectedDates, dateStr, instance) => {
                    convertYearToThai(instance);
                    formatAltInputThai(instance);

                    // 🟢 โค้ดพระเอกของเรา: ดึง Object วันที่มาใช้งาน
                    let dateObj = selectedDates[0] ? selectedDates[0] : null;

                    if (instance.input.id === 'date_start_picker') {
                        @this.set('startDate', dateStr);
                        // 🟢 ถ้าเลือกวันเริ่มต้น ให้ล็อค minDate ของวันสิ้นสุด
                        if (endPicker) endPicker.set('minDate', dateObj);
                    } else {
                        @this.set('endDate', dateStr);
                        // 🟢 ถ้าเลือกวันสิ้นสุด ให้ล็อค maxDate ของวันเริ่มต้น
                        if (startPicker) startPicker.set('maxDate', dateObj);
                    }
                }
            };

            startPicker = flatpickr("#date_start_picker", thaiConfig);
            endPicker = flatpickr("#date_end_picker", thaiConfig);
        }

        // 🔹 ฟังก์ชันเปลี่ยนปีในหัวปฏิทินให้เป็น พ.ศ.
        function convertYearToThai(instance) {
            const yearInput = instance.calendarContainer.querySelector(".flatpickr-current-month input.cur-year");
            if (yearInput) {
                yearInput.value = parseInt(instance.currentYear) + 543;
            }
        }

        // 🔹 ฟังก์ชันฟอร์แมตวันที่ในช่อง Input ให้เป็น พ.ศ. (เช่น 28 มกราคม 2569)
        function formatAltInputThai(instance) {
            if (instance.selectedDates.length > 0) {
                const date = instance.selectedDates[0];
                const day = date.getDate();
                const month = date.toLocaleString('th-TH', { month: 'long' });
                const year = date.getFullYear() + 543;
                instance.altInput.value = `${day} ${month} ${year}`;
            }
        }

        // ฟังก์ชันล้างค่า
        function clearPicker(type) {
            if (type === 'start') {
                startPicker.clear();
                if (endPicker) endPicker.set('minDate', null); // 🟢 ปลดล็อค
                @this.set('startDate', '');
            } else {
                endPicker.clear();
                if (startPicker) startPicker.set('maxDate', null); // 🟢 ปลดล็อค
                @this.set('endDate', '');
            }
        }
    </script>
</div>
