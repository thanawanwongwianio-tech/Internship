@extends('layouts.main')

@section('content')
    <div id="content-header"
        class="fixed top-16 left-4 lg:left-64 right-0 z-30 bg-gray-900 px-4 py-2 shadow-md transition-all duration-300 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-gray-400">{{ __('manages.manage') }} / </span>
            <a href="{{ route('user_manage') }}"
                class="text-gray-400 hover:text-white transition">{{ __('manages.manageuserandrole') }} / </a>
            <span class="text-white">{{ __('manages.addinfo') }}</span>
        </div>
    </div>

    <div class="mt-20 px-4 lg:px-6 pb-2 h-[calc(100vh-120px)] flex flex-col">

        <div class="flex items-end pl-1 relative z-10 space-x-1 shrink-0">
            <div
                class="flex items-center gap-2 bg-gray-300 text-gray-600 text-sm font-medium px-6 py-2 rounded-t-lg shadow-inner border-t border-l border-r border-gray-300 cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                ข้อมูลผู้ใช้งาน (บันทึกแล้ว)
            </div>

            <div
                class="flex items-center gap-2 bg-white text-yellow-600 text-sm font-bold px-6 py-2 rounded-t-lg shadow-sm border-t border-l border-r border-gray-200 relative -mb-px z-20 cursor-default">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2">
                    </path>
                </svg>
                ข้อมูลส่วนตัว
            </div>
        </div>

        <div class="bg-white shadow-sm p-8 border border-gray-200 relative">
            <form action="{{ route('user.store_info', ['username' => $user->username]) }}" method="POST"
                class="h-full flex flex-col">
                @csrf

                @if (session('success'))
                    <div class="p-3 mb-4 text-green-700 bg-green-100 rounded-lg">{{ session('success') }}</div>
                @endif

                <div class="space-y-4 max-w-5xl mx-auto w-full flex-1">

                    <div class="flex flex-col w-full space-y-4">
                        <div class="w-full">
                            <h3 class="text-base font-bold text-gray-800 mb-2 w-full text-left">ข้อมูลส่วนตัว
                                ({{ $user->username }})</h3>

                            <div class="mb-4">
                                <div
                                    class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row w-full md:w-1/2">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="title" class="font-bold text-gray-600 text-sm pl-2">คำนำหน้า
                                            :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <select id="title_id" name="title_id"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 w-full p-2"
                                            required>
                                            <option selected disabled>เลือกคำนำหน้า</option>
                                            {{-- 🟢 วนลูปจากตัวแปร $titles --}}
                                            @foreach ($titles as $title)
                                                <option value="{{ $title->title_id }}">{{ $title->title_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center border-r border-gray-200">
                                        <label for="firstname" class="font-bold text-gray-600 text-sm pl-2">ชื่อ :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center flex-1">
                                        <input type="text" id="firstname" name="firstname"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 w-full p-2"
                                            placeholder="ระบุชื่อ" required>
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center border-r border-gray-200">
                                        <label for="lastname" class="font-bold text-gray-600 text-sm pl-2">นามสกุล :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center flex-1">
                                        <input type="text" id="lastname" name="lastname"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 w-full p-2"
                                            placeholder="ระบุนามสกุล" required>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div
                                    class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row h-fit">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center border-r border-gray-200">
                                        <label for="phone_number" class="font-bold text-gray-600 text-sm pl-2">เบอร์โทรศัพท์
                                            :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center flex-1">
                                        <input type="tel" id="phone_number" name="phone"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 w-full p-2"
                                            placeholder="08xxxxxxxx" required>
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center border-r border-gray-200">
                                        <label for="contact_address"
                                            class="font-bold text-gray-600 text-sm pl-2">ที่อยู่ติดต่อได้ :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center flex-1">
                                        <input type="text" id="contact_address" name="address"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 w-full p-2"
                                            placeholder="ระบุที่อยู่ที่สามารถติดต่อได้">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="flex flex-col w-full space-y-4 mt-6">
                        <div class="w-full">
                            <h3 class="text-base font-bold text-gray-800 mb-2 w-full text-left">ข้อมูลสังกัด</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="status" class="font-bold text-gray-600 text-sm pl-2">สถานะผู้เข้าร่วม
                                            :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <select id="status" name="status"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 w-full p-2"
                                            required>
                                            <option selected disabled>เลือกสถานะ</option>
                                            <option value="internal">บุคคลภายใน</option>
                                            <option value="external">บุคคลภายนอก</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="faculty" class="font-bold text-gray-600 text-xs pl-2">คณะ/หน่วยงาน
                                            :<br><span class="font-normal text-[10px]">(สำหรับนิสิต/บุคลากร)</span></label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <select id="faculty" name="faculty"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 w-full p-2">
                                            <option selected disabled value="">เลือกคณะ</option>
                                            @foreach ($faculties as $faculty)
                                                <option value="{{ $faculty->faculty_id }}">{{ $faculty->faculty_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="department" class="font-bold text-gray-600 text-xs pl-2">แผนก
                                            :<br><span
                                                class="font-normal text-[10px]">(สำหรับบุคคลในสำนักหอสมุด)</span></label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <select id="department" name="department"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 w-full p-2">
                                            <option selected disabled value="">เลือกแผนก</option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->department_id }}">
                                                    {{ $department->department_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="institute"
                                            class="font-bold text-gray-600 text-xs pl-2">ชื่อองค์กร/สถาบัน :<br><span
                                                class="font-normal text-[10px]">(สำหรับบุคคลภายนอก)</span></label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <input type="text" id="institute" name="institute"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 w-full p-2"
                                            placeholder="ระบุชื่อองค์กรหรือสถาบัน">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="flex justify-center gap-4 mt-auto pt-8 shrink-0">
                    <button type="submit"
                        class="text-gray-900 bg-blue-400 font-bold rounded-lg text-lg px-8 py-2 text-center shadow-md transition-all hover:bg-blue-500">
                        บันทึก
                    </button>

                    <a href="{{ route('user_manage') }}"
                        class="text-gray-600 bg-red-400 font-bold rounded-lg text-lg px-8 py-2 text-center shadow-md transition-all hover:bg-red-500">
                        ยกเลิก
                    </a>
                </div>

            </form>
        </div>
    </div>
    </div>
@endsection
