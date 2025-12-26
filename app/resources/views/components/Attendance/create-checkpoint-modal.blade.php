<div id="create-checkpoint-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 font-sarabun">
    <div id="create-checkpoint-modal-backdrop" class="absolute inset-0 bg-black/40 backdrop-blur-sm"
        data-modal-hide="create-checkpoint-modal"></div>

    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md z-50 overflow-hidden p-6">

        <div class="mb-6 text-center">
            <h3 class="text-xl font-medium text-gray-800">สร้างจุดเช็คชื่อ (Checkpoint)</h3>
        </div>

        <form action="#" method="POST">
            @csrf

            <div class="space-y-4">

                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-4">
                        <label class="text-right text-gray-700 text-base whitespace-nowrap">จํานวนครั้งที่เช็ค:</label>
                    </div>
                    <div class="col-span-8 items-center">
                        <input name="#" type="text"
                            class="rounded-md border-gray-300 shadow-sm text-sm focus:border-blue-500 focus:ring-blue-500 p-2">
                        <span class="ml-2 text-gray-600">
                            ครั้ง
                        </span>
                        <div>
                            <span class="text-xs text-gray-500">* กรอกเป็นตัวเลข เช่น 1, 2, 3 เป็นต้น</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-4 items-center">
                    <label class="col-span-3 text-right text-gray-700 text-sm">เวลาที่อนุญาติให้เช็คต่อครั้ง :</label>
                    <div class="col-span-9">
                        <input name="#" type="text"
                            class="w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-blue-500 focus:ring-blue-500 p-2">
                    </div>
                    <label class="col-span-3 text-right text-gray-700 text-sm">นาที</label>
                </div>

                <div class="grid grid-cols-12 gap-4 items-center">
                    <label class="col-span-3 text-right text-gray-700 text-sm">สถานะ :</label>
                    <div class="col-span-9">
                        <label class="inline-flex items-center cursor-pointer">
                            {{-- Default Active for New Creation --}}
                            <input type="checkbox" name="is_active" value="1" class="sr-only peer" checked>
                            <div
                                class="relative w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-700 
                                                    peer-checked:after:translate-x-[99%] after:content-[''] after:absolute 
                                                    after:top-[2px] after:left-[2px] after:bg-white after:rounded-full 
                                                    after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600">
                            </div>
                        </label>
                    </div>
                </div>

            </div>

            <div class="mt-8 flex justify-center gap-4">
                <button type="submit"
                    class="bg-blue-500 text-white px-8 py-2 rounded-lg hover:bg-blue-600 shadow-sm text-sm font-medium transition-colors">
                    ยืนยัน
                </button>
                <button type="button" data-modal-hide="addlocation-dg"
                    class="bg-red-400 text-white px-8 py-2 rounded-lg hover:bg-red-500 shadow-sm text-sm font-medium transition-colors">
                    ยกเลิก
                </button>
            </div>

        </form>
    </div>
</div>

{{-- Script เดิมของคุณ (ใช้งานได้อยู่แล้ว) --}}
<script>
    document.addEventListener('click', function (e) {
        const open = e.target.closest('[data-modal-toggle="create-checkpoint-modal"]');
        if (open) {
            document.getElementById('create-checkpoint-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        if (e.target.closest('[data-modal-hide="create-checkpoint-modal"]')) {
            document.getElementById('create-checkpoint-modal').classList.add('hidden');
            document.body.style.overflow = '';
        }
    });
</script>
<script>
    document.addEventListener('keydown', function (e) {
        if (e.key === "Escape") {
            const modal = document.getElementById('create-checkpoint-modal');
            if (!modal.classList.contains('hidden')) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }
    });
</script>