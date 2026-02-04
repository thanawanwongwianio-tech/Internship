<div>
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        {{-- Search --}}
        <div class="relative w-full md:w-80">
            <input type="text" wire:model.live.debounce.300ms="search" 
                class="bg-white border border-gray-400 text-sm rounded-lg block w-full pl-4 p-2.5" 
                placeholder="ค้นหาชื่อหรือชื่อผู้ใช้...">
        </div>

        {{-- Bulk Action --}}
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
                    <th class="px-6 py-4">ผู้เข้าร่วม</th>
                    <th class="px-6 py-4 text-center">การเช็คชื่อ</th>
                    <th class="px-6 py-4 text-center">คะแนนสอบ</th>
                    <th class="px-6 py-4 text-center">ผลการอบรม</th>
                    <th class="px-6 py-4 text-right">จัดการ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($enrollments as $enroll)
                    <tr wire:key="row-{{ $enroll->enrollment_id }}" class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900">{{ optional($enroll->user->information)->firstname }} {{ optional($enroll->user->information)->lastname }}</div>
                            <div class="text-xs text-gray-500">{{ $enroll->username }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $enroll->course_attendances_count >= $totalCheckPoints ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $enroll->attendances_count }} / {{ $totalCheckPoints }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center font-mono font-bold text-blue-600">
                            {{ $enroll->final_score ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($enroll->completion_status == 1)
                                <span class="text-green-600 flex items-center justify-center font-bold">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    ผ่าน
                                </span>
                            @else
                                <span class="text-gray-400 font-medium">ยังไม่ตัดสินผล</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button wire:click="togglePass({{ $enroll->enrollment_id }})" 
                                class="text-xs font-bold px-3 py-1.5 rounded-lg border {{ $enroll->completion_status == 1 ? 'border-red-200 text-red-600 hover:bg-red-50' : 'border-green-200 text-green-600 hover:bg-green-50' }}">
                                {{ $enroll->completion_status == 1 ? 'ยกเลิกผล' : 'ให้ผ่าน' }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-gray-400">ไม่พบรายชื่อที่ต้องการจัดการ</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $enrollments->links() }}</div>
</div>