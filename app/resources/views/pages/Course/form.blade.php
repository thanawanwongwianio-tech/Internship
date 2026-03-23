@extends('layouts.main')

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <a href="#" class="text-gray-400">การจัดการ / </a>
        <a href="{{ route('course.index') }}" class="text-gray-400">หลักสูตรอบรม / </a>
        <a href="#" class="text-white">{{ $course ? 'แก้ไขหลักสูตรอบรม' : 'เพิ่มหลักสูตรอบรม' }}</a>
    </div>
</div>

<div class="p-4">
    <div class="p-6 border border-gray-200 rounded-lg bg-white shadow-sm">
        <div class="flex items-center gap-4 mb-6">
            <h2 class="text-xl font-bold text-gray-900">{{ $course ? 'แก้ไขหลักสูตรอบรม' : 'เพิ่มหลักสูตรอบรม' }}</h2>
        </div>
        <form
            action="{{ $course 
                ? route('course.update', $course->course_id) 
                : route('course.store') 
            }}"
            method="POST">
            @csrf
            @if ($course)
            @method('PUT')
            @endif
            <div class="mb-6">
                <label for="course_name_th" class="block mb-2 text-sm font-medium text-gray-900"><span class="text-red-500">*</span>ชื่อหลักสูตรอบรม (ภาษาไทย)</label>
                <input type="text" id="course_name_th" name="course_name_th" placeholder="กรอกชื่อหลักสูตรอบรม (ภาษาไทย)" value="{{ old('course_name_th', $course->course_name_th ?? '') }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
            </div>
            <div class="mb-6">
                <label for="course_name_en" class="block mb-2 text-sm font-medium text-gray-900"><span class="text-red-500">*</span>ชื่อหลักสูตรอบรม (ภาษาอังกฤษ)</label>
                <input type="text" id="course_name_en" name="course_name_en" placeholder="กรอกชื่อหลักสูตรอบรม (ภาษาอังกฤษ)" value="{{ old('course_name_en', $course->course_name_en ?? '') }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
            </div>
            <div class="mb-6">
                <label for="description" class="block mb-2 text-sm font-medium text-gray-900">รายละเอียดหลักสูตรอบรม (ภาษาไทย)</label>
                <textarea id="description" name="description" placeholder="กรอกรายละเอียดหลักสูตรอบรม"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">{{ old('description', $course->description ?? '') }}</textarea>
            </div>
            <div class="mb-6">
                <label for="language" class="block mb-2 text-sm font-medium text-gray-900">ภาษาหลักสูตร</label>
                <select id="language" name="language"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block md:w-1/4 w-full p-2.5">
                    <option value="th" {{ old('language', $course->language ?? '') == 'th' ? 'selected' : '' }}>ภาษาไทย</option>
                    <option value="en" {{ old('language', $course->language ?? '') == 'en' ? 'selected' : '' }}>ภาษาอังกฤษ</option>
                </select>
            </div> 
            <div class="mb-6">
                @php
                // 1. กำหนดสถานะเริ่มต้น:
                // - ถ้ามี old('status') ใช้ค่าจาก old
                // - ถ้ามี $course ใช้ค่าจาก $course->status
                // - ถ้าเป็นโหมดเพิ่ม ให้ค่าเริ่มต้นเป็น 1 (เปิดใช้งาน)
                $statusChecked = old('status', $course->status ?? 1);

                // 2. กำหนดค่า value ให้เป็น 1 เสมอ (สำหรับเมื่อถูกเลือก)
                // *Note: ถ้าเป็น mode edit เราควรใช้ค่าจาก model ในการกำหนดสถานะ 'checked' เท่านั้น*
                @endphp
                <label for="status" class="inline-flex items-center me-5 cursor-pointer">
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox" value="1" id="status" name="status" class="sr-only peer" {{ $statusChecked ? 'checked' : '' }}>
                    <div class="relative w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-700 
                                peer-checked:after:translate-x-[100%] after:content-[''] after:absolute 
                                after:top-[2px] after:left-[2px] after:bg-white after:rounded-full 
                                after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600"></div>
                    <span id="status-text" class="select-none ms-3 text-sm font-medium text-heading">เปิดใช้งาน</span>
                </label>
            </div>
            <div class="text-sm text-gray-600">
                <label>หมายเหตุ: </label>
                <ul class="list-disc ps-5 text-sm text-gray-600">
                    <li>ช่องที่มีเครื่องหมาย <span class="text-red-500">*</span> จำเป็นต้องกรอก</li>
                </ul>
            </div>
            <div class="flex items-center pt-4 gap-4">
                <button type="submit"
                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">ยืนยัน</button>
                <button type="button" onclick="window.location='{{ route('course.index') }}'"
                    class="text-gray-900 bg-white border border-gray-200 hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center">ยกเลิก</button>
            </div>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. อ้างอิงถึง element
        const statusCheckbox = document.getElementById('status');
        const statusText = document.getElementById('status-text');

        // 2. ฟังก์ชันสำหรับอัปเดตข้อความ
        function updateStatusText() {
            if (statusCheckbox.checked) {
                // ถ้า checkbox ถูกเลือก (Checked) -> แสดง "เปิดใช้งาน"
                statusText.textContent = 'เปิดใช้งาน';
            } else {
                // ถ้า checkbox ไม่ถูกเลือก (Unchecked) -> แสดง "ปิดใช้งาน"
                statusText.textContent = 'ปิดใช้งาน';
            }
        }

        // 3. เพิ่ม Event Listener เพื่อดักจับการเปลี่ยนแปลงสถานะ
        statusCheckbox.addEventListener('change', updateStatusText);

        // 4. เรียกใช้ฟังก์ชันหนึ่งครั้งเมื่อโหลดหน้า เพื่อให้แน่ใจว่าข้อความถูกต้องตามสถานะเริ่มต้น (checked)
        updateStatusText();
    });
</script>
@endsection