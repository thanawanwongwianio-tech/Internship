@extends('layouts.main')

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">รายงาน /</span> 
        <a href="{{ route('report.index') }}" class="text-gray-400 hover:text-white transition">รายงานการอบรมทั้งหมด /</a>
        <a href="{{ route('report.show', $courseSession->course_session_id) }}" class="text-white"> รายงานการอบรม</a>
    </div>
</div>

<div class="p-4">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-4">
        <a href="{{ route('report.index') }}"
            class="flex items-center gap-2 bg-white border border-red-500 text-red-500 hover:bg-red-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
            ย้อนกลับ
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <button @click="#" type="button"
                class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 10V4a1 1 0 0 0-1-1H9.914a1 1 0 0 0-.707.293L5.293 7.207A1 1 0 0 0 5 7.914V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2M10 3v4a1 1 0 0 1-1 1H5m5 6h9m0 0-2-2m2 2-2 2"/>
                </svg>
                ดาวน์โหลดรายงาน
            </button>
        </div>
    </div>

    <div class="px-4 py-3 mb-4 bg-white rounded-lg shadow-md flex items-center justify-between">
        <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">รายงานการอบรม</h2>
    </div>

    {{-- ข้อมูลทั่วไป (General Info) --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-4">
        <h2 class="text-lg font-bold text-gray-800 mb-6">ข้อมูลทั่วไป</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
            {{-- Column 1 --}}
            <div class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-start gap-2">
                    <span class="font-bold text-gray-700 min-w-[100px]">ชื่อหลักสูตร :</span>
                    <span class="text-gray-600"> {{ $courseSession->course->course_name_th }} </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-start gap-2">
                    <span class="font-bold text-gray-700 min-w-[100px]">ชื่อวิทยากร :</span>
                    <span class="text-gray-600"> {{ $courseSession->lecturer_name }}</span>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-start gap-2">
                    <span class="font-bold text-gray-700 min-w-[100px]">สถานที่ :</span>
                    <span class="text-gray-600"> {{ $courseSession->locations->first()->room_name ?? 'ไม่ระบุ' }}</span>
                </div>
            </div>

            {{-- Column 2 --}}
            <div class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-start gap-2">
                    <span class="font-bold text-gray-700 min-w-[140px]">วันที่อบรม :</span>
                    <span class="text-gray-600">
                        @php
                            $start_datetime = \Carbon\Carbon::parse($courseSession->session_start_datetime)->locale('th');
                            $end_datetime = \Carbon\Carbon::parse($courseSession->session_end_datetime)->locale('th');
                            $start_date = ($start_datetime->copy()->addYears(543))->translatedFormat('d F Y');
                            $start_time = $start_datetime->translatedFormat('H:i น.');
                            $end_date = ($end_datetime->copy()->addYears(543))->translatedFormat('d F Y');
                            $end_time = $end_datetime->translatedFormat('H:i น.');
                        @endphp
                        {{ $start_date }} {{ $start_time }} - {{ $end_date }} {{ $end_time }}
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-start gap-2">
                    <span class="font-bold text-gray-700 min-w-[140px]">วันที่เปิดลงทะเบียน :</span>
                    <span class="text-gray-600">
                        @php
                            $reg_start_datetime = \Carbon\Carbon::parse($courseSession->registration_start_datetime)->locale('th');
                            $reg_end_datetime = \Carbon\Carbon::parse($courseSession->registration_end_datetime)->locale('th');
                            $reg_start_date = ($reg_start_datetime->copy()->addYears(543))->translatedFormat('d F Y');
                            $reg_start_time = $reg_start_datetime->translatedFormat('H:i น.');
                            $reg_end_date = ($reg_end_datetime->copy()->addYears(543))->translatedFormat('d F Y');
                            $reg_end_time = $reg_end_datetime->translatedFormat('H:i น.');
                        @endphp
                        {{ $reg_start_date }} {{ $reg_start_time }} - {{ $reg_end_date }} {{ $reg_end_time }}
                    </span>
                </div>

                 <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                    <span class="font-bold text-gray-700 min-w-[140px]">การเช็คชื่อ :</span>
                    <span class="text-gray-600">
                        @if($courseSession->attendance_check == 1)
                            เช็คชื่อ ({{ $courseSession->check_num }} ครั้ง)
                        @else
                            ไม่เช็คชื่อ
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- สถิติของอบรม (Statistics) --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-4">
        <h2 class="text-lg font-bold text-gray-800 mb-6">สถิติของอบรม</h2>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-6 text-center md:text-left">
            <div>
                <p class="text-sm font-bold text-gray-700 mb-1">จำนวนที่นั่ง</p>
                <p class="text-xl text-gray-800">{{ $courseSession->seats_total }}</p>
            </div>
            
            <div>
                <p class="text-sm font-bold text-gray-700 mb-1">การลงทะเบียนทั้งหมด</p>
                <p class="text-xl text-gray-800">{{ $courseSession->enrollments->count() }}</p>
            </div>
            
            <div>
                <p class="text-sm font-bold text-gray-700 mb-1">การยกเลิกลงทะเบียน</p>
                <p class="text-xl text-gray-800">{{ $courseSession->cancelled_enrollments_count }}</p>
            </div>

            <div>
                <p class="text-sm font-bold text-gray-700 mb-1">จำนวนผู้เข้าร่วมจริง</p>
                <p class="text-xl text-gray-800">{{ $courseSession->approved_enrollments_count }}</p>
            </div>

             <div>
                <p class="text-sm font-bold text-gray-700 mb-1">จำนวนผู้ผ่านการอบรม</p>
                <p class="text-xl text-gray-800">{{ $courseSession->passed_enrollments_count }} ({{ $courseSession->completion_percentage }}%)</p>
            </div>
        </div>
    </div>

    {{-- สถิติของอบรบแบบกราฟ (Statistics Chart) --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-4">
        <h2 class="text-lg font-bold text-gray-800 mb-6">สถิติแบบกราฟ</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            {{-- กราฟสัดส่วนการลงทะเบียน --}}
            <div>
                <p class="text-center font-bold text-gray-700 mb-4">สัดส่วนการลงทะเบียนเทียบกับที่นั่ง</p>
                <div class="h-64">
                    <canvas id="registrationChart"></canvas>
                </div>
            </div>

            {{-- กราฟผู้สมัครแยกตามคณะ --}}
            <div>
                <p class="text-center font-bold text-gray-700 mb-4">จำนวนผู้สมัครแยกตามคณะ</p>
                <div class="h-64">
                    <canvas id="facultyChart"></canvas>
                </div>
            </div>

            {{-- กราฟยอดการลงทะเบียนรายวัน --}}
            <div>
                <p class="text-center font-bold text-gray-700 mb-4">ยอดการลงทะเบียนรายวัน</p>
                <div class="h-64">
                    <canvas id="enrollmentCountChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- ตารางรายชื่อผู้เข้าร่วม (Enrollment Table) --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-4">
        <h2 class="text-lg font-bold text-gray-800 mb-6">รายชื่อผู้เข้าร่วม</h2>
        <livewire:enrollment-table :courseSessionId="$courseSession->course_session_id" />
    </div>
</div>
<script>
    // --- กราฟที่ 1: Registration Donut Chart ---
    const regCtx = document.getElementById('registrationChart');
    new Chart(regCtx, {
        type: 'doughnut',
        data: {
            labels: ['ลงทะเบียนสำเร็จ', 'ยกเลิก', 'ที่นั่งว่าง'],
            datasets: [{
                data: [
                    {{ $courseSession->approved_enrollments_count }},
                    {{ $courseSession->cancelled_enrollments_count }},
                    {{ max(0, $courseSession->seats_total - $courseSession->approved_enrollments_count) }}
                ],
                backgroundColor: ['#10B981', '#EF4444', '#E5E7EB'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // --- กราฟที่ 2: Faculty Bar Chart ---
    const facultyCtx = document.getElementById('facultyChart');

    // ใช้ JSON.parse ร่วมกับ Blade Syntax เพื่อความปลอดภัยและลด Error ใน Editor
    const facultyLabels = JSON.parse('{!! json_encode($facultyStats->pluck("faculty_name")) !!}');
    const facultyData = JSON.parse('{!! json_encode($facultyStats->pluck("total")) !!}');

    new Chart(facultyCtx, {
        type: 'bar',
        data: {
            labels: facultyLabels,
            datasets: [{
                label: 'จำนวนคน (คน)',
                data: facultyData,
                backgroundColor: '#3B82F6',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { 
                    beginAtZero: true, 
                    ticks: { 
                        stepSize: 1 
                    } 
                }
            },
            plugins: {
                legend: { 
                    display: false 
                }
            }
        }
    }); 

    // --- กราฟที่ 3: Enrollment Count Line Chart ---
    const enrollmentCtx = document.getElementById('enrollmentCountChart');

    // ดึงข้อมูล Label (วันที่ไทย) และ Data (จำนวนคน) จากตัวแปรที่ส่งมาจาก Controller
    const enrollmentLabels = JSON.parse('{!! json_encode($dailyEnrollments->pluck("label")) !!}');
    const enrollmentData = JSON.parse('{!! json_encode($dailyEnrollments->pluck("total")) !!}');

    new Chart(enrollmentCtx, {
        type: 'line',
        data: {
            labels: enrollmentLabels,
            datasets: [{
                label: 'จำนวนคน (คน)',
                data: enrollmentData,
                fill: true, // เพิ่มการระบายสีใต้เส้นให้ดูสวยงาม
                backgroundColor: 'rgba(59, 130, 246, 0.1)', // สีฟ้าอ่อนจางๆ
                borderColor: '#3B82F6',
                borderWidth: 2,
                tension: 0.3, // ทำให้เส้นมีความโค้งมน (Smooth Line)
                pointBackgroundColor: '#3B82F6',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { 
                    beginAtZero: true, 
                    ticks: { 
                        stepSize: 1,
                        callback: function(value) { if (value % 1 === 0) { return value; } }
                    } 
                },
                x: {
                    grid: {
                        display: false // ซ่อนเส้นตารางแนวตั้งเพื่อให้กราฟดูสะอาดขึ้น
                    }
                }
            },
            plugins: {
                legend: { 
                    display: false 
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ` ลงทะเบียน: ${context.parsed.y} คน`;
                        }
                    }
                }
            }
        }
    });      
</script>
@endsection