@extends('layouts.main')

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <a href="{{ route('home') }}" class="text-gray-400">หน้าแรก / </a>
        <a href="{{ route('calendar') }}" class="text-white">ปฏิทินการอบรม</a>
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
            ย้อนกลับ
        </a>
        <h2 class="text-xl font-bold text-gray-900">การอบรมที่กำลังจะมีขึ้น</h2>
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
        var calendarEl = document.getElementById('calendar');
            
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'th',
            headerToolbar: {
                left: 'dayGridMonth,timeGridWeek',
                center: 'title',
                right: 'today prev,next'
            },
            buttonText: {
                today: 'วันนี้',
                month: 'เดือน',
                week: 'สัปดาห์',
                day: 'วัน',
                list: 'รายการ'
            },
            height: 'auto',
        events: {
    url: '{{ route('calendar.events') }}',
    method: 'GET',
}
                // แสดงหลาย event ต่อวัน
    dayMaxEvents: true,

    eventDisplay: 'block',   // ให้เป็นแท่งสี
            dayCellClassNames: function(arg) {
                if (arg.isToday) {
                    return ['bg-yellow-50'];
                }
                return [];
            }
        });

        // 1. บันทึก Instance ไปยังตัวแปร Global (globalCalendarInstance ถูกประกาศใน layouts/main.blade.php)
        if (typeof globalCalendarInstance !== 'undefined') {
            globalCalendarInstance = calendar;
        }

        // 2. สั่ง render
        calendar.render();

        // 3. ปรับขนาดเมื่อโหลดเสร็จ (เผื่อเหตุการณ์ที่ไม่คาดคิด)
        setTimeout(() => {
            calendar.updateSize();
        }, 100);
    });
</script> --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    let calendarEl = document.getElementById('calendar');

    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'th',
        height: 'auto',

        events: {
            url: '{{ route('calendar.events') }}',
            method: 'GET',
            failure: function() {
                alert('โหลดข้อมูลกิจกรรมไม่สำเร็จ');
            }
        }
        
        
    });

    calendar.render();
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
    .fc-daygrid-event {
    background-color: #FEF3C7 !important; /* เหลืองอ่อน */
    border: 1px solid #F59E0B !important;
    color: #92400E !important;
    font-size: 0.75rem;
}

</style>
@endpush