@extends('layouts.main')

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">รายงาน /</span> 
        <a href="{{ route('report.monthly') }}" class="text-white">รายงานรายเดือน</a>
    </div>
</div>

<div class="p-4">
    <div class="px-4 py-3 mb-4 bg-white rounded-lg shadow-md flex items-center justify-between">
        <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">รายงานการอบรมรายเดือน</h2>
    </div>

    {{-- ส่วนตัวกรองรายงาน --}}
<div class="mb-4 bg-gray-100 rounded-lg p-2">
    <form id="filterForm" action="{{ route('report.monthly') }}" method="GET" class="flex flex-col items-center justify-start gap-4 md:flex-row">
        
        {{-- Dropdown เลือกปี --}}
        <div class="flex flex-col w-full md:w-auto">
            <div class="flex flex-col w-full md:w-48">
                <select name="year" onchange="this.form.submit()" 
                    class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 shadow-sm">
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                            {{ $y + 543 }}
                        </option>
                    @endforeach
                </select>
            </div>  
        </div>

        {{-- Dropdown เลือกเดือน --}}
        <div class="flex flex-col w-full md:w-auto">
            <div class="flex flex-col w-full md:w-48">
                <select name="month" onchange="this.form.submit()" 
                    class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 shadow-sm">
                    @foreach($months as $m_val => $m_name)
                        <option value="{{ $m_val }}" {{ $month == $m_val ? 'selected' : '' }}>
                            {{ $m_name }}
                        </option>
                    @endforeach
                </select>
            </div>  
        </div>

        {{-- ปุ่ม Export --}}
        <div class="flex flex-col items-center justify-end gap-2 shrink-0 md:ml-auto">
            <a href="{{ route('report.export.monthly', ['year' => $year, 'month' => $month]) }}"
                class="text-blue-600 bg-white border border-blue-600 hover:bg-blue-400 hover:text-white font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center transition-colors shadow-sm">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 10V4a1 1 0 0 0-1-1H9.914a1 1 0 0 0-.707.293L5.293 7.207A1 1 0 0 0 5 7.914V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2M10 3v4a1 1 0 0 1-1 1H5m5 6h9m0 0-2-2m2 2-2 2"/>
                </svg>
                <div class="ml-2">
                    ดาวน์โหลดรายงาน (Excel)
                </div>
            </a>
        </div>
    </form>
