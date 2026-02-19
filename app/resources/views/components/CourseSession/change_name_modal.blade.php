<div id="changeNameModal" tabindex="-1" aria-hidden="true"
    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-start pt-10 w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-30 backdrop-blur-sm">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-white border border-gray-200 rounded-lg shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between border-b border-gray-200 pb-4 md:pb-5">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">
                        แก้ไขชื่อ-นามสกุลผู้เข้าร่วม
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
                
                {{-- ซ่อนค่า username และ enrollment_id ไว้ส่งไป Controller --}}
                <input type="hidden" name="username" id="edit_username">
                <input type="hidden" name="enrollment_id" id="edit_enrollment_id">

                <div class="grid gap-4 grid-cols-1 md:grid-cols-2 py-4 md:py-6">
                    <div class="col-span-2 md:col-span-1">
                        <label for="edit_firstname" class="block mb-2 text-sm font-medium text-gray-900">ชื่อ
                            (ภาษาไทย)</label>
                        <input type="text" name="firstname" id="edit_firstname"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label for="edit_lastname" class="block mb-2 text-sm font-medium text-gray-900">นามสกุล
                            (ภาษาไทย)</label>
                        <input type="text" name="lastname" id="edit_lastname"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label for="edit_firstname_en" class="block mb-2 text-sm font-medium text-gray-900">Name
                            (English)</label>
                        <input type="text" name="firstname_en" id="edit_firstname_en"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="e.g. Somchai" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label for="edit_lastname_en" class="block mb-2 text-sm font-medium text-gray-900">Surname
                            (English)</label>
                        <input type="text" name="lastname_en" id="edit_lastname_en"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="e.g. Jaidee" required>
                    </div>
                </div>

                <div class="flex items-center justify-center space-x-4 border-t border-gray-200 pt-4 md:pt-6">
                    <button type="submit"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 hover:bg-blue-800 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        บันทึกการแก้ไข
                    </button>
                    <button data-modal-hide="changeNameModal" type="button"
                        class="text-gray-700 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-300 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10">
                        ยกเลิก
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>