<!DOCTYPE html>
<html lang="th">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>กรอกข้อมูลเพิ่มเติม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen relative">

    @include('layouts.header-auth')

    <main class="relative z-10 flex items-start justify-center min-h-screen px-4 pt-24 pb-10">

        <div class="fixed inset-0 z-0">
            <img src="{{ asset('asset/images/login_bg.jpg') }}" alt="Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-white/30 backdrop-blur-[2px]"></div>
        </div>

        <div class="w-full max-w-3xl bg-white/60 backdrop-blur-md rounded-3xl shadow-2xl p-10">

            <div class="text-center space-y-2">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                    กรุณากรอกข้อมูลเพิ่มเติม
                </h1>
            </div>

            <form action="{{ route('auth.google.store') }}" method="POST" class="space-y-4">
                @csrf
                {{-- เช็คว่าได้ข้อมูลอะไรมาบ้าง จาก Google --}}
                {{-- {{ json_encode(session('google_register_data')) }} --}}

                <div>
                    <label class="block text-sm font-medium text-gray-700">อีเมล</label>
                    <input type="text" name="email" value="{{ $googleData['email'] }}" disabled
                        class="mt-1 block w-full bg-gray-200 border border-gray-300 rounded-md shadow-sm p-2 text-gray-500 cursor-not-allowed">
                </div>

                {{-- ชื่อ ไทย --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">ชื่อ</label>
                        <input type="text" name="firstname" value="{{ old('firstname', $googleData['firstname']) }}"
                            {{ $googleData['firstname'] ? 'disabled' : 'required' }}
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-gray-500 {{ $googleData['firstname'] ? 'cursor-not-allowed bg-gray-200' : '' }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">นามสกุล</label>
                        <input type="text" name="lastname" value="{{ old('lastname', $googleData['lastname']) }}" {{ $googleData['lastname'] ? 'disabled' : 'required' }}
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-gray-500 {{ $googleData['lastname'] ? 'cursor-not-allowed bg-gray-200' : '' }}">
                    </div>
                </div>

                {{-- ชื่อ ENG ยังไม่ได้ทำเงื่อนไขเช็คว่า google ส่งมาเป็นชื่อ ไทยหรืออังกฤษ--}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">First Name (English)</label>
                        <input type="text" name="firstname_en"
                            value="{{ old('firstname_en', $googleData['firstname_en']) }}" {{ $googleData['firstname_en'] ? 'disabled' : 'required' }}
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-gray-500 {{ $googleData['firstname_en'] ? 'cursor-not-allowed bg-gray-200' : '' }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Last Name (English)</label>
                        <input type="text" name="lastname_en"
                            value="{{ old('lastname_en', $googleData['lastname_en']) }}" {{ $googleData['lastname_en'] ? 'disabled' : 'required' }}
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-gray-500 {{ $googleData['lastname_en'] ? 'cursor-not-allowed bg-gray-200' : '' }}">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">คำนำหน้า <span
                            class="text-red-500">*</span></label>
                    <select name="title_id" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                        <option value="">เลือกคำนำหน้า</option>
                        @foreach($titles as $title)
                            <option value="{{ $title->title_id }}">{{ $title->title_name }} - {{ $title->title_en }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">เบอร์โทรศัพท์ <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="phone_number" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">หน่วยงาน/สถาบัน <span
                            class="text-gray-500">(ไม่บังคับ)</span></label>
                    <input type="text" name="institute"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">คณะ</label>
                    <select name="faculty_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 {{ !str_ends_with($googleData['email'], '@go.buu.ac.th') ? 'text-gray-500 bg-gray-200 cursor-not-allowed' : '' }}"
                    {{ !str_ends_with($googleData['email'], '@go.buu.ac.th') ? 'disabled' : '' }}>
                        <option value="">เลือกคณะ (ถ้ามี)</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->faculty_id }}">{{ $faculty->faculty_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">ที่อยู่ติดต่อ <span
                            class="text-gray-500">(ไม่บังคับ)</span></label>
                    <textarea name="contact_address" rows="3"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"></textarea>
                </div>

                <div class="flex items-center justify-center gap-4 border-t pt-4 mt-6">
                    <button type="submit"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-bold rounded-lg text-sm px-8 py-2.5 text-center shadow-md">
                        บันทึกข้อมูล
                    </button>

                    <a href="{{ route('login') }}"
                        class="text-white bg-red-500 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-bold rounded-lg text-sm px-8 py-2.5 text-center shadow-md">
                        ยกเลิก
                    </a>

                </div>
            </form>
        </div>
    </main>
</body>

</html>