<div>
    {{-- 🟢 ส่วนที่ 1: Action Bar (จะแสดงเมื่อมีการเลือก Checkbox อย่างน้อย 1 รายการ) --}}
    @if(count($selected) > 0)
        <div class="fixed bottom-6 left-1/2 transform -translate-x-1/2 z-50 bg-gray-900 text-white px-6 py-3 rounded-full shadow-2xl flex items-center gap-4 animate-bounce-in">
            <span class="font-medium text-sm">เลือกอยู่ <span class="text-yellow-400 font-bold text-lg">{{ count($selected) }}</span> รายการ</span>

            <div class="h-6 w-px bg-gray-600 mx-2"></div>

            <button wire:click="updateSelectedStatus(1)" wire:confirm="ยืนยันให้สถานะ 'ผ่าน' กับรายการที่เลือกทั้งหมด?"
                class="flex items-center gap-1 bg-green-600 hover:bg-green-500 text-white px-3 py-1.5 rounded-lg text-sm font-bold transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                ให้ผ่าน
            </button>

            <button wire:click="updateSelectedStatus(2)" wire:confirm="ยืนยันให้สถานะ 'ไม่ผ่าน' กับรายการที่เลือกทั้งหมด?"
                class="flex items-center gap-1 bg-red-600 hover:bg-red-500 text-white px-3 py-1.5 rounded-lg text-sm font-bold transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                ไม่ผ่าน
            </button>

            <button wire:click="$set('selected', [])" class="ml-2 text-gray-400 hover:text-white text-xs underline">
                ยกเลิก
            </button>
        </div>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        {{-- Search --}}
        <div class="relative w-full md:w-80">
            <input type="text" wire:model.live.debounce.300ms="search"
                class="bg-white border border-gray-400 text-sm rounded-lg block w-full pl-4 p-2.5"
                placeholder="ค้นหาชื่อหรือชื่อผู้ใช้...">
        </div>

        {{-- Bulk Action เดิม (อนุมัติคนเช็คชื่อครบ) --}}
        <button wire:click="approveAllQualified" wire:confirm="ยืนยันการอนุมัติทุกคนที่เช็คชื่อครบหรือไม่?"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition shadow-sm flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            อนุมัติผู้ที่เช็คชื่อครบทั้งหมด
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-sm text-body bg-yellow-300 border-b border-default-medium">
                <tr>
                    {{-- 🟢 เพิ่ม Column Checkbox หัวตาราง --}}
                    <th class="px-6 py-4 w-4">
                        <input type="checkbox"
                            class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2"
                            {{-- ทริค: ถ้าเลือกครบทุกตัวในหน้านี้ ให้ติ๊กถูก --}}
                            @if(count($enrollments) > 0 && count(array_intersect($enrollments->pluck('enrollment_id')->toArray(), $selected)) === count($enrollments)) checked @endif
                            {{-- กดแล้วเลือกทั้งหมดในหน้านี้ --}}
                            wire:click="$set('selected', {{ json_encode($selected == $enrollments->pluck('enrollment_id')->toArray() ? [] : $enrollments->pluck('enrollment_id')->toArray()) }})"
                        >
                    </th>
                    <th class="px-6 py-4">ผู้เข้าร่วม</th>
                    <th class="px-6 py-4 text-center">การเช็คชื่อ</th>
                    <th class="px-6 py-4 text-center">ผลการอบรม</th>
                    <th class="px-6 py-4 text-right">จัดการ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($enrollments as $enroll)
                    <tr wire:key="row-{{ $enroll->enrollment_id }}" class="hover:bg-gray-50 transition {{ in_array($enroll->enrollment_id, $selected) ? 'bg-blue-50' : '' }}">
                        {{-- 🟢 เพิ่ม Checkbox ในแต่ละแถว --}}
                        <td class="px-6 py-4">
                            <input type="checkbox" value="{{ $enroll->enrollment_id }}" wire:model.live="selected"
                                class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2 cursor-pointer">
                        </td>

                        <td class="px-6 py-4">
                            @php
                                $userInfo = $enroll->user->information;

                                if ($userInfo->firstname || $userInfo->lastname) {
                                    $fullName = trim($userInfo->firstname . ' ' . $userInfo->lastname);
                                } elseif ($userInfo->firstname_en || $userInfo->lastname_en) {
                                    $fullName = trim($userInfo->firstname_en . ' ' . $userInfo->lastname_en);
                                } else {
                                    $fullName = $enroll->username; // fallback เป็น username ถ้าไม่มีชื่อจริง
                                }
                            @endphp
                            <div class="font-bold text-gray-900">{{ $fullName }}</div>
                            <div class="text-xs text-gray-500">{{ $enroll->username }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $enroll->course_attendances_count >= $totalCheckPoints ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $enroll->attendances_count }} / {{ $totalCheckPoints }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($enroll->completion_status == 1)
                                <span class="text-green-600 flex items-center justify-center font-bold">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    ผ่าน
                                </span>
                            @elseif($enroll->completion_status == 2)
                                <span class="text-red-500 flex items-center justify-center font-bold">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                                    ไม่ผ่าน
                                </span>
                            @else
                                <span class="text-gray-400 font-medium">ยังไม่ตัดสินผล</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($enroll->completion_status == 0)
                                <div class="flex justify-end gap-2">
                                    <button wire:click="setStatus({{ $enroll->enrollment_id }}, 1)"
                                        class="text-xs font-bold px-3 py-1.5 rounded-lg border border-green-200 text-green-600 hover:bg-green-50 transition">
                                        ให้ผ่าน
                                    </button>
                                    <button
    wire:click="openFailModal({{ $enroll->enrollment_id }})"
    class="text-xs font-bold px-3 py-1.5 rounded-lg
           border border-red-200 text-red-600 hover:bg-red-50 transition">
    ไม่ผ่าน
</button>
                                </div>
                            @else
                                <button wire:click="setStatus({{ $enroll->enrollment_id }}, 0)"
                                    class="text-xs font-bold px-3 py-1.5 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 transition">
                                    ยกเลิกสถานะ
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-10 text-center text-gray-400">ไม่พบรายชื่อที่ต้องการจัดการ</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $enrollments->links() }}</div>

    @if($showFailModal)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl w-full max-w-md p-6">
        <h3 class="text-lg font-bold mb-3">เหตุผลที่ไม่ให้ผ่าน</h3>

        <textarea
            wire:model.defer="failReason"
            class="w-full border rounded-lg p-3"
            rows="4"
            placeholder="เช่น เช็คชื่อไม่ครบ / ไม่เข้าร่วมกิจกรรม">
        </textarea>

        @error('failReason')
            <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
        @enderror

        <div class="flex justify-end gap-2 mt-4">
            <button
                wire:click="$set('showFailModal', false)"
                class="px-4 py-2 border rounded-lg">
                ยกเลิก
            </button>

            <button
                wire:click="confirmFail"
                class="px-4 py-2 bg-red-600 text-white rounded-lg">
                ยืนยันไม่ผ่าน
            </button>
        </div>
    </div>
</div>
@endif
</div>
