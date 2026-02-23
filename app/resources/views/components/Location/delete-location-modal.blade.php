<!-- <button data-modal-target="popup-modal" data-modal-toggle="popup-modal" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none" type="button">
Toggle modal
</button> -->

<div id="delete-location-modal" tabindex="-1"
    class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full">

    <div class="absolute inset-0 bg-white/10 backdrop-blur-sm" onclick="closeDeleteLocationModal()"></div>

    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
            <button type="button"
                class="absolute top-3 end-2.5 text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center"
                onclick="closeDeleteLocationModal()">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18 17.94 6M18 18 6.06 6" />
                </svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="p-4 md:p-5 text-center">
                <svg class="mx-auto mb-4 text-fg-disabled w-12 h-12" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 13V8m0 8h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <h3 class="mb-6 text-body">คุณแน่ใจหรือไม่ว่าต้องการลบสถานที่นี้?</h3>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')

                    <div class="flex items-center space-x-4 justify-center">
                        <button type="submit"
                            class="text-white bg-blue-500 box-border border border-default-medium hover:bg-blue-600 hover:text-white focus:ring-4 focus:ring-blue-300 shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none transition">
                            ใช่, ฉันแน่ใจ
                        </button>
                        <button onclick="closeDeleteLocationModal()" type="button"
                            class="text-white bg-red-500 box-border border border-default-medium hover:bg-red-600 hover:text-white focus:ring-4 focus:ring-red-300 shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none transition">
                            ไม่, ยกเลิก
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function closeDeleteLocationModal() {
        const modal = document.getElementById('delete-location-modal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = ''; // คืนค่าให้หน้าเว็บกลับมาเลื่อนขึ้นลงได้ตามปกติ
        }
    }
</script>