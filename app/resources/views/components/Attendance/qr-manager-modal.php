<div x-show="isOpen" 
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    style="display: none;">

    <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4 overflow-hidden" @click.away="closeModal()">
        
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">QR Code เช็คชื่อ</h3>
            <button @click="closeModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <div class="p-6">
            
            <div x-show="!hasActiveQR" x-transition>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">เลือกครั้งที่เช็คชื่อ</label>
                    <select x-model="form.check_point_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- กรุณาเลือก --</option>
                        {{-- วนลูปสร้าง Option จาก CheckPoints ที่ส่งมาจาก Backend --}}
                        <template x-for="cp in checkPoints" :key="cp.id">
                            <option :value="cp.id" x-text="cp.name"></option>
                        </template>
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">ระยะเวลาเปิดให้เช็ค (นาที)</label>
                    <div class="flex items-center gap-2">
                        <button @click="form.minutes = Math.max(5, form.minutes - 5)" class="p-2 rounded bg-gray-100 hover:bg-gray-200">-</button>
                        <input type="number" x-model="form.minutes" class="w-20 text-center border-gray-300 rounded-lg shadow-sm">
                        <button @click="form.minutes = form.minutes + 5" class="p-2 rounded bg-gray-100 hover:bg-gray-200">+</button>
                        <span class="text-gray-500 text-sm">นาที</span>
                    </div>
                </div>

                <button @click="generateQR()" 
                    :disabled="isLoading"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow transition flex justify-center items-center gap-2">
                    <span x-show="isLoading" class="animate-spin">⏳</span>
                    <span>สร้าง QR Code</span>
                </button>
            </div>

            <div x-show="hasActiveQR" class="text-center" x-transition>
                <div class="bg-blue-50 text-blue-800 px-4 py-2 rounded-lg inline-block mb-4">
                    <span class="font-semibold">กำลังเช็คชื่อ:</span> <span x-text="activeData.checkPointName"></span>
                </div>

                <div class="flex justify-center mb-6">
                    <div class="bg-white p-2 border-2 border-gray-200 rounded-xl" x-html="activeData.qrImage">
                        </div>
                </div>

                <div class="mb-6">
                    <p class="text-gray-500 text-sm mb-1">เหลือเวลาอีก</p>
                    <div class="text-4xl font-mono font-bold" 
                         :class="timerDisplay === 'หมดเวลา' ? 'text-red-500' : 'text-gray-800'" 
                         x-text="timerDisplay">
                    </div>
                </div>

                <div class="flex gap-3">
                    <button @click="closeModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 rounded-lg">
                        ปิดหน้าต่าง (ยังนับต่อ)
                    </button>
                    <button @click="stopSession()" class="flex-1 border border-red-500 text-red-500 hover:bg-red-50 font-medium py-2 rounded-lg">
                        จบ / สร้างใหม่
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>