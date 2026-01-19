<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>กรอกข้อมูลเพิ่มเติม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    </head>
<body class="bg-gray-50 h-screen flex items-center justify-center">

<div class="w-full max-w-2xl bg-white rounded-xl shadow-lg p-8">
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">กรุณากรอกข้อมูลเพิ่มเติม</h2>
        <p class="text-gray-600">เราได้รับข้อมูลเบื้องต้นจาก Google แล้ว</p>
    </div>

    <form action="{{ route('auth.google.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700">อีเมล</label>
            <input type="text" value="{{ $googleData['email'] }}" disabled 
                   class="mt-1 block w-full bg-gray-200 border border-gray-300 rounded-md shadow-sm p-2 text-gray-500 cursor-not-allowed">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">ชื่อ</label>
                <input type="text" value="{{ $googleData['firstname'] }}" disabled 
                       class="mt-1 block w-full bg-gray-200 border border-gray-300 rounded-md shadow-sm p-2 text-gray-500 cursor-not-allowed">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">นามสกุล</label>
                <input type="text" value="{{ $googleData['lastname'] }}" disabled 
                       class="mt-1 block w-full bg-gray-200 border border-gray-300 rounded-md shadow-sm p-2 text-gray-500 cursor-not-allowed">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">คำนำหน้า <span class="text-red-500">*</span></label>
            <select name="title_id" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                <option value="">เลือกคำนำหน้า</option>
                @foreach($titles as $title)
                    <option value="{{ $title->title_id }}">{{ $title->title_name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">เบอร์โทรศัพท์ <span class="text-red-500">*</span></label>
            <input type="text" name="phone_number" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">หน่วยงาน/สถาบัน <span class="text-red-500">*</span></label>
            <input type="text" name="institute" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">คณะ</label>
            <select name="faculty_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                <option value="">เลือกคณะ (ถ้ามี)</option>
                @foreach($faculties as $faculty)
                    <option value="{{ $faculty->faculty_id }}">{{ $faculty->faculty_name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">ที่อยู่ติดต่อ <span class="text-red-500">*</span></label>
            <textarea name="contact_address" rows="3" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"></textarea>
        </div>

        <div class="flex justify-between items-center pt-4">
            <a href="{{ route('login') }}" class="text-gray-500 hover:text-gray-700">ยกเลิก</a>
            
            <button type="submit" class="bg-yellow-400 text-gray-900 font-bold py-2 px-6 rounded-lg shadow hover:bg-yellow-500">
                บันทึกข้อมูล
            </button>
        </div>
    </form>
</div>

</body>
</html>