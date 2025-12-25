{{-- ส่วนคอนเทนเนอร์หลักของ Modal --}}
{{-- id="confirm-delete-modal": ชื่ออ้างอิงของ Modal นี้ เพื่อให้ปุ่มอื่นเรียกเปิดได้ --}}
{{-- z-50: ให้ลอยอยู่เหนือทุกอย่าง (Layer สูงสุด) --}}
{{-- hidden: ซ่อนไว้ก่อน จนกว่าจะถูกเรียก --}}
<div id="confirm-delete-modal" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-50 backdrop-blur-sm">
    
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white border border-gray-200 rounded-lg shadow-sm p-4 md:p-6">
            
            {{-- ปุ่มกากบาท (X) มุมขวาบน --}}
            {{-- data-modal-hide="confirm-delete-modal": กดแล้วสั่งปิด Modal ตัวนี้ --}}
            <button type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="confirm-delete-modal">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Close modal</span>
            </button>

            <div class="p-4 md:p-5 text-center">
                {{-- ไอคอนตกใจตรงกลาง --}}
                <svg class="mx-auto mb-4 text-gray-400 w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                
                <h3 class="mb-5 text-lg font-normal text-gray-500">ต้องการยกเลิกการลงทะเบียนใช่หรือไม่?</h3>
                
                <div class="flex items-center justify-center gap-4">
                    <button id="confirm-cancel-btn" data-modal-hide="confirm-delete-modal" type="button" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-bold rounded-lg text-sm px-8 py-2.5 text-center shadow-md">
                        ใช่
                    </button>
                    
                    <button data-modal-hide="confirm-delete-modal" type="button" class="text-white bg-red-500 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-bold rounded-lg text-sm px-8 py-2.5 text-center shadow-md">
                        ไม่
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>