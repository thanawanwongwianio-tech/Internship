<div id="add-participant-modal" tabindex="-1" aria-hidden="true" data-modal-backdrop="static"
    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-start pt-10 w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-30 backdrop-blur-sm">

    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow-xl border border-gray-200">
            <div class="flex items-center justify-center p-4 md:p-5 border-b rounded-t relative">
                <h3 class="text-xl font-bold text-gray-900">
                    เพิ่มผู้เข้าอบรม
                </h3>
                <button type="button"
                    class="absolute right-4 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center"
                    data-modal-hide="add-participant-modal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>

            <form action="{{ route('course-session.participants.store', $courseSession->course_session_id) }}"
                method="POST" class="p-4 md:p-5"
                onkeydown="if(event.key === 'Enter' && event.target.type !== 'submit') { event.preventDefault(); return false; }">
                @csrf
                <div class="grid gap-4 mb-4 grid-cols-2">

                    {{-- 1. Dropdown ชื่อ-นามสกุล (Searchable) --}}
                    <div class="col-span-2 relative">
                        <label for="username" class="block mb-2 text-sm font-medium text-gray-900">ชื่อ-นามสกุล</label>

                        <input type="hidden" name="username" id="selected_username" required>

                        <button type="button" id="userDropdownButton" onclick="toggleUserDropdown()"
                            class="flex justify-between items-center w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 p-2.5 text-left">
                            <span id="selected_user_text" class="text-gray-500">ค้นหาและเลือกผู้เข้าอบรม...</span>
                            <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 4 4 4-4" />
                            </svg>
                        </button>

                        <div id="userDropdown"
                            class="hidden z-10 absolute top-full left-0 right-0 mt-1 bg-white rounded-lg shadow-lg border border-gray-200 max-h-60 overflow-hidden flex flex-col">
                            <div class="p-2 border-b border-gray-100">
                                <input type="text" id="input-user-search" onkeyup="filterUsers()"
                                    class="block w-full p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="พิมพ์ชื่อเพื่อค้นหา...">
                            </div>
                            <ul class="flex-1 overflow-y-auto px-1 py-1 text-sm text-gray-700" id="user_list">
                                @foreach($candidates as $candidate)
                                    @php
                                        // ชื่อที่จะแสดง
                                        $fullName = $candidate->username;
                                        if ($candidate->information) {
                                            // 🟢 แก้ไขตรงนี้ ดึง title_name
                                            $titleName = $candidate->information->title->title_name ?? '';
                                            $fullName = $titleName . ' ' . $candidate->information->firstname . ' ' . $candidate->information->lastname;
                                        }

                                        // ดึงเฉพาะชื่อคณะเท่านั้น
                                        $facultyName = '-';
                                        if ($candidate->information && $candidate->information->faculty) {
                                            $facultyName = $candidate->information->faculty->faculty_name;
                                        }
                                    @endphp
                                    <li class="cursor-pointer hover:bg-gray-100 rounded p-2 flex flex-col"
                                        onclick="selectUser('{{ $candidate->username }}', '{{ $fullName }}', '{{ $facultyName }}')">
                                        <span class="font-medium text-gray-900">{{ $fullName }}</span>
                                        <span class="text-xs text-gray-500 hidden">{{ $candidate->username }}</span>
                                    </li>
                                @endforeach
                                @if(count($candidates) === 0)
                                    <li class="p-2 text-gray-500 text-center text-xs">ไม่พบรายชื่อที่ยังไม่ได้ลงทะเบียน</li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    {{-- 2. Dropdown สถานะการลงทะเบียน --}}
                    <div class="col-span-2">
                        <label for="registration_status"
                            class="block mb-2 text-sm font-medium text-gray-900">สถานะการลงทะเบียน</label>
                        <select id="registration_status" name="registration_status"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            <option value="สำเร็จ">ยืนยันแล้ว</option>
                            <option value="รอยืนยัน" selected>รอยืนยัน</option>
                        </select>
                    </div>

                    {{-- 3. ช่องแสดงคณะ (Readonly) --}}
                    <div class="col-span-2">
                        <label for="faculty_display"
                            class="block mb-2 text-sm font-medium text-gray-900">คณะ/หน่วยงาน</label>
                        <input type="text" id="faculty_display"
                            class="bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed"
                            placeholder="แสดงข้อมูลอัตโนมัติ" readonly>
                    </div>
                </div>

                {{-- ปุ่มยืนยัน (สีฟ้า) และ ปุ่มยกเลิก (สีแดง) อยู่ตรงกลาง --}}
                <div class="flex items-center justify-center gap-4 border-t pt-4 mt-6">
                    <button type="submit"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-bold rounded-lg text-sm px-8 py-2.5 text-center shadow-md">
                        ยืนยัน
                    </button>
                    <button type="button" data-modal-hide="add-participant-modal"
                        class="text-white bg-red-500 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-bold rounded-lg text-sm px-8 py-2.5 text-center shadow-md">
                        ยกเลิก
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleUserDropdown() {
        const dropdown = document.getElementById('userDropdown');
        dropdown.classList.toggle('hidden');
    }

    document.addEventListener('click', function (e) {
        const button = document.getElementById('userDropdownButton');
        const dropdown = document.getElementById('userDropdown');
        if (button && dropdown && !button.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    function filterUsers() {
        const input = document.getElementById('input-user-search');
        const filter = input.value.toLowerCase();
        const ul = document.getElementById('user_list');
        const li = ul.getElementsByTagName('li');

        for (let i = 0; i < li.length; i++) {
            const text = li[i].textContent || li[i].innerText;
            if (text.toLowerCase().indexOf(filter) > -1) {
                li[i].style.display = "";
            } else {
                li[i].style.display = "none";
            }
        }
    }

    function selectUser(username, fullName, facultyName) {
        document.getElementById('selected_username').value = username;

        const textSpan = document.getElementById('selected_user_text');
        textSpan.textContent = fullName;
        textSpan.classList.remove('text-gray-500');
        textSpan.classList.add('text-gray-900');

        document.getElementById('userDropdown').classList.add('hidden');

        // แสดงข้อมูลคณะที่รับมา (ถ้าเป็น - ก็แสดง -)
        document.getElementById('faculty_display').value = facultyName;
    }
</script>