</div>

    {{-- สถิติของการอบรมรายเดือน (Statistics) --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
            <div class="bg-white hover:bg-gray-50 p-4 rounded-lg shadow-md border-l-4 border-blue-500">
                <p class="text-sm font-bold text-gray-500 mb-1">การอบรมทั้งหมดในเดือนนี้</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalSessions }}</p>
                <p class="text-xs text-gray-400 mt-1">(เริ่มใหม่ในเดือนนี้ {{ $newSessions }})</p>
            </div>

            <div class="bg-white hover:bg-gray-50 p-4 rounded-lg shadow-md border-l-4 border-purple-500">
                <p class="text-sm font-bold text-gray-500 mb-1">การอบรมที่ดำเนินการอยู่</p>
                <p class="text-2xl font-bold text-gray-800">{{ $activeSessions }}</p>
                <p class="text-xs text-gray-400 mt-1"></p>
            </div>

            <div class="bg-white hover:bg-gray-50 p-4 rounded-lg shadow-md border-l-4 border-green-500"> 
                <p class="text-sm font-bold text-gray-500 mb-1">ยอดผู้ลงทะเบียนรวม</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($totalEnrollments) }} คน</p>
                <p class="text-xs text-gray-400 mt-1">* นับเฉพาะสถานะลงทะเบียนสำเร็จ</p>
            </div>
        </div>
    </div>

    <div class="md:flex md:space-x-2 mb-4">
        {{-- กราฟสัดส่วนสถานที่จัดอบรม --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 w-full md:w-1/4">
            <h3 class="text-lg font-bold text-gray-900 mb-4 text-center">สัดส่วนรูปแบบการจัดอบรม</h3>
            <div class="h-64">
                <canvas id="locationTypeChart"></canvas>
            </div>
            <div class="mt-4 flex justify-around text-sm font-medium">
                <div class="flex items-center"><span class="w-3 h-3 bg-amber-500 rounded-full mr-2"></span> Onsite</div>
                <div class="flex items-center"><span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span> Online</div>
            </div>
        </div>

        {{-- กราฟ Top 5 ที่ทำไว้ก่อนหน้า (ปรับขนาดให้เล็กลงมาอยู่คู่กันได้) --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 w-full md:w-3/4">
            <h3 class="text-lg font-bold text-gray-900 mb-4">5 หลักสูตรยอดนิยม</h3>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- กราฟแท่ง --}}
                <div class="h-80">
                    <canvas id="topCoursesChart"></canvas>
                </div>

                {{-- ตารางประกอบ --}}
                <div class="overflow-x-auto border rounded-lg">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3 w-16 text-center">อันดับ</th>
                                <th class="px-6 py-3">ชื่อหลักสูตร</th>
                                <th class="px-6 py-3 text-center">จำนวนผู้สมัคร (คน)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($topCourses as $index => $course)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-center font-bold text-gray-700">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-gray-900 font-medium">{{ $course->course_name_th }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="bg-blue-100 text-blue-800 px-2.5 py-0.5 rounded-full font-bold">
                                        {{ $course->total_enrollments }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-gray-400">ไม่มีข้อมูลการลงทะเบียนในเดือนนี้</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>  
        </div>
    </div>
    {{-- กราฟยอดการลงทะเบียนรายวัน --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-4">
        <h3 class="text-lg font-bold text-gray-900 mb-4 text-center">ยอดการลงทะเบียนรายวัน</h3>
        <div class="h-80">
            <canvas id="dailyRegistrationChart"></canvas>
        </div>
    </div>
    {{-- ตารางสรุปประสิทธิภาพหลักสูตร --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-4">
        <h3 class="text-lg font-bold text-gray-800 mb-4">สรุปประสิทธิภาพหลักสูตรประจำเดือน</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700 border-b">
                    <tr>
                        <th class="px-4 py-3">ชื่อหลักสูตร</th>
                        <th class="px-4 py-3 text-center">จำนวนรอบที่จัด</th>
                        <th class="px-4 py-3 text-center">ยอดผู้สมัครรวม / ที่นั่งรวม</th>
                        <th class="px-4 py-3 text-center">อัตราการเติมเต็ม (Fill Rate)</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($groupedCourses as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4">
                            <div class="font-medium text-gray-900">{{ $item->course_name_th }}</div>
                            <div class="text-xs text-gray-500">{{ $item->course_name_en }}</div>
                        </td>
                        <td class="px-4 py-4 text-center font-bold text-blue-600">
                            {{ $item->session_count }} รอบ
                        </td>
                        <td class="px-4 py-4 text-center">
                            {{ number_format($item->total_approved) }} / {{ number_format($item->total_seats) }}
                        </td>
                        <td class="px-4 py-4 text-center">
                            @php
                                $rate = $item->total_seats > 0 ? ($item->total_approved / $item->total_seats) * 100 : 0;
                                $color = $rate >= 80 ? 'text-green-600' : ($rate >= 50 ? 'text-amber-600' : 'text-red-600');
                            @endphp
                            <span class="font-bold {{ $color }}">{{ number_format($rate, 1) }}%</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-gray-400">ไม่มีข้อมูลหลักสูตรในเดือนนี้</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    const ctx = document.getElementById('topCoursesChart');
    
    // เตรียมข้อมูลจาก PHP
    const courseNames = JSON.parse('{!! json_encode($topCourses->pluck("course_name_th")) !!}');
    const enrollmentCounts = JSON.parse('{!! json_encode($topCourses->pluck("total_enrollments")) !!}');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: courseNames,
            datasets: [{
                label: 'จำนวนผู้ลงทะเบียน (คน)',
                data: enrollmentCounts,
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)', // Blue
                    'rgba(16, 185, 129, 0.8)', // Green
                    'rgba(245, 158, 11, 0.8)', // Amber
                    'rgba(239, 68, 68, 0.8)',  // Red
                    'rgba(139, 92, 246, 0.8)'  // Purple
                ],
                borderRadius: 6,
                maxBarThickness: 50
            }]
        },
        options: {
            indexAxis: 'y', // เปลี่ยนเป็นกราฟแท่งแนวนอนเพื่อให้ชื่อหลักสูตรยาวๆ อ่านง่าย
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: { beginAtZero: true, ticks: { stepSize: 1 } },
                y: {
                    ticks: {
                        callback: function(value, index) {
                            const label = this.getLabelForValue(index);
                            return label.length > 25 ? label.substr(0, 25) + '...' : label;
                        }
                    }
                }
            }
        }
    });

    const locationCtx = document.getElementById('locationTypeChart');

    // เตรียมข้อมูล (ตรวจสอบกรณีไม่มีข้อมูลเพื่อไม่ให้กราฟพัง)
    const onsiteCount = {{ $locationTypeStats->where('location_type', 'onsite')->first()->total ?? 0 }};
    const onlineCount = {{ $locationTypeStats->where('location_type', 'online')->first()->total ?? 0 }};

    new Chart(locationCtx, {
        type: 'doughnut', // ใช้ doughnut จะดูทันสมัยกว่า pie
        data: {
            labels: ['Onsite', 'Online'],
            datasets: [{
                data: [onsiteCount, onlineCount],
                backgroundColor: ['#F59E0B', '#3B82F6'], // Amber-500, Blue-500
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false // ปิด legend มาตรฐานแล้วใช้ div ที่เราเขียนเองด้านบนเพื่อความสวยงาม
                }
            },
            cutout: '70%' // ปรับความหนาของวงแหวน
        }
    });
    const dailyCtx = document.getElementById('dailyRegistrationChart');

    new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: @json($dailyLabels),
            datasets: [{
                label: 'จำนวนผู้ลงทะเบียน',
                data: @json($dailyData),
                borderColor: '#3B82F6', // สีน้ำเงิน
                backgroundColor: 'rgba(59, 130, 246, 0.1)', // สีพื้นหลังจางๆ ใต้เส้น
                fill: true,
                tension: 0.3, // ทำให้เส้นมีความโค้งมน
                pointRadius: 4,
                pointBackgroundColor: '#3B82F6'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1 // ให้แกน Y แสดงเป็นจำนวนเต็ม
                    }
                },
                x: {
                    grid: {
                        display: false // ปิดเส้นตารางแนวตั้งเพื่อให้ดูสะอาดตา
                    }
                }
            }
        }
    });
</script>
@endsection