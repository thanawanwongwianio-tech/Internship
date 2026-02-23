<div id="changeNameModal" tabindex="-1" aria-hidden="true"
    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-start pt-10 w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-30 backdrop-blur-sm">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-white border border-gray-200 rounded-lg shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between border-b border-gray-200 pb-4 md:pb-5">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">
                        แก้ไขข้อมูลผู้เข้าร่วม
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        หากวุฒิบัตรถูกอนุมัติไปแล้ว ระบบจะทำการออกรหัสวุฒิบัตร (QR Code) ใหม่ให้โดยอัตโนมัติ
                    </p>
                </div>
                <button type="button"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                    data-modal-hide="changeNameModal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>

            {{-- Form Submit --}}
            <form action="{{ route('course-session.update_participant_name') }}" method="POST">
                @csrf
                <input type="hidden" name="username" id="edit_username">
                <input type="hidden" name="enrollment_id" id="edit_enrollment_id">

                <div class="grid gap-4 grid-cols-1 md:grid-cols-2 py-4 md:py-6">
                    
                    {{-- [เพิ่มใหม่] Dropdown คำนำหน้า และ ปุ่มเพิ่ม --}}
                    <div class="col-span-2 flex items-end gap-2 mb-2">
                        <div class="flex-1">
                            <label for="edit_title_id" class="block mb-2 text-sm font-medium text-gray-900">คำนำหน้า (Title)</label>
                            <select name="title_id" id="edit_title_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                                <option value="" disabled selected>เลือกคำนำหน้า...</option>
                                @foreach($titles as $t)
                                    <option value="{{ $t->title_id }}">{{ $t->title_name }} ({{ $t->title_en }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-1/3 md:w-1/4">
                            <button type="button" onclick="openAddTitleModal()" class="w-full text-white bg-green-500 hover:bg-green-600 font-medium rounded-lg text-sm px-3 py-2.5 transition-colors">
                                + เพิ่มคำนำหน้า
                            </button>
                        </div>
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label for="edit_firstname" class="block mb-2 text-sm font-medium text-gray-900">ชื่อ (ภาษาไทย)</label>
                        <input type="text" name="firstname" id="edit_firstname" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label for="edit_lastname" class="block mb-2 text-sm font-medium text-gray-900">นามสกุล (ภาษาไทย)</label>
                        <input type="text" name="lastname" id="edit_lastname" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label for="edit_firstname_en" class="block mb-2 text-sm font-medium text-gray-900">Name (English)</label>
                        <input type="text" name="firstname_en" id="edit_firstname_en" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label for="edit_lastname_en" class="block mb-2 text-sm font-medium text-gray-900">Surname (English)</label>
                        <input type="text" name="lastname_en" id="edit_lastname_en" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                </div>

                <div class="flex items-center justify-center space-x-4 border-t border-gray-200 pt-4 md:pt-6">
                    <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 hover:bg-blue-800 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                        บันทึกการแก้ไข
                    </button>
                    <button data-modal-hide="changeNameModal" type="button" class="text-gray-700 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-300 text-sm font-medium px-5 py-2.5 hover:text-gray-900">
                        ยกเลิก
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="addTitleModal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-[60] justify-center items-center w-full md:inset-0 h-full bg-gray-900 bg-opacity-50 backdrop-blur-sm">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow-lg border border-gray-200">
            <div class="flex items-center justify-between p-4 border-b rounded-t">
                <h3 class="text-lg font-semibold text-gray-900">เพิ่มคำนำหน้าใหม่</h3>
                <button type="button" onclick="closeAddTitleModal()" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" /></svg>
                </button>
            </div>
            
            <div class="p-4 md:p-5 space-y-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">คำนำหน้า (ภาษาไทย) <span class="text-red-500">*</span></label>
                    <input type="text" id="new_title_th" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="เช่น นาย, นางสาว, ดร.">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">คำนำหน้า (English) <span class="text-red-500">*</span></label>
                    <input type="text" id="new_title_en" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="เช่น Mr., Miss, Dr.">
                </div>
                <div id="addTitleError" class="text-sm text-red-500 hidden mt-2">กรุณากรอกข้อมูลให้ครบถ้วน</div>
            </div>
            
            <div class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                <button type="button" onclick="submitNewTitle()" class="text-white bg-green-600 hover:bg-green-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center">บันทึกคำนำหน้า</button>
                <button type="button" onclick="closeAddTitleModal()" class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 bg-white rounded-lg border border-gray-200 hover:bg-gray-100">ยกเลิก</button>
            </div>
        </div>
    </div>
</div>

<script>
    function openAddTitleModal() {
        document.getElementById('new_title_th').value = '';
        document.getElementById('new_title_en').value = '';
        document.getElementById('addTitleError').classList.add('hidden');
        document.getElementById('addTitleModal').classList.remove('hidden');
        document.getElementById('addTitleModal').classList.add('flex');
    }

    function closeAddTitleModal() {
        document.getElementById('addTitleModal').classList.add('hidden');
        document.getElementById('addTitleModal').classList.remove('flex');
    }

    async function submitNewTitle() {
        const titleTh = document.getElementById('new_title_th').value.trim();
        const titleEn = document.getElementById('new_title_en').value.trim();
        const errorMsg = document.getElementById('addTitleError');

        // 1. รีเซ็ตข้อความ Error เป็นค่าเริ่มต้นก่อน
        errorMsg.innerText = 'กรุณากรอกข้อมูลให้ครบถ้วน';
        errorMsg.classList.add('hidden');

        if (!titleTh || !titleEn) {
            errorMsg.classList.remove('hidden');
            return;
        }

        try {
            const response = await fetch("{{ route('course-session.store_title_ajax') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json", // 2. เพิ่มบรรทัดนี้ เพื่อบังคับรับผลลัพธ์เป็น JSON
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    title_name: titleTh,
                    title_en: titleEn
                })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                // เพิ่ม Option ใหม่เข้าไปใน Select
                const selectElement = document.getElementById('edit_title_id');
                const newOption = document.createElement('option');
                newOption.value = data.title.title_id;
                newOption.text = `${data.title.title_name} (${data.title.title_en})`;
                
                selectElement.appendChild(newOption);
                
                // เลือก Option ที่พึ่งสร้างทันที
                selectElement.value = data.title.title_id;

                closeAddTitleModal();
            } else {
                // 3. จัดการกรณี Error หรือ ข้อมูลซ้ำ
                if (data.is_duplicate) {
                    // เอาข้อความจาก Controller มาแสดงเป็นสีแดง ("คำนำหน้านี้มีอยู่ในระบบแล้ว")
                    errorMsg.innerText = data.message; 
                    errorMsg.classList.remove('hidden');
                } else {
                    alert('เกิดข้อผิดพลาด: ' + (data.message || 'ไม่สามารถบันทึกได้'));
                }
            }
        } catch (error) {
            console.error('Error:', error);
            alert('เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์');
        }
    }
    
    document.addEventListener('keyup', function(event) {
        if (event.key === 'Escape') {
            const addTitleModal = document.getElementById('addTitleModal');
            
            // ตรวจสอบว่า Modal เพิ่มคำนำหน้าเปิดอยู่หรือไม่
            if (addTitleModal && !addTitleModal.classList.contains('hidden')) {
                event.preventDefault();  
                event.stopImmediatePropagation(); // [สำคัญมาก] สั่งหยุด Event ทันที ไม่ให้ทะลุไปถึง Flowbite
                closeAddTitleModal();    // ปิดแค่ Modal ย่อย
            }
        }
    }, true);
</script>