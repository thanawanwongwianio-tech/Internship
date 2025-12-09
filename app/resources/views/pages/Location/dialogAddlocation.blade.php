<div id="addlocation-dg" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 font-sarabun">
    <div id="addlocation-dg-backdrop" class="absolute inset-0 bg-black/40 backdrop-blur-sm"
        data-modal-hide="addlocation-dg"></div>

    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md z-50 overflow-hidden p-6">

        <div class="mb-6 text-center">
            <h3 class="text-xl font-medium text-gray-800">เพิ่มสถานที่</h3>
        </div>

        <form action="{{ route('location.store') }}" method="POST">
            @csrf

            <div class="space-y-4">

                <div class="grid grid-cols-12 gap-4 items-center">
                    <label class="col-span-3 text-right text-gray-700 text-sm">ประเภท :</label>
                    <div class="col-span-9">
                        <select name="location_type"
                            class="w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-blue-500 focus:ring-blue-500 p-2">
                            <option value="">เลือกประเภท</option>
                            <option value="online">online</option>
                            <option value="onsite">onsite</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-4 items-center">
                    <label class="col-span-3 text-right text-gray-700 text-sm">ชื่อห้อง :</label>
                    <div class="col-span-9">
                        <input name="room_name" type="text"
                            class="w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-blue-500 focus:ring-blue-500 p-2">
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-4 items-center">
                    <label class="col-span-3 text-right text-gray-700 text-sm">ชั้น :</label>
                    <div class="col-span-9">
                        <input name="floor" type="text"
                            class="w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-blue-500 focus:ring-blue-500 p-2">
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-4 items-center">
                    <label class="col-span-3 text-right text-gray-700 text-sm">สถานะ :</label>
                    <div class="col-span-9">
                        <label class="inline-flex items-center cursor-pointer">
                            {{-- Default Active for New Creation --}}
                            <input type="checkbox" name="is_active" value="1" class="sr-only peer" checked>
                            <div
                                class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer
                                        peer-checked:after:translate-x-full peer-checked:after:border-white
                                        after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all
                                        peer-checked:bg-emerald-400">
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
    document.addEventListener('click', function(e) {
        const open = e.target.closest('[data-modal-toggle="addlocation-dg"]');
        if (open) {
            document.getElementById('addlocation-dg').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        if (e.target.closest('[data-modal-hide="addlocation-dg"]')) {
            document.getElementById('addlocation-dg').classList.add('hidden');
            document.body.style.overflow = '';
        }
    });
</script>
<script>
    document.addEventListener('keydown', function(e) {
        if (e.key === "Escape") {
            const modal = document.getElementById('addlocation-dg');
            if (!modal.classList.contains('hidden')) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }
    });
</script>
