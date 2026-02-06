<div id="confirmName" tabindex="-1" aria-hidden="true"
    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-start pt-10 w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-30 backdrop-blur-sm">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-white border border-gray-200 rounded-lg shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between border-b border-gray-200 pb-4 md:pb-5">
                <h3 class="text-lg font-medium text-gray-900">
                    ตรวจสอบและยืนยันข้อมูลวุฒิบัตร
                </h3>
                <button type="button"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                    data-modal-hide="confirmName">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>

            {{-- Form Submit --}}
            <form id="certificateForm" action="" method="POST" target="_blank" onsubmit="closeModalAfterSubmit()">
                @csrf

                <div class="grid gap-4 grid-cols-1 md:grid-cols-2 py-4 md:py-6">
                    <div class="col-span-2 md:col-span-1">
                        <label for="modal_firstname" class="block mb-2 text-sm font-medium text-gray-900">ชื่อ
                            (ภาษาไทย)</label>
                        <input type="text" name="firstname" id="modal_firstname"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label for="modal_lastname" class="block mb-2 text-sm font-medium text-gray-900">นามสกุล
                            (ภาษาไทย)</label>
                        <input type="text" name="lastname" id="modal_lastname"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label for="modal_firstname_en" class="block mb-2 text-sm font-medium text-gray-900">Name
                            (English)</label>
                        <input type="text" name="firstname_en" id="modal_firstname_en"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="e.g. Somchai" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label for="modal_lastname_en" class="block mb-2 text-sm font-medium text-gray-900">Surname
                            (English)</label>
                        <input type="text" name="lastname_en" id="modal_lastname_en"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="e.g. Jaidee" required>
                    </div>
                </div>

                <div class="flex items-center justify-center space-x-4 border-t border-gray-200 pt-4 md:pt-6">
                    <button type="submit"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 hover:bg-blue-800 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                        <svg class="w-4 h-4 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 16v1a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-1m-4-4-4 4m0 0-4-4m4 4V4" />
                        </svg>
                        ยืนยันและดาวน์โหลด
                    </button>
                    <button data-modal-hide="confirmName" type="button"
                        class="text-white bg-red-500 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10">
                        ยกเลิก
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // ฟังก์ชันเปิด Modal และใส่ข้อมูล (ถูกเรียกจากปุ่มในตาราง)
    function openCertificateModal(url, fname, lname, fnameEn, lnameEn) {
        // 1. ตั้งค่า Action URL
        const form = document.getElementById('certificateForm');
        if (form) form.action = url;

        // 2. ใส่ข้อมูลลง Input
        if (document.getElementById('modal_firstname')) document.getElementById('modal_firstname').value = fname;
        if (document.getElementById('modal_lastname')) document.getElementById('modal_lastname').value = lname;
        if (document.getElementById('modal_firstname_en')) document.getElementById('modal_firstname_en').value = fnameEn;
        if (document.getElementById('modal_lastname_en')) document.getElementById('modal_lastname_en').value = lnameEn;

        // 3. สั่งเปิด Modal
        const modalElement = document.getElementById('confirmName');
        if (modalElement) {
            modalElement.classList.remove('hidden');
            modalElement.classList.add('flex'); // เพิ่ม flex เพื่อจัดกึ่งกลาง
        }
    }

    // ฟังก์ชันทำงานหลังกด Submit
    function closeModalAfterSubmit() {
        // รอ 1.5 วินาที ให้ PDF เปิด Tab ใหม่เสร็จก่อน
        setTimeout(() => {
            // รีเฟรชหน้าเว็บปัจจุบัน (Modal จะหายไปเอง และปุ่มสถานะจะอัปเดต)
            window.location.reload();
        }, 1500);
    }

    // Event Listener สำหรับปุ่มปิด (X และ ยกเลิก)
    document.addEventListener('DOMContentLoaded', function () {
        const closeBtns = document.querySelectorAll('[data-modal-hide="confirmName"]');
        closeBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const modalElement = document.getElementById('confirmName');
                if (modalElement) {
                    modalElement.classList.add('hidden');
                    modalElement.classList.remove('flex');
                }
            });
        });
    });
</script>