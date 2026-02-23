<div>
    <div class="mb-4 bg-gray-100 rounded-lg">
        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto">
                <div class="relative w-full md:w-64">
                    <input type="text" wire:model.live.debounce.300ms="search" name="search"
                        class="bg-white border border-gray-400 text-sm rounded-lg block w-full pl-4 p-2.5"
                        placeholder="ค้นหาผู้เข้าร่วมการอบรม...">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-6 bg-white rounded-lg shadow-md">
        <div class="overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-sm text-body bg-yellow-300 border-b border-default-medium">
                    <tr>
                        <th class="p-4 w-10 text-center">#</th>
                        <th class="px-6 py-3">รายชื่อผู้เข้าร่วมการอบรม</th>
                        <th class="px-6 py-3 text-center">ความคืบหน้า</th>
                        <th class="px-6 py-3 text-right">การจัดการ</th>
                    </tr>
                </thead>

                @forelse($enrollments as $enrollment)
                    <tbody x-data="{ expanded: false, checkedCount: {{ $enrollment->attendances->count() }} }" class="border-b border-gray-200">
                        {{-- 1. แถวข้อมูลหลัก --}}
                        <tr class="hover:bg-gray-50 transition-colors bg-white">
                            <td class="p-4 text-center">
                                <button @click="expanded = !expanded" type="button" class="focus:outline-none p-1">
                                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                        :class="expanded ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                <div class="flex flex-col">
                                    @php
                                        $userInfo = $enrollment->user->information;
                                        
                                        if ($userInfo->firstname || $userInfo->lastname) {
                                            $fullName = trim($userInfo->firstname . ' ' . $userInfo->lastname);
                                        } elseif ($userInfo->firstname_en || $userInfo->lastname_en) {
                                            $fullName = trim($userInfo->firstname_en . ' ' . $userInfo->lastname_en);
                                        } else {
                                            $fullName = $enrollment->username; // fallback เป็น username ถ้าไม่มีชื่อจริง
                                        }
                                    @endphp
                                    <div class="font-bold text-gray-900">{{ $fullName }}</div>
                                    <div class="text-xs text-gray-500">{{ $enrollment->username }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="bg-blue-100 text-blue-800 text-[14px] font-semibold px-2 py-0.5 rounded-full">
                                    เช็คแล้ว <span x-text="checkedCount"></span> / {{ $session->checkPoints->count() }}
                                    ครั้ง
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button @click="expanded = !expanded" type="button"
                                    class="text-blue-600 hover:text-blue-900 text-base font-bold underline">
                                    จัดการเช็คชื่อ
                                </button>
                            </td>
                        </tr>

                        {{-- 2. แถวขยาย --}}
                        <tr x-show="expanded" x-cloak x-transition class="bg-gray-50 border-t border-gray-100">
                            <td colspan="4" class="p-4">
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    @forelse($session->checkPoints as $cp)
                                        @php
                                            $attendance = $enrollment->attendances
                                                ->where('check_point_id', $cp->check_point_id)
                                                ->first();
                                        @endphp

                                        <div
                                            class="relative p-3 bg-white border rounded-lg shadow-sm flex flex-col justify-between h-24">
                                            <div class="flex justify-between items-start">
                                                <h4 class="text-[12px] font-bold text-gray-400 uppercase">ครั้งที่
                                                    {{ $cp->sequence_number }}</h4>
                                                @if ($attendance)
                                                    <span class="text-green-500">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd"
                                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                                clip-rule="evenodd"></path>
                                                        </svg>
                                                    </span>
                                                @endif
                                            </div>

                                            @if ($attendance)
                                                <div class="mt-1 text-[14px] text-gray-600 leading-tight">
                                                    <p>เวลา: <span
                                                            class="font-bold">{{ \Carbon\Carbon::parse($attendance->timestamp)->format('H:i:s') }}</span>
                                                    </p>
                                                    <p class="text-green-600 font-bold">สถานะ:
                                                        {{ $attendance->check_status }}</p>
                                                </div>
                                            @else
                                                <button type="button"
                                                    onclick="submitAttendance(this, {{ $enrollment->enrollment_id }}, {{ $cp->check_point_id }})"
                                                    class="mt-2 w-full bg-blue-600 text-white text-[12px] py-1 rounded hover:bg-blue-700 transition shadow-sm font-bold">
                                                    เช็คชื่อ
                                                </button>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="col-span-4 text-center text-gray-500">
                                            ยังไม่มีจุดเช็คชื่อในรอบการอบรมนี้
                                        </div>
                                    @endforelse
                                </div>
                            </td>
                        </tr>
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                ไม่มีผู้เข้าร่วมการอบรมในรอบนี้
                            </td>
                        </tr>
                    </tbody>
                @endforelse
            </table>
            {{-- อย่าลืมเพิ่มส่วนแสดงเลขหน้าด้านล่างตาราง --}}
            <div class="mt-4">
                {{ $enrollments->links() }}
            </div>
        </div>
    </div>
</div>
