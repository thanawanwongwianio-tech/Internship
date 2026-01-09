<div>
    <div class="px-4 mb-4 bg-gray-100 rounded-lg">
        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto">
                <div class="relative w-full md:w-64">
                    <input type="text" wire:model.live.debounce.300ms="search" name="search"
                            class="bg-white border border-gray-400 text-sm rounded-lg block w-full pl-4 p-2.5"
                            placeholder="ค้นหาการอบรม">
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
                        </select>
                    </form>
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
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                            <div class="flex items-center justify-center cursor-pointer" wire:click="sortBy('course_session_id')">
                                ลำดับ @if($sortColumn == 'course_session_id') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center min-w-[200px]">
                            <div class="flex cursor-pointer" wire:click="sortBy('course_name_th')">
                                ชื่อหลักสูตรอบรม @if($sortColumn == 'course_name_th') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex cursor-pointer" wire:click="sortBy('room_name')">
                                สถานที่ @if($sortColumn == 'room_name') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center cursor-pointer" wire:click="sortBy('session_start_datetime')">
                                วันที่เริ่ม @if($sortColumn == 'session_start_datetime') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center cursor-pointer" wire:click="sortBy('session_end_datetime')">
                                วันที่สิ้นสุด @if($sortColumn == 'session_end_datetime') {{ $sortDirection == 'asc' ? '↑' : '↓' }} @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                ที่นั่ง/เหลือ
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
                    <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-50">
                        <th scope="row" class="px-4 py-4 font-medium text-heading whitespace-nowrap text-center">
                            {{ $courseSessions->firstItem() + $loop->index }}
                        </th>
                        <td class="px-4 py-4 font-medium text-heading text-left">
                            {{ $courseSession->course->course_name_th }}<br>
                            <span class="text-xs text-gray-500">{{ $courseSession->course->course_name_en }}</span>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-left">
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
                                $start_date = $start_datetime->translatedFormat('d F Y');
                                $start_time = $start_datetime->translatedFormat('H:i น.');
                            @endphp
                            
                            {{ $start_date }}
                            <p class="mt-1 text-sm text-gray-700">{{ $start_time }}</p>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-center">
                            @php
                                $end_datetime = \Carbon\Carbon::parse($courseSession->session_end_datetime)->locale('th');
                                $end_date = $end_datetime->translatedFormat('d F Y');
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

                            {{ $total }} / {{ max(0, $total - $booked) }}
                        </td>
                        <td class="text-center">
                            @if ($courseSession->session_status == 'open')
                            <span class="text-green-600 font-medium">เปิดลงทะเบียน</span>
                            @else
                            <span class="text-red-600 font-medium">ปิดลงทะเบียน</span>
                            @endif
                        </td>
                        <td class="text-left px-4 py-2">
                            <div class="flex flex-col items-left gap-2 shrink-0">
                                <a href="{{ route('course-session.show', $courseSession->course_session_id) }}" 
                                class="text-blue-600 font-medium  hover:underline text-sm p-2 inline-flex transition-colors whitespace-nowrap">
                                    <svg class="w-6 h-6 text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                    </svg>
                                    เรียกดู
                                </a>

                                <button 
                                    data-modal-target="delete-course-session-modal" 
                                    data-modal-toggle="delete-course-session-modal" 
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
                {{ $courseSessions->links('pagination::tailwind') }}
            </nav>
        </div>
    </div>
</div>
