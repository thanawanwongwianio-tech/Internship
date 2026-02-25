<div id="addTitleModal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-[60] justify-center items-center w-full md:inset-0 h-full bg-gray-900 bg-opacity-50 backdrop-blur-sm">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow-lg border border-gray-200">
            <div class="flex items-center justify-between p-4 border-b rounded-t bg-gray-50">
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
            
            <div class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b bg-gray-50">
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

    document.addEventListener('keyup', function(event) {
        if (event.key === 'Escape') {
            const addTitleModal = document.getElementById('addTitleModal');
            if (addTitleModal && !addTitleModal.classList.contains('hidden')) {
                event.preventDefault();  
                event.stopImmediatePropagation();
                closeAddTitleModal();
            }
        }
    }, true);

    async function submitNewTitle() {
        const titleTh = document.getElementById('new_title_th').value.trim();
        const titleEn = document.getElementById('new_title_en').value.trim();
        const errorMsg = document.getElementById('addTitleError');

        errorMsg.innerText = 'กรุณากรอกข้อมูลให้ครบถ้วน';
        errorMsg.classList.add('hidden');

        if (!titleTh || !titleEn) {
            errorMsg.classList.remove('hidden');
            return;
        }

        try {
            // เราสามารถเรียกใช้ Route เดิมที่สร้างไว้ก่อนหน้านี้ได้เลย
            const response = await fetch("{{ route('course-session.store_title_ajax') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    title_name: titleTh,
                    title_en: titleEn
                })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                // แก้ไขตรงนี้ให้ตรงกับ ID ของ Dropdown ในหน้า Edit User
                const selectElement = document.getElementById('title_id');
                const newOption = document.createElement('option');
                newOption.value = data.title.title_id;
                newOption.text = `${data.title.title_name} - ${data.title.title_en}`;
                
                selectElement.appendChild(newOption);
                selectElement.value = data.title.title_id;

                closeAddTitleModal();
            } else {
                if (data.is_duplicate) {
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
</script>