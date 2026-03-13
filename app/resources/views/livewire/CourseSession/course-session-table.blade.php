<div>
    {{-- 1. เพิ่ม Summary Card ด้านบนสุด --}}
    @if($totalPendingGlobal > 0)
    <div class="px-4 mb-4">
        <div class="p-4 bg-orange-50 border-l-4 border-orange-500 rounded-r-lg shadow-sm flex items-center justify-between animate-fadeIn">
            <div class="flex items-center">
                <div class="p-2 bg-orange-500 rounded-full text-white mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div>
                    <h4 class="text-orange-800 font-bold text-sm md:text-base">ตรวจพบรายการรออนุมัติ!</h4>
                    <p class="text-orange-700 text-xs md:text-sm">มีผู้สมัครรอการอนุมัติรวม <span class="font-black text-lg">{{ $totalPendingGlobal }}</span> รายการ จากทุกรอบการอบรม</p>
                </div>
            </div>
            <button wire:click="$set('filter', 'pending')" class="hidden md:block px-4 py-2 bg-orange-600 text-white text-xs font-bold rounded hover:bg-orange-700 transition shadow-sm">
                กรองเฉพาะรายการที่รออนุมัติ
            </button>
        </div>
    </div>
    @endif

    <div class="px-4 mb-4 bg-gray-100 rounded-lg">
        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto">
                <div class="relative w-full md:w-96">
                    <input type="text" wire:model.live.debounce.300ms="search" name="search"
                            class="bg-white border border-gray-400 text-sm rounded-lg block w-full pl-4 p-2.5"
                            placeholder="ค้นหาการอบรม (ชื่อหลักสูตร, วิทยากร, สถานที่)">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto shrink-0 flex-1">
                {{-- *** Dropdown Filter สำหรับสถานะ *** --}}
                <div class="flex flex-col w-full md:w-48">
                        <select 
                            name="filter" 
                            wire:model.live="filter"
                            class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 shadow-sm"
                        >
                            <option value="all">
                                แสดงทั้งหมด
                            </option>
                            <option value="open">
                                เปิดลงทะเบียน
                            </option>
                            <option value="close">
                                ปิดลงทะเบียน
                            </option>
                            {{-- 2. เพิ่ม Option ใน Filter --}}
                            <option value="pending" class="text-red-600 font-bold">⚠️ รออนุมัติลงทะเบียน</option>
                        </select>
                </div>  
            </div>

            <div class="flex flex-col items-center justify-end gap-2 shrink-0">
                {{-- ปุ่มเพิ่มรอบการอบรม --}}
                <a href="{{ route('course-session.create') }}"
                    class="text-blue-600 bg-white border border-blue-600 hover:bg-blue-400 hover:text-white font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center transition-colors">
                    <svg class="w-6 h-6 text-blue-600 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5" />
                    </svg>
                    เพิ่มรอบการอบรม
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
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center cursor-pointer hover:bg-yellow-400">
                            <div class="flex items-center justify-center cursor-pointer" wire:click="sortBy('course_session_id')">
                                ลำดับ
                                <div class="text-lg ml-1">
                                @if($sortColumn == 'course_session_id') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                                </div>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center min-w-[200px] whitespace-nowrap cursor-pointer hover:bg-yellow-400">
                            <div class="flex cursor-pointer" wire:click="sortBy('course_name_th')">
                                ชื่อหลักสูตรอบรม 
                                <div class="text-lg ml-1">
                                    @if($sortColumn == 'course_name_th') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                                </div>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap cursor-pointer hover:bg-yellow-400">
                            <div class="flex cursor-pointer" wire:click="sortBy('lecturer_name')">
                                วิทยากร
                                <div class="text-lg ml-1">
                                    @if($sortColumn == 'lecturer_name') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                                </div>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap cursor-pointer hover:bg-yellow-400">
                            <div class="flex" wire:click="sortBy('room_name')">
                                สถานที่
                                <div class="text-lg ml-1">
                                    @if($sortColumn == 'room_name') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                                </div>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap cursor-pointer hover:bg-yellow-400">
                            <div class="flex items-center justify-center" wire:click="sortBy('session_start_datetime')">
                                วันที่เริ่ม
                                <div class="text-lg ml-1">
                                @if($sortColumn == 'session_start_datetime') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                                </div>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap cursor-pointer hover:bg-yellow-400">
                            <div class="flex items-center justify-center" wire:click="sortBy('session_end_datetime')">
                                วันที่สิ้นสุด 
                                <div class="text-lg ml-1">
                                @if($sortColumn == 'session_end_datetime') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                                </div>
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                จำนวนที่นั่ง
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                            <div class="flex items-center justify-center">
                                สถานะ
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                            จัดการ
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courseSessions as $courseSession)
                    {{-- 3. เพิ่มสีพื้นหลังแถวที่รออนุมัติให้เด่นขึ้น --}}
                    <tr class="cursor-pointer bg-neutral-primary-soft border-b border-default hover:bg-gray-50 hover:text-heading hover:font-medium transition-colors {{ $courseSession->pending_enrollments_count > 0 ? 'bg-orange-50' : '' }}"
                    x-data
                    @click="window.location.href = '{{ route('course-session.show', $courseSession->course_session_id) }}'">  
                    <td scope="row" class="px-4 py-4 font-medium text-heading whitespace-nowrap text-center">
                            {{ $courseSessions->firstItem() + $loop->index }}
                        </td>
                        <td class="px-4 py-4 font-medium text-heading text-left">
                            <div class="flex flex-col gap-0.5">
                                <div class="flex items-center gap-2">
                                    {{-- เช็คภาษาของหลักสูตร --}}
                                    @if($courseSession->course->language === 'en')
                                        {{-- ถ้าเป็นภาษาอังกฤษ เอาชื่อ EN ขึ้นก่อน --}}
                                        <span class="text-sm font-bold">{{ $courseSession->course->course_name_en }}</span>
                                    @else
                                        {{-- ถ้าไม่ใช่ (เป็น th หรือ default) เอาชื่อ TH ขึ้นก่อน --}}
                                        <span class="text-sm font-bold">{{ $courseSession->course->course_name_th }}</span>
                                    @endif
                                    
                                    {{-- ปรับ Badge เป็นปุ่มกด (Link) --}}
                                    @if($courseSession->pending_enrollments_count > 0)
                                        <a href="{{ route('course-session.participants', $courseSession->course_session_id) }}" 
                                        title="คลิกเพื่อไปหน้าอนุมัติรายชื่อ"
                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-red-600 text-white animate-pulse shadow-sm whitespace-nowrap hover:bg-red-700 hover:scale-105 transition-all cursor-pointer">
                                            รออนุมัติ {{ $courseSession->pending_enrollments_count }}
                                        </a>
                                    @endif
                                </div>

                                {{-- แสดงชื่อภาษาที่เป็นตัวรอง --}}
                                <div class="text-xs text-gray-500 font-normal italic">
                                    @if($courseSession->course->language === 'en')
                                        {{ $courseSession->course->course_name_th }}
                                    @else
                                        {{ $courseSession->course->course_name_en }}
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 text-left whitespace-nowrap">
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
                        <td class="px-4 py-4 whitespace-nowrap text-center">
                            @php
                                $start_datetime = \Carbon\Carbon::parse($courseSession->session_start_datetime)->locale('th');
                                // แยกข้อมูล วัน เวลา แปลง ค.ศ. เป็น พ.ศ. โดยเพิ่ม 543 ปี
                                $start_date = ($start_datetime->copy()->addYears(543))->translatedFormat('d F Y');
                                $start_time = $start_datetime->translatedFormat('H:i น.');
                                
                            @endphp
                            
                            {{ $start_date }}
                            <p class="mt-1 text-sm text-gray-700">{{ $start_time }}</p>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-center">
                            @php
                                $end_datetime = \Carbon\Carbon::parse($courseSession->session_end_datetime)->locale('th');
                                // แยกข้อมูล วัน เวลา แปลง ค.ศ. เป็น พ.ศ. โดยเพิ่ม 543 ปี
                                $end_date = ($end_datetime->copy()->addYears(543))->translatedFormat('d F Y');
                                $end_time = $end_datetime->translatedFormat('H:i น.');
                            @endphp
                            {{ $end_date }}
                            <p class="mt-1 text-sm text-gray-700">{{ $end_time }}</p>
                        </td>
                        <td class="px-4 py-4 text-center">
                            @php
                                $booked = $courseSession->enrollments
                                    ->where('registration_status', 1)
                                    ->count();

                                $total = $courseSession->seats_total;
                            @endphp

                            {{ max(0, $total - $booked) }} / {{ $total }}
                        </td>
                        <td class="text-center">
                            @if ($courseSession->session_status == 'open')
                            <span class="bg-green-200 text-green-800 text-xs font-medium px-2.5 py-1.5 rounded-full whitespace-nowrap">เปิดลงทะเบียน</span>
                            @else
                            <span class="bg-red-200 text-red-800 text-xs font-medium px-2.5 py-1.5 rounded-full whitespace-nowrap">ปิดลงทะเบียน</span>
                            @endif
                        </td>
                        <td class="text-left px-4 py-2">
                            <div class="flex flex-col items-left gap-2 shrink-0" @click.stop>
                                <a href="{{ route('course-session.show', $courseSession->course_session_id) }}" 
                                class="text-blue-600 font-medium  hover:underline text-sm p-2 inline-flex transition-colors whitespace-nowrap">
                                    <svg class="w-6 h-6 text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                    </svg>
                                    ดูเพิ่มเติม
                                </a>

                                <button 
                                    onclick="document.getElementById('delete-course-session-modal').classList.remove('hidden')"
                                    type="button"
                                    data-course-id="{{ $courseSession->course_session_id }}" 
                                    class="delete-btn text-red-600 hover:underline font-medium rounded-lg text-sm p-2 inline-flex whitespace-nowrap">
                                    <svg class="w-6 h-6 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                    </svg>
                                    ลบ
                                </button>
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
