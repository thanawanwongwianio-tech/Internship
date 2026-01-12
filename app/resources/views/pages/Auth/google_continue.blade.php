<!DOCTYPE html>
<html lang="th">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>กรอกข้อมูลเพิ่มเติม - ระบบลงทะเบียนเข้าร่วมฝึกอบรม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Sarabun', sans-serif; } </style>
</head>
<body class="bg-gray-50 h-screen flex items-center justify-center">

    <div class="w-full max-w-2xl bg-white rounded-xl shadow-lg p-8 m-4">
        
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">กรุณากรอกข้อมูลเพิ่มเติม</h2>
            <p class="text-gray-600 mt-2">ข้อมูลบางส่วนได้รับจาก Google แล้ว กรุณากรอกข้อมูลที่เหลือให้ครบถ้วน</p>
        </div>

        <form action="{{ route('auth.google.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900">อีเมล</label>
                <input type="email" value="{{ $googleData['email'] }}" disabled
                    class="bg-gray-200 border border-gray-300 text-gray-500 text-sm rounded-lg block w-full p-2.5 cursor-not-allowed">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">คำนำหน้า <span class="text-red-500">*</span></label>
                    <select name="title_id" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5">
                        <option value="" selected disabled>เลือกคำนำหน้า</option>
                        @foreach($titles as $title)
                            <option value="{{ $title->title_id }}">{{ $title->title_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">ชื่อ <span class="text-red-500">*</span></label>
                    <input type="text" name="firstname" value="{{ $googleData['firstname'] }}" 
                        @if(!empty($googleData['firstname'])) readonly class="bg-gray-200 border border-gray-300 text-gray-500 text-sm rounded-lg block w-full p-2.5 cursor-not-allowed" 
                        @else class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5" required @endif>
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">นามสกุล <span class="text-red-500">*</span></label>
                    <input type="text" name="lastname" value="{{ $googleData['lastname'] }}" 
                        @if(!empty($googleData['lastname'])) readonly class="bg-gray-200 border border-gray-300 text-gray-500 text-sm rounded-lg block w-full p-2.5 cursor-not-allowed" 
                        @else class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5" required @endif>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">เบอร์โทรศัพท์ <span class="text-red-500">*</span></label>
                    <input type="tel" name="phone_number" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5">
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">หน่วยงาน/สถาบัน <span class="text-red-500">*</span></label>
                    <input type="text" name="institute" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5">
                </div>
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900">คณะ <span class="text-gray-400 text-xs">(ถ้ามี)</span></label>
                <select name="faculty_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5">
                    <option value="" selected>เลือกคณะ (ถ้ามี)</option>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->faculty_id }}">{{ $faculty->faculty_name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900">ที่อยู่ติดต่อ <span class="text-red-500">*</span></label>
                <textarea name="contact_address" rows="3" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-full p-2.5"></textarea>
            </div>

            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('register') }}" class="text-gray-500 hover:text-gray-700 font-medium">ยกเลิก</a>
                <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                    บันทึกข้อมูล
                </button>
            </div>
        </form>
    </div>

</body>
</html>