<!-- Modal toggle -->
<!-- <button data-modal-target="location-modal" data-modal-toggle="location-modal" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none" type="button">
  Toggle modal
</button> -->
<script>
    // 1. กรองสถานที่ตามประเภท (Online/Onsite)
    async function filterLocationsByType() {
        const type = document.getElementById('location_type_select').value;
        const locationSelect = document.getElementById('location_select');
        
        // ล้างค่าเดิม
        locationSelect.innerHTML = '<option value="">กำลังโหลด...</option>';
        document.getElementById('schedule_table_body').innerHTML = '<tr><td colspan="2" class="text-center py-4">กรุณาเลือกสถานที่</td></tr>';

        if (!type) {
            locationSelect.innerHTML = '<option value="">กรุณาเลือกประเภท</option>';
            return;
        }

        try {
            const response = await fetch(`/course-session/location/type/${type}`);
            const locations = await response.json();

            let html = '<option value="">เลือกสถานที่</option>';
            locations.forEach(loc => {
                if (type === 'online' || loc.floor === null) {
                    html += `<option value="${loc.location_id}">${loc.room_name}</option>`;
                    return;
                } else {
                    html += `<option value="${loc.location_id}">${loc.room_name} (ชั้น ${loc.floor})</option>`;
                }
            });
            locationSelect.innerHTML = html;
        } catch (error) {
            console.error('Error fetching locations:', error);
        }
    }

    // 2. ดึงตารางการใช้ห้องมาแสดง
    async function loadRoomSchedule() {
        const locationId = document.getElementById('location_select').value;
        const tableBody = document.getElementById('schedule_table_body');
        const displayRoom = document.getElementById('display_room_name');
        
        if (!locationId) return;

        // แสดงชื่อห้องที่กำลังโหลด
        const selectedText = document.getElementById('location_select').options[document.getElementById('location_select').selectedIndex].text;
        displayRoom.innerText = selectedText;
        tableBody.innerHTML = '<tr><td colspan="2" class="text-center py-4">กำลังดึงข้อมูลการใช้งาน...</td></tr>';

        try {
            const response = await fetch(`/course-session/location/schedule/${locationId}`);
            const sessions = await response.json();

            if (sessions.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="2" class="text-center py-4 text-green-600 font-medium">สถานที่ว่าง (ไม่มีการใช้งานในช่วงนี้)</td></tr>';
                return;
            }

            let html = '';
            sessions.forEach(ss => {
                html += `
                    <tr class="border-b border-default">
                        <td class="px-3 py-2 text-xs text-gray-700">${ss.start}</td>
                        <td class="px-3 py-2 text-xs text-gray-700">${ss.end}</td>
                    </tr>
                `;
            });
            tableBody.innerHTML = html;
        } catch (error) {
            tableBody.innerHTML = '<tr><td colspan="2" class="text-center py-4 text-red-500">เกิดข้อผิดพลาดในการโหลดข้อมูล</td></tr>';
        }
    }

    // 3. ยืนยันการเลือกและส่งค่ากลับหน้าหลัก
    function confirmLocation() {
        // ดึงค่าจาก Modal
        const locationId = document.getElementById('location_select').value;
        const locationName = document.getElementById('location_select').options[document.getElementById('location_select').selectedIndex].text;
        const startDate = document.getElementById('modal_start_date').value;
        const endDate = document.getElementById('modal_end_date').value;

        // ตรวจสอบความถูกต้องเบื้องต้น
        if (!locationId || !startDate || !endDate) {
            alert('กรุณากรอกข้อมูลให้ครบถ้วน (สถานที่ และวันที่)');
            return;
        }

        // ส่งค่าไปยัง Input ในฟอร์มหลัก (ต้องแน่ใจว่าฟอร์มหลักมี id เหล่านี้)
        // สมมติว่าหน้าหลักมี input ชื่อ location_id, session_start, session_end
        if (document.getElementById('main_location_id')) {
            document.getElementById('main_location_id').value = locationId;
            document.getElementById('display_selected_location').innerText = locationName; // แสดงชื่อที่เลือกในหน้าหลัก
        }
        
        if (document.getElementById('main_start_date')) {
            document.getElementById('main_start_date').value = startDate;
        }
        
        if (document.getElementById('main_end_date')) {
            document.getElementById('main_end_date').value = endDate;
        }

        // ปิด Modal (ใช้คำสั่งของ Flowbite)
        const modal = document.getElementById('select-location-modal');
        // ถ้าใช้ Flowbite data-modal-hide จะทำงานให้อยู่แล้ว แต่เราสั่งผ่าน JS ได้ถ้าจำเป็น
        // alert('บันทึกข้อมูลสถานที่เรียบร้อย');
        // document.querySelector('[data-modal-hide="select-location-modal"]').click();
        closeSelectLocationModal(); // ปิด modal และล้างค่า
    }

    // ฟังก์ชันล้างค่า
    function clearModal() {
        // ล้างฟอร์มฝั่งซ้าย
        document.getElementById('locationModalForm').reset();
        document.getElementById('location_select').innerHTML = '<option value="">เลือกสถานที่</option>';
        
        // ล้างตารางฝั่งขวา
        document.getElementById('display_room_name').innerText = "-";
        document.getElementById('schedule_table_body').innerHTML = `
            <tr>
                <td colspan="2" class="px-4 py-8 text-center text-gray-500">กรุณาเลือกสถานที่เพื่อดูตาราง</td>
            </tr>
        `;
    }

    // function ปิด modal
    function closeSelectLocationModal() {
        // ล้างค่าเมื่อปิด modal
        clearModal();
        const modal = document.getElementById('select-location-modal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = ''; // คืนค่าให้หน้าเว็บกลับมาเลื่อนขึ้นลงได้ตามปกติ
        }
    }
</script>

<!-- Main modal -->
<div id="select-location-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeSelectLocationModal()"></div>
    <div class="relative p-4 w-full max-w-4xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
            <!-- Modal header -->
            <div class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                <h3 class="text-lg font-medium text-heading">
                    เลือกสถานที่จัดการอบรม
                </h3>
                <button type="button" class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center" onclick="closeSelectLocationModal()">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 mt-4 md:mt-6">
                <div class="col-span-1 border border-default rounded-base p-4 md:p-6 bg-white">
                    <form id="locationModalForm">
                        <div class="grid gap-4 grid-cols-2 py-4 md:py-6">
                            <div class="col-span-2">
                                <label for="location_type_select" class="block mb-2.5 text-sm font-medium text-heading">ประเภท</label>
                                <select id="location_type_select" onchange="filterLocationsByType()" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand px-3 py-2.5 shadow-xs placeholder:text-body">
                                    <option selected="">เลือกประเภท</option>
                                    <option value="online">ออนไลน์</option>
                                    <option value="onsite">ออนไซต์</option>
                                </select>
                            </div>
                            <div class="col-span-2">
                                <label for="location_select" class="block mb-2.5 text-sm font-medium text-heading">สถานที่</label>
                                <select id="location_select" onchange="loadRoomSchedule()" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand px-3 py-2.5 shadow-xs placeholder:text-body">
                                    <option selected="">เลือกสถานที่</option>
                                    @foreach ($locations as $location)
                                        {{-- ใช้ location_id เป็น value และ room_name เป็นข้อความที่แสดง --}}
                                        <option value="{{ $location->location_id }}" data-room="{{ $location->room_name }}">
                                            {{ $location->room_name }}
                                        </option>
                                    @endforeach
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
                                        <input type="datetime-local" name="start_date" id="modal_start_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-base focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="เลือกวันที่">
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
                                        <input type="datetime-local" name="end_date" id="modal_end_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-base focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5" placeholder="เลือกวันที่">
                                    </div>
                            </div>
                        </div>
                        <div class="flex justify-center space-x-4 border-t border-default pt-4 md:pt-6">
                            <button type="button" onclick="confirmLocation()" class="inline-flex items-center text-white bg-blue-500 hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                ยืนยัน
                            </button>
                            <button onclick="closeSelectLocationModal()" type="button" class="text-white bg-red-500 box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">ยกเลิก</button>
                        </div>
                    </form>
                </div>
                <div class="col-span-1 border border-default rounded-base p-4 md:p-6 bg-white flex flex-col">
                    <div class="mb-4">
                        <h4 class="text-lg font-semibold text-heading">ตารางการใช้สถานที่</h4>
                        <p class="text-md text-body">สถานที่: <span id="display_room_name" class="font-bold">-</span></p>
                        <p class="text-sm text-body"><span class="text-red-500 ms-1">*</span> ตารางนี้แสดงช่วงเวลาในการใช้สถานที่ของการอบรมอื่นๆ</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="pt-2 w-full text-sm text-left border border-default">
                            <thead class="bg-neutral-secondary-soft">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">วันที่</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">ถึงวันที่</th>
                                </tr>
                            </thead>
                            <tbody id="schedule_table_body">
                                <tr>
                                    <td colspan="2" class="px-6 py-4 text-center text-body">กรุณาเลือกสถานที่เพื่อดูตาราง</td>
                                </tr>
                            </tbody>
                        </table>
                    <div>
                </div>
            </div>
        </div>
    </div>
</div> 
