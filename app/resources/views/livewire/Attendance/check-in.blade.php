
<div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden relative">
        
        {{-- Header สีตามสถานะ --}}
        <div class="h-32 flex items-center justify-center 
            {{ $status === 'ready' || $status === 'success' ? 'bg-blue-600' : 'bg-red-500' }}">
            
            @if($status === 'ready')
                <svg class="w-16 h-16 text-white animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            @elseif($status === 'success')
                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            @else
                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            @endif
        </div>

        <div class="p-6 text-center -mt-10 relative">
            
            {{-- รายละเอียดการเช็คชื่อ (แสดงเมื่อ Ready หรือ Success) --}}
            @if($checkPoint)
                <div class="bg-white rounded-xl shadow-sm border p-4 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-1">
                        {{ $checkPoint->courseSession->course->course_name_th ?? 'ไม่ระบุชื่อคอร์ส' }}
                    </h2>
                    <p class="text-gray-500 text-sm mb-3">
                        {{ $checkPoint->courseSession->session_name }}
                    </p>
                    <div class="flex justify-center gap-4 text-sm border-t pt-3">
                        <div>
                            <span class="block text-gray-400 text-xs">จุดเช็คชื่อที่</span>
                            <span class="font-bold text-blue-600 text-lg">{{ $checkPoint->sequence_number }}</span>
                        </div>
                        <div>
                            <span class="block text-gray-400 text-xs">เวลาปัจจุบัน</span>
                            <span class="font-bold text-gray-700 text-lg">{{ now()->format('H:i') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ข้อความสถานะ --}}
            @if($status === 'ready')
                <p class="text-gray-600 mb-6">กดปุ่มด้านล่างเพื่อยืนยันการเช็คชื่อ</p>
                <button wire:click="confirmCheckIn" wire:loading.attr="disabled"
                    class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg transform transition active:scale-95 flex justify-center items-center gap-2">
                    <span wire:loading.remove>ยืนยันเช็คชื่อ</span>
                    <span wire:loading>กำลังบันทึก...</span>
                </button>

            @elseif($status === 'success')
                <h3 class="text-2xl font-bold text-green-600 mb-2">เช็คชื่อสำเร็จ!</h3>
                <p class="text-gray-500 mb-6">{{ $message }}</p>
                <a href="{{ route('home') }}" class="block w-full py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200">
                    กลับสู่หน้าหลัก
                </a>

            @else
                {{-- กรณี Error (ไม่ผ่านสิทธิ์ / หมดเวลา) --}}
                <h3 class="text-xl font-bold text-red-500 mb-2">เกิดข้อผิดพลาด</h3>
                <p class="text-gray-600 mb-6">{{ $message }}</p>
                <a href="{{ route('home') }}" class="block w-full py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200">
                    กลับสู่หน้าหลัก
                </a>
            @endif

        </div>
    </div>
</div>