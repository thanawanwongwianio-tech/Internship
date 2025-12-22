@extends('layouts.main')

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('course-session.index') }}" class="text-gray-400 hover:text-white transition">รอบการอบรม / </a>
        <a href="{{ route('course-session.show', $courseSession->course_session_id) }}" class="text-gray-400 hover:text-white transition">รายละเอียดรอบการอบรม / </a>
        <span class="text-white">เช็คชื่อ</span>
    </div>
</div>

<div class="p-4">
    <h2 class="text-gray-800 text-lg font-bold hidden md:block">เช็คชื่อ</h2>
</div>

<div class="px-4 mb-6 bg-gray-100 rounded-lg">            
        <table class="w-full text-sm text-left text-gray-500 shadow-md sm:rounded-lg overflow-hidden">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="p-4 w-4"></th> {{-- สำหรับปุ่มขยาย --}}
                    <th class="px-6 py-3">ชื่อ-นามสกุล</th>
                    <th class="px-6 py-3 text-center">สถานะการเช็คชื่อ</th>
                    <th class="px-6 py-3 text-right">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courseSession->enrollments as $enrollment)
                    {{-- ใช้ Alpine.js ในการเก็บสถานะการเปิด/ปิด (x-data) --}}
                    <tr x-data="{ expanded: false }" class="bg-white border-b hover:bg-gray-50">
                        <td class="p-4 text-center">
                            <button @click="expanded = !expanded" class="text-gray-500 hover:text-blue-600 transition-transform" :class="expanded ? 'rotate-180' : ''">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{-- เข้าถึง UserInformation ผ่านทอดของความสัมพันธ์ --}}
                            @if($enrollment->user && $enrollment->user->information)
                                {{ $enrollment->user->information->title }} 
                                {{ $enrollment->user->information->firstname }} 
                                {{ $enrollment->user->information->lastname }}
                            @else
                                {{ $enrollment->username }} {{-- แสดง username แทนหากไม่มีข้อมูลชื่อ --}}
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            {{-- แสดงสรุป เช่น เช็คแล้ว 2/3 ครั้ง --}}
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                เช็ค {{ $courseSession->check_num }} ครั้ง
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button @click="expanded = !expanded" class="font-medium text-blue-600 hover:underline">จัดการเช็คชื่อ</button>
                        </td>

                        {{-- ส่วนที่ขยายออกมา (Hidden Row) --}}
                        <template x-if="expanded">
                            <tr class="bg-gray-50 border-b">
                                <td colspan="4" class="p-6">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        {{-- วนลูปสร้างปุ่มเช็คชื่อตามจำนวนครั้งที่ตั้งค่าไว้ --}}
                                        @for($i = 1; $i <= $courseSession->check_num; $i++)
                                            @php
                                                // ตรวจสอบว่าครั้งนี้เช็คไปหรือยัง
                                                $isChecked = $enrollment->attendances->where('check_round', $i)->first();
                                            @endphp
                                            <div class="flex items-center justify-between p-3 bg-white border border-gray-200 rounded-lg shadow-sm">
                                                <span class="text-sm font-semibold text-gray-700">ครั้งที่ {{ $i }}</span>
                                                
                                                @if($isChecked)
                                                    <span class="text-green-600 flex items-center text-xs font-bold">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                                        เช็คแล้ว
                                                    </span>
                                                @else
                                                    <button onclick="submitAttendance('{{ $enrollment->enrollment_id }}', {{ $i }})" 
                                                        class="px-3 py-1 bg-blue-500 text-white text-xs rounded hover:bg-blue-600 transition">
                                                        เช็คชื่อ
                                                    </button>
                                                @endif
                                            </div>
                                        @endfor
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-4 text-center text-body">
                            ไม่มีผู้เข้าอบรม
                        </td>
                    </tr>
                    @endforelse
            </tbody>
        </table>
</div

@endsection