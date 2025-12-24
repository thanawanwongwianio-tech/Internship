@extends('layouts.main')

@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-white">หน้าแรก</span>
        </div>
    </div>
    <!-- ส่วนของ search botton -->
    <div class="p-4 mb-6 bg-gray-100 rounded-lg">
        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto flex-1">
                <div class="relative w-full md:w-64">
                    <form method="GET" action="{{ route('home') }}" class="relative w-full md:w-64">
                        <input type="text" id="search" name="search" value="{{ request('search') }}"
                                class="bg-white border border-gray-400 text-sm rounded-lg block w-full pl-4 p-2.5"
                                placeholder="ค้นหาคอร์ส">
                    </form>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <div class="flex items-center w-full gap-2 md:w-auto">
                    <label class="text-sm font-medium text-gray-900 whitespace-nowrap sm:w-30">เลือกวันที่อบรม</label>
                    <div class="relative w-full md:w-40">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                        </div>
                        <input type="date" id="date_start"
    class="w-full bg-white border border-gray-400 text-sm rounded-lg pl-10 p-2.5">

                    </div>
                </div>

                <div class="flex items-center w-full gap-2 md:w-auto">
                    <label class="text-sm font-medium text-gray-900 whitespace-nowrap sm:w-30">ถึงวันที่</label>
                    <div class="relative w-full md:w-40">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                        </div>
                        <input type="date" id="date_end"
    class="w-full bg-white border border-gray-400 text-sm rounded-lg pl-10 p-2.5">

                    </div>
                </div>
            </div>

            <a href="{{ route('calendar') }}"
                class="text-gray-900 bg-white border border-gray-400 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 mb-2">
                ปฏิทินการอบรม
            </a>
        </div>
    </div>
    <!-- ส่วนของ card -->
     <div id="session-list"
     class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 -mt-2 place-items-stretch">
@forelse ($sessions as $session)
    @php
        $course = $session->course;

        $start = $session->session_start_datetime
            ? \Carbon\Carbon::parse($session->session_start_datetime)
            : null;

        $end = $session->session_end_datetime
            ? \Carbon\Carbon::parse($session->session_end_datetime)
            : null;

        // ✅ นับเฉพาะสถานะ "สำเร็จ"
        $booked = $session->approved_enrollments_count ?? 0; // คนที่ยืนยันแล้ว
    $total = $session->seats_total ?? 0;
    $remaining = max(0, $total - $booked);

        $location = $session->locations->pluck('room_name')->join(', ');

        $statusLabel = $remaining <= 0 ? 'เต็ม' : 'ว่าง';
    $statusClass = $remaining <= 0 ? 'text-red-500' : 'text-green-500';
    @endphp

            <div
                class="bg-white rounded-xl border border-gray-200 drop-shadow
                   p-5 w-full max-w-sm mx-auto h-full
                   flex flex-col
                   hover:shadow-md transition-shadow duration-300">
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <p class="text-gray-900 font-medium leading-snug">
                            {{ $course->course_name_th ?? ($course->course_name_en ?? '-') }}</p>
                    </div>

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
                            $start_datetime = \Carbon\Carbon::parse($session->session_start_datetime)->locale('th');
                            $start_date = $start_datetime->copy()->addYears(543)->translatedFormat('j F Y');
                            $start_time = $start_datetime->translatedFormat('H:i น.');
                            @endphp
                            @php
                            $end_datetime = \Carbon\Carbon::parse($session->session_end_datetime)->locale('th');
                            $end_date = $end_datetime->copy()->addYears(543)->translatedFormat('j F Y');
                            $end_time = $end_datetime->translatedFormat('H:i น.');
                            @endphp
                            {{ $start_date }}
                        <span
                                class="mx-1 text-gray-400">|</span> {{ $start_time }} -
                            {{ $end_time }}</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0">
                            <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <p class="text-sm">
                            <span class="{{ $statusClass }} font-medium">{{ $statusLabel }}</span>
                            <span class="text-gray-600 ml-1">{{ $total }} / {{ $remaining }}</span>
                        </p>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <p class="text-gray-700 text-sm">{{ $location ?: 'ไม่ระบุสถานที่' }}</p>
                    </div>

                </div>

                <div class="flex justify-end mt-auto">
                   <a href="{{ route('training.detail', $session->course_session_id) }}"
   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full
          border border-blue-500 text-blue-600 text-sm font-medium
          hover:bg-blue-50 transition-colors">
    ดูเพิ่มเติม
</a>

                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                ไม่มีรอบการอบรมที่เปิดอยู่ในขณะนี้</div>
        @endforelse

    </div>
  
    <!-- <script>
document.getElementById('search').addEventListener('keyup', function () {
    let search = this.value;

    fetch(`/?search=${encodeURIComponent(search)}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');

        document.getElementById('session-list').innerHTML =
            doc.getElementById('session-list').innerHTML;
    });
});
</script> -->
<script>
const searchInput = document.getElementById('search');
const startInput  = document.getElementById('date_start');
const endInput    = document.getElementById('date_end');

function fetchSessions() {
    const search = searchInput.value;
    const start  = startInput.value;
    const end    = endInput.value;

    const params = new URLSearchParams({
        search: search,
        start_date: start,
        end_date: end
    });

    fetch(`/?${params.toString()}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        document.getElementById('session-list').innerHTML =
            doc.getElementById('session-list').innerHTML;
    });
}

searchInput.addEventListener('keyup', fetchSessions);
startInput.addEventListener('change', fetchSessions);
endInput.addEventListener('change', fetchSessions);
</script>


    {{-- ส่วนของ next page --}}
    <div>
        <div class="flex justify-center items-center mt-6 mb-8 gap-3 text-lg font-medium">

            <a href="#" class="text-yellow-500 hover:text-yellow-600 transition-colors">
                &lt;&lt;
            </a>

            <div class="flex gap-2">
                <span class="text-gray-900">หน้า</span>
                <span class="text-yellow-500">1</span>
            </div>

            <a href="#" class="text-yellow-500 hover:text-yellow-600 transition-colors">
                &gt;&gt;
            </a>

        </div>
    </div>
@endsection
