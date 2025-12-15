<!-- Modal toggle -->
<!-- <button data-modal-target="location-modal" data-modal-toggle="location-modal" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none" type="button">
  Toggle modal
</button> -->

<!-- Main modal -->
<div id="select-location-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-start pt-16 w-full md:inset-0 h-full">
    <div class="relative p-4 w-full max-w-4xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
            <!-- Modal header -->
            <div class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                <h3 class="text-lg font-medium text-heading">
                    เลือกสถานที่จัดการอบรม
                </h3>
                <button type="button" class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center" data-modal-hide="select-location-modal">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="flex flex-col md:flex-row md:space-x-6 space-y-4 md:space-y-0 mt-4 md:mt-6">
                <div class="flex-2 border border-default rounded-base p-4 md:p-6">
                    <form action="#">
                        <div class="grid gap-4 grid-cols-2 py-4 md:py-6">
                            <div class="col-span-2">
                                <label for="location_type" class="block mb-2.5 text-sm font-medium text-heading">ประเภท</label>
                                <select id="location_type" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand px-3 py-2.5 shadow-xs placeholder:text-body">
                                    <option selected="">เลือกประเภท</option>
                                    <option value="online">ออนไลน์</option>
                                    <option value="onsite">ออนไซต์</option>
                                </select>
                            </div>
                            <div class="col-span-2">
                                <label for="category" class="block mb-2.5 text-sm font-medium text-heading">สถานที่</label>
                                <select id="category" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand px-3 py-2.5 shadow-xs placeholder:text-body">
                                    <option selected="">เลือกสถานที่</option>
                                    <option value="">BUU LMS</option>
                                </select>
                            </div>
                            <div class="col-span-2">
                                <label for="start_date" class="block mb-2.5 text-sm font-medium text-heading">วันที่เริ่มต้น</label>
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                                            </svg>
                                        </div>
                                        <input type="datetime-local" name="start_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-base focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="เลือกวันที่">
                                    </div>
                            </div>
                            <div class="col-span-2">
                                <label for="end_date" class="block mb-2.5 text-sm font-medium text-heading">วันที่สิ้นสุด</label>
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                                            </svg>
                                        </div>
                                        <input type="datetime-local" name="end_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-base focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="เลือกวันที่">
                                    </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4 border-t border-default pt-4 md:pt-6">
                            <button type="submit" class="inline-flex items-center text-white bg-blue-500 hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                ยืนยัน
                            </button>
                            <button data-modal-hide="select-location-modal" type="button" class="text-white bg-red-500 box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">ยกเลิก</button>
                        </div>
                    </form>
                </div>
                <div class="flex-1 border border-default rounded-base p-4 md:p-6">
                    <div class="mb-4">
                        <h4 class="text-base font-semibold text-heading">ตารางการใช้ห้อง</h4>
                        <p class="text-sm text-body">ห้อง:</p>
                    </div>
                    <div>
                    <table class="pt-2 w-full text-sm text-left border border-default">
                        <thead class="bg-neutral-secondary-soft">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">วันที่</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">ถึงวันที่</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- <tr class="bg-white">
                                <td class="px-6 py-4 whitespace-nowrap"></td>
                                <td class="px-6 py-4 whitespace-nowrap"></td>
                            </tr> -->
                            <tr class="bg-white">
                                <td colspan="2" class="px-6 py-4 whitespace-nowrap text-center text-body">ไม่มีข้อมูลการใช้ห้อง</td>
                            </tr>
                        </tbody>
                    </table>
                    <div>
                </div>
            </div>
        </div>
    </div>
</div> 
