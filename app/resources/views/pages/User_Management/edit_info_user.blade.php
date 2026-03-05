@extends('layouts.main')

@section('content')
    <div id="content-header"
        class="fixed top-16 left-4 lg:left-64 right-0 z-30 bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-gray-400">{{ __('manages.manage') }} / </span>
            <a href="{{ route('user_manage') }}"
                class="text-gray-400 hover:text-white transition">{{ __('manages.manageuserandrole') }} / </a>
            <span class="text-white">{{ __('manages.editinfo') }}</span>
        </div>
    </div>

    <div class="mt-20 px-4 lg:px-6 space-y-0.5">

        <div class="flex items-end relative z-10 space-x-1">
            <a href="{{ route('user.edit', ['username' => $user->username]) }}"
                class="flex items-center gap-2 bg-gray-300 hover:bg-gray-200 text-gray-600 text-sm font-medium px-6 py-3 rounded-t-lg shadow-inner border-t border-l border-r border-gray-300 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                {{ __('messages.info') }}
            </a>
            <div
                class="flex items-center gap-2 bg-white text-yellow-600 text-sm font-bold px-6 py-3 rounded-t-lg shadow-sm border-t border-l border-r border-gray-200 relative -mb-px z-20 cursor-default">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2">
                    </path>
                </svg>
                {{ __('messages.edit_profile') }}
            </div>
        </div>


        <div class="bg-white shadow-sm p-8 border border-gray-200 relative">
            <form id="editInfoForm" action="{{ route('user.update_info', ['username' => $user->username]) }}" method="POST"
                class="h-full flex flex-col">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="space-y-4 max-w-5xl mx-auto w-full flex-1">

                    <div class="flex flex-col w-full space-y-4">
                        <div class="w-full">
                            <h3 class="text-base font-bold text-gray-800 mb-2 w-full text-left">
                                {{ __('messages.info') }}
                                ({{ $user->username }})</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="title"
                                            class="font-bold text-gray-600 text-sm pl-2">{{ __('manages.prefix') }}<span class="text-red-500">*</span>
                                            :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        {{-- คำนำหน้า --}}
                                        <div class="flex-1">
                                            <select id="title_id" name="title_id"
                                                class="editable-input bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-full p-2 cursor-not-allowed"
                                                required disabled>
                                                <option selected disabled>เลือกคำนำหน้า</option>
                                                @foreach ($titles as $title)
                                                    <option value="{{ $title->title_id }}"
                                                        {{ old('title_id', $user->information->title_id ?? '') == $title->title_id ? 'selected' : '' }}>
                                                        {{ $title->title_name }} - {{ $title->title_en }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- ปุ่มเพิ่มคำนำหน้า (แสดงเฉพาะ Super Admin) --}}
                                        @if (Auth::check() && Auth::user()->role_id == 1)
                                            <div id="addTitleBtnContainer" class="w-auto shrink-0">
                                                <button type="button" id="triggerAddTitleBtn" onclick="openAddTitleModal()" disabled 
                                                    class="editable-button w-full text-white bg-gray-300 cursor-not-allowed font-medium rounded-lg text-sm px-3 py-2 transition-colors whitespace-nowrap shadow-sm h-full">
                                                    + เพิ่มคำนำหน้า
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- ชื่อไทย --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center border-r border-gray-200">
                                        <label for="firstname"
                                            class="font-bold text-gray-600 text-sm pl-2">{{ __('manages.firstname') }}<span class="text-red-500">*</span>
                                            :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center flex-1">
                                        <input type="text" id="firstname" name="firstname"
                                            value="{{ old('firstname', $user->information->firstname ?? '') }}"
                                            class="editable-input bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-full p-2 cursor-not-allowed"
                                            placeholder="ระบุชื่อ" required disabled>
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center border-r border-gray-200">
                                        <label for="lastname"
                                            class="font-bold text-gray-600 text-sm pl-2">{{ __('manages.lastname') }}<span class="text-red-500">*</span>
                                            :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center flex-1">
                                        <input type="text" id="lastname" name="lastname"
                                            value="{{ old('lastname', $user->information->lastname ?? '') }}"
                                            class="editable-input bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-full p-2 cursor-not-allowed"
                                            placeholder="ระบุนามสกุล" required disabled>
                                    </div>
                                </div>
                            </div>
                            {{-- ชื่อ ENG --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center border-r border-gray-200">
                                        <label for="firstname_en" class="font-bold text-gray-600 text-sm pl-2">Name(English)<span class="text-red-500">*</span>
                                            :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center flex-1">
                                        <input type="text" id="firstname_en" name="firstname_en"
                                            value="{{ old('firstname_en', $user->information->firstname_en ?? '') }}"
                                            class="editable-input bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-full p-2 cursor-not-allowed"
                                            placeholder="ระบุชื่อ (English)" required disabled>
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center border-r border-gray-200">
                                        <label for="lastname_en"
                                            class="font-bold text-gray-600 text-sm pl-2">Lastname(English)<span class="text-red-500">*</span>
                                            :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center flex-1">
                                        <input type="text" id="lastname_en" name="lastname_en"
                                            value="{{ old('lastname_en', $user->information->lastname_en ?? '') }}"
                                            class="editable-input bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-full p-2 cursor-not-allowed"
                                            placeholder="ระบุนามสกุล (English)" required disabled>
                                    </div>
                                </div>
                            </div>


                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div
                                    class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row h-fit">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center border-r border-gray-200">
                                        <label for="phone_number"
                                            class="font-bold text-gray-600 text-sm pl-2">{{ __('manages.phone') }}<span class="text-red-500">*</span>
                                            :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center flex-1">
                                        <input type="tel" id="phone_number" name="phone_number"
                                            value="{{ old('phone_number', $user->information->phone_number ?? '') }}"
                                            class="editable-input bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-full p-2 cursor-not-allowed"
                                            placeholder="08xxxxxxxx" required disabled>
                                    </div>
                                </div>
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center border-r border-gray-200">
                                        <label for="contact_address"
                                            class="font-bold text-gray-600 text-sm pl-2">{{ __('manages.contact_address') }}
                                            :</label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center flex-1">
                                        <input type="text" id="contact_address" name="contact_address"
                                            value="{{ old('contect_address', $user->information->contact_address ?? '') }}"
                                            class="editable-input bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-full p-2 cursor-not-allowed"
                                            placeholder="ระบุที่อยู่ที่สามารถติดต่อได้" disabled>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="flex flex-col w-full space-y-4 mt-6">
                        <div class="w-full">
                            <h3 class="text-base font-bold text-gray-800 mb-2 w-full text-left">
                                {{ __('manages.affiliation_information') }}</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                                @if (Auth::user()->role_id == 1)
                                    <div
                                        class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                        <div
                                            class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                            <label for="status"
                                                class="font-bold text-gray-600 text-sm pl-2">{{ __('manages.Participant status') }}
                                                :</label>
                                        </div>
                                        <div class="p-2 bg-white flex items-center justify-start flex-1">
                                            <select id="status" name="status"
                                                class="editable-input bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-full p-2 cursor-not-allowed"
                                                required disabled>
                                                <option selected disabled>เลือกสถานะ</option>
                                                @php $currentStatus = old('status', $user->status); @endphp
                                                <option value="internal"
                                                    {{ $currentStatus == 'internal' ? 'selected' : '' }}>บุคคลภายใน
                                                </option>
                                                <option value="external"
                                                    {{ $currentStatus == 'external' ? 'selected' : '' }}>บุคคลภายนอก
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                @else
                                    <input type="hidden" name="status" value="{{ $user->status }}">
                                @endif
                                <div class="border border-gray-200 rounded-sm overflow-hidden flex flex-col md:flex-row">
                                    <div
                                        class="w-full md:w-[150px] bg-gray-50 p-2 flex items-center justify-start border-r border-gray-200">
                                        <label for="faculty_id"
                                            class="font-bold text-gray-600 text-xs pl-2">{{ __('manages.faculty/Unit') }}
                                            :<br><span
                                                class="font-normal text-[10px]">({{ __('manages.for_students/staff') }})</span></label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <select id="faculty_id" name="faculty_id"
                                            class="editable-input bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-full p-2 cursor-not-allowed"
                                            disabled>
                                            <option selected disabled value="">{{ __('manages.Choose a faculty') }}
                                            </option>
                                            @foreach ($faculties as $faculty)
                                                <option value="{{ $faculty->faculty_id }}"
                                                    {{ old('faculty_id', $user->information->faculty_id ?? '') == $faculty->faculty_id ? 'selected' : '' }}>
                                                    {{ $faculty->faculty_name }}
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
                                        <label for="department"
                                            class="font-bold text-gray-600 text-xs pl-2">{{ __('manages.department') }}
                                            :<br><span
                                                class="font-normal text-[10px]">({{ __('manages.For personnel within the library.') }})</span></label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <select id="department" name="department"
                                            class="editable-input bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-full p-2 cursor-not-allowed"
                                            disabled>
                                            <option selected disabled value="">
                                                {{ __('manages.Choose a department') }}</option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->department_id }}"
                                                    {{ old('department', $user->information->department_id ?? '') == $department->department_id ? 'selected' : '' }}>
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
                                            class="font-bold text-gray-600 text-xs pl-2">{{ __('manages.Name of organization/institution') }}
                                            :<br><span
                                                class="font-normal text-[10px]">({{ __('manages.For outsiders') }})</span></label>
                                    </div>
                                    <div class="p-2 bg-white flex items-center justify-start flex-1">
                                        <input type="text" id="institute" name="institute"
                                            value="{{ old('institute', $user->information->institute ?? '') }}"
                                            class="editable-input bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-full p-2 cursor-not-allowed"
                                            placeholder="ระบุชื่อองค์กรหรือสถาบัน" disabled>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="flex justify-center gap-4 mt-auto pt-8 shrink-0">
                    <button type="button" id="editBtn" onclick="enableEditMode()"
                        class="flex items-center gap-2 text-blue-600 bg-white border border-blue-600 hover:bg-blue-50 font-bold rounded-lg text-lg px-8 py-2 text-center shadow-md transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        {{ __('manages.editinfo') }}
                    </button>

                    <div id="saveCancelGroup" class="hidden gap-4">
                        <button type="submit"
                            class="flex items-center gap-2 text-white bg-blue-400 hover:bg-blue-500 font-bold rounded-lg text-lg px-8 py-2 text-center shadow-md transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            {{ __('manages.save') }}
                        </button>

                        <button type="button" onclick="cancelEditMode()"
                            class="flex items-center gap-2 text-white bg-red-400 hover:bg-red-500 font-bold rounded-lg text-lg px-8 py-2 text-center shadow-md transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            {{ __('manages.cancel') }}
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
    
    @include('components.User_Management.add_title_modal')

    <script>
        function enableEditMode() {
            document.getElementById('editBtn').classList.add('hidden');
            const saveGroup = document.getElementById('saveCancelGroup');
            saveGroup.classList.remove('hidden');
            saveGroup.classList.add('flex');

            const inputs = document.querySelectorAll('.editable-input');
            inputs.forEach(input => {
                input.disabled = false;
                input.classList.remove('bg-gray-100', 'text-gray-500', 'cursor-not-allowed');
                input.classList.add('bg-white', 'text-gray-900', 'focus:ring-yellow-400',
                    'focus:border-yellow-400');
            });
            //    แสดงปุ่มเพิ่มคำนำหน้า 
            const addTitleBtn = document.getElementById('triggerAddTitleBtn');
            if (addTitleBtn) {
                // ปลดล็อกให้กดได้
                addTitleBtn.disabled = false;
                
                // ลบคลาสสีเทา และ cursor ห้ามกด
                addTitleBtn.classList.remove('bg-gray-300', 'cursor-not-allowed');
                
                // เพิ่มคลาสสีเขียว
                addTitleBtn.classList.add('bg-green-500', 'hover:bg-green-600');
            }
        }

        function cancelEditMode() {
            window.location.reload();
        }
    </script>
@endsection
