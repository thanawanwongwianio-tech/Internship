@extends('layouts.main')

@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <a href="{{ route('home') }}" class="text-gray-400">{{ __('messages.home') }} / </a>
            <a href="{{ route('calendar') }}" class="text-white">{{ __('messages.calandar') }}</a>
        </div>
    </div>

    <div class="p-6 border border-gray-200 rounded-lg shadow-sm">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('home') }}"
                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-red-600 transition-colors bg-white border border-red-600 rounded-lg hover:bg-red-50">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                {{ __('messages.back') }}
            </a>
            <h2 class="text-xl font-bold text-gray-900">{{ __('messages.upcoming_training') }}</h2>
        </div>

        <div class="bg-white p-4 rounded-lg">
            <div id="calendar"></div>
        </div>
    </div>
@endsection

@push('scripts')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            let calendarEl = document.getElementById('calendar');

            let calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: '{{ session('locale', 'th') }}',
                buttonText: {
                    today: '{{ __('messages.today') }}',
                    month: 'เดือน',
                    week: 'สัปดาห์',
                    day: 'วัน',
                    list: 'รายการ'
                },
                height: 'auto',

                events: {
                    url: '{{ route('calendar.events') }}',
                    method: 'GET'
                },
                dateClick: function(info) {
                    window.location.href = `/calendar/date/${info.dateStr}`;
                },


                eventDidMount: function(info) {
                    const day = info.event.start.getDay();

                    const colors = {
                        0: '#EF4444', // อาทิตย์ - แดง
                        1: '#FACC15', // จันทร์ - เหลือง
                        2: '#EC4899', // อังคาร - ชมพู
                        3: '#22C55E', // พุธ - เขียว
                        4: '#F97316', // พฤหัส - ส้ม
                        5: '#3B82F6', // ศุกร์ - ฟ้า
                        6: '#8B5CF6' // เสาร์ - ม่วง
                    };

                    info.el.style.backgroundColor = colors[day] || '#E5E7EB';
                    info.el.style.color = '#000000'; // ตัวอักษรสีดำ
                    info.el.style.fontWeight = '500';
                    info.el.style.border = 'none'; // ❌ เอาเส้นขอบออก

                }

            });

            calendar.render();
            setTimeout(() => {
                calendar.updateSize();
            }, 100);
            if (typeof globalCalendarInstance !== 'undefined') {
                globalCalendarInstance = calendar;
            }

        });
    </script> --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    let calendarEl = document.getElementById('calendar');

    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: '{{ session('locale', 'th') }}',
        height: 'auto',

        headerToolbar: {
            left: 'dayGridMonth,timeGridWeek',
            center: 'title',
            right: 'today prev,next'
        },

        buttonText: {
            today: '{{ __('messages.today') }}',
            month: 'เดือน',
            week: 'สัปดาห์',
            day: 'วัน',
            list: 'รายการ'
        },

        /* ✅ ตั้งค่ามุมมองสัปดาห์ให้ตรงเวลา */
        views: {
            timeGridWeek: {
                slotMinTime: '06:00:00',
                slotMaxTime: '22:00:00',
                slotDuration: '00:30:00'
            }
        },

        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        },

        /* 🔹 โหลด event (ใช้ session_start / session_end) */
        events: {
            url: '{{ route('calendar.events') }}',
            method: 'GET'
        },

        /* กดช่องวันที่ */
        dateClick: function (info) {
            window.location.href = `/calendar/date/${info.dateStr}`;
        },

        /* กดแท่งคอร์ส */
        eventClick: function (info) {
            info.jsEvent.preventDefault();

            const dateStr = info.event.startStr.substring(0, 10);
            window.location.href = `/calendar/date/${dateStr}`;
        },

        /* 🎨 ตกแต่ง event */
        eventDidMount: function (info) {
            const day = info.event.start.getDay();
            const colors = {
                        0: '#EF4444', // อาทิตย์ - แดง
                        1: '#FACC15', // จันทร์ - เหลือง
                        2: '#EC4899', // อังคาร - ชมพู
                        3: '#22C55E', // พุธ - เขียว
                        4: '#F97316', // พฤหัส - ส้ม
                        5: '#3B82F6', // ศุกร์ - ฟ้า
                        6: '#8B5CF6' // เสาร์ - ม่วง
            };

            info.el.style.backgroundColor = colors[day];
            info.el.style.color = '#000';
            info.el.style.border = 'none';
            info.el.style.cursor = 'pointer';
            info.el.style.fontWeight = '500';
        }
    });

    calendar.render();

    setTimeout(() => {
        calendar.updateSize();
    }, 100);

    if (typeof globalCalendarInstance !== 'undefined') {
        globalCalendarInstance = calendar;
    }
});
</script>
    <style>
        .fc-toolbar-title {
            font-size: 1.5rem !important;
            font-weight: bold !important;
        }

        .fc-button-primary {
            background-color: #fff !important;
            color: #374151 !important;
            border-color: #D1D5DB !important;
            font-weight: 500 !important;
        }

        .fc-button-primary:hover {
            background-color: #F3F4F6 !important;
            border-color: #9CA3AF !important;
        }

        .fc-button-active {
            background-color: #E5E7EB !important;
            border-color: #9CA3AF !important;
            color: #111827 !important;
        }

        .fc-day-today {
            background-color: #FEFCE8 !important;
        }

        .fc {
            color: #000 !important;
        }

        .fc-daygrid-day-number,
        .fc-col-header-cell-cushion,
        .fc-event-title,
        .fc-event-time {
            color: #000 !important;
            font-weight: 500;
        }
    </style>
@endpush
