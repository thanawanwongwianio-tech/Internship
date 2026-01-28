<div>
    <div class="px-4 mb-4 bg-gray-100 rounded-lg">
        <div class="flex flex-col items-center justify-start gap-4 md:flex-row">
            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto shrink-0">
                {{-- Dropdown Filter สำหรับปี --}}
                <div class="flex flex-col w-full md:w-auto">
                    <div class="flex flex-col w-full md:w-48">
                        <select wire:model.live="filterYear" 
                            class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 shadow-sm">
                            <option value="all">แสดงทุกปี</option>
                            @foreach($years as $y)
                                <option value="{{ $y }}">{{ $y + 543 }}</option>
                            @endforeach
                        </select>
                    </div>  
                </div> 
            </div>

            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto shrink-0">
                {{-- Dropdown Filter สำหรับเดือน --}}
                <div class="flex flex-col w-full md:w-auto">
                    <div class="flex flex-col w-full md:w-48">
                        <select wire:model.live="filterMonth" 
                            class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 shadow-sm">
                            <option value="all">แสดงทุกเดือน</option>
                            @foreach($months as $val => $name)
                                <option value="{{ $val }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>  
                </div>
            </div>

            <div class="flex flex-col items-center justify-end gap-2 shrink-0 md:ml-auto">
                {{-- ปุ่ม export รายงานทั้งหมด --}}
                <a href="{{ route('report.export.all', ['year' => $filterYear, 'month' => $filterMonth]) }}"
                    class="text-blue-600 bg-white border border-blue-600 hover:bg-blue-400 hover:text-white font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center transition-colors">
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 10V4a1 1 0 0 0-1-1H9.914a1 1 0 0 0-.707.293L5.293 7.207A1 1 0 0 0 5 7.914V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2M10 3v4a1 1 0 0 1-1 1H5m5 6h9m0 0-2-2m2 2-2 2"/>
                    </svg>
                    <div class="ml-2">
                        ดาวน์โหลดรายงาน
                    </div>
                </a>
            </div>
        </div>
    </div>
    <!-- ตาราง -->
    <div class="px-4 mb-6">
        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
            <table class="w-full text-sm text-left rtl:text-right text-body">
                <thead class="text-sm text-body bg-yellow-300 border-b border-default-medium">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                            <div class="flex items-center justify-center cursor-pointer" wire:click="sortBy('course_session_id')">
                                # @if($sortColumn == 'course_session_id') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center cursor-pointer" wire:click="sortBy('session_start_datetime')">
                                วันที่อบรม @if($sortColumn == 'session_start_datetime') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center min-w-[200px]">
                            <div class="flex cursor-pointer" wire:click="sortBy('course_name_th')">
                                ชื่อหลักสูตรอบรม @if($sortColumn == 'course_name_th') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                            <div class="flex cursor-pointer" wire:click="sortBy('lecturer_name')">
                                วิทยากร @if($sortColumn == 'lecturer_name') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex cursor-pointer" wire:click="sortBy('room_name')">
                                สถานที่ @if($sortColumn == 'room_name') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                จำนวนผู้เข้าร่วม
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                            จัดการ
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courseSessions as $courseSession)
                    <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-50">
                        <th scope="row" class="px-4 py-4 font-medium text-heading whitespace-nowrap text-center">
                            {{ $courseSessions->firstItem() + $loop->index }}
                        </th>
                        <td class="px-4 py-4 whitespace-nowrap text-center">
                            @php
                                $start_datetime = \Carbon\Carbon::parse($courseSession->session_start_datetime)->locale('th');
                                $start_date = ($start_datetime->copy()->addYears(543))->translatedFormat('d F Y');
                                $start_time = $start_datetime->translatedFormat('H:i น.');

                                $end_datetime = \Carbon\Carbon::parse($courseSession->session_end_datetime)->locale('th');
                                $end_date = ($end_datetime->copy()->addYears(543))->translatedFormat('d F Y');
                                $end_time = $end_datetime->translatedFormat('H:i น.');
                            @endphp
                            
                            {{ $start_date }} {{ $start_time }}<br>
                            - {{ $end_date }} {{ $end_time }}
                        </td>
                        <td class="px-4 py-4 font-medium text-heading text-left">
                            {{ $courseSession->course->course_name_th }}<br>
                            <span class="text-xs text-gray-500">{{ $courseSession->course->course_name_en }}</span>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-left">
                            {{ $courseSession->lecturer_name }}
                        </td>
                        <td class="px-4 py-4 text-left">
                            {{-- วนลูปผ่าน Locations ที่เกี่ยวข้อง --}}
                            @forelse ($courseSession->locations as $location)
                                <span class="block text-sm">
                                    {{ $location->room_name }}<br>
                                </span>
                            @empty
                                <span class="text-xs text-gray-500">ไม่ระบุ</span>
                            @endforelse
                        </td>
                        <td class="px-4 py-4 text-center">
                            @php
                                $booked = $courseSession->enrollments
                                    ->where('registration_status', 1)
                                    ->count();

                                $total = $courseSession->seats_total;
                            @endphp

                            {{ $booked }}
                        </td>
                        <td class="text-left px-4 py-2">
                            <div class="flex items-left gap-2 shrink-0">
                                <!-- ปุ่มดูรายละเอียดรายงานการอบรม -->
                                <a href="{{ route('report.show', $courseSession->course_session_id) }}" 
                                class="text-blue-600 font-medium  hover:underline text-sm p-2 inline-flex transition-colors whitespace-nowrap">
                                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 3v4a1 1 0 0 1-1 1H5m8 7.5 2.5 2.5M19 4v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V7.914a1 1 0 0 1 .293-.707l3.914-3.914A1 1 0 0 1 9.914 3H18a1 1 0 0 1 1 1Zm-5 9.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"/>
                                    </svg>
                                    <div class="ml-2">
                                        รายละเอียด
                                    </div>
                                </a>

                                <!-- ปุ่มดาวน์โหลดรายงานการอบรม -->
                                <button 
                                    type="button"
                                    class="text-blue-600 hover:underline font-medium rounded-lg text-sm p-2 inline-flex whitespace-nowrap">
                                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 10V4a1 1 0 0 0-1-1H9.914a1 1 0 0 0-.707.293L5.293 7.207A1 1 0 0 0 5 7.914V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2M10 3v4a1 1 0 0 1-1 1H5m5 6h9m0 0-2-2m2 2-2 2"/>
                                    </svg>
                                    <div class="ml-2">
                                        ดาวน์โหลด
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-4 text-center text-body">
                            ไม่มีรายงาน
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <nav class="flex items-center flex-column flex-wrap md:flex-row justify-between p-4" aria-label="Table navigation">
                <span class="text-sm font-normal text-body mb-4 md:mb-0 block w-full md:inline md:w-auto">
                    กำลังแสดงผล
                    <span class="font-semibold text-heading">{{ $courseSessions->firstItem() }}</span>
                    -
                    <span class="font-semibold text-heading">{{ $courseSessions->lastItem() }}</span>
                    จาก
                    <span class="font-semibold text-heading">{{ $courseSessions->total() }}</span>
                </span>
                {{ $courseSessions->links() }}
            </nav>
        </div>
    </div>
</div>
