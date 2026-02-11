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
            <div
                class="flex items-center gap-2 bg-white text-yellow-600 text-sm font-bold px-6 py-3 rounded-t-lg shadow-sm border-t border-l border-r border-gray-200 relative -mb-px z-20 cursor-default">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                {{ __('messages.info') }}
            </div>
            <a href="{{ route('user.edit_info', ['username' => $user->username]) }}"
                class="flex items-center gap-2 bg-gray-300 hover:bg-gray-200 text-gray-600 text-sm font-medium px-6 py-3 rounded-t-lg shadow-inner border-t border-l border-r border-gray-300 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2">
                    </path>
                </svg>
                {{ __('messages.edit_profile') }}
            </a>
        </div>

        <div class="bg-white shadow-sm p-8 border border-gray-200 relative">
            <form id="editUserForm" action="{{ route('user.update', $user->username) }}" method="POST">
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

                <div class="space-y-3 max-w-4xl mx-auto flex flex-col items-center">

                    @if ($user->is_google == 1)
                        <div
                            class="w-full mb-2 p-3 bg-red-100 border border-red-400 text-red-700 rounded text-center font-bold">
                            บัญชีนี้เข้าสู่ระบบด้วยบัญชีของมหาลัย หรือ Google จึงไม่สามารถแก้ไขชื่อผู้ใช้และรหัสผ่านได้
                        </div>
                    @endif

                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">{{ __('manages.emailandname') }}</h3>

                        {{-- ถ้า Login ด้วย Google = แก้ Email ไม่ได้ --}}
                        <div class="border border-gray-200 rounded-sm flex flex-col md:flex-row">
                            <div
                                class="w-full md:w-[150px] p-3 flex items-center justify-start border-r border-gray-200 bg-gray-50">
                                <label for="email" class="font-bold text-gray-600 text-sm">{{ __('manages.email') }}
                                    :</label>
                            </div>
                            <div class="p-2 bg-white flex items-center justify-start">
                                {{-- ใส่ class editable-input เมื่อ is_google = 0 --}}
                                <input type="email" id="email" @if ($user->is_google == 0) name="email" @endif
                                    value="{{ old('email', $user->email) }}"
                                    class="{{ $user->is_google == 0 ? 'editable-input' : '' }} bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-80 p-2 cursor-not-allowed"
                                    placeholder="name@example.com" required disabled>

                                @if ($user->is_google == 1)
                                    <input type="hidden" name="email" value="{{ $user->email }}">
                                @endif
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-sm flex flex-col md:flex-row">
                            <div
                                class="w-full md:w-[150px] p-3 flex items-center justify-start border-r border-gray-200 bg-gray-50">
                                <label for="username" class="font-bold text-gray-600 text-sm">{{ __('manages.user') }}
                                    :</label>
                            </div>
                            <div class="p-2 bg-white flex items-center justify-start">
                                {{-- ใส่ class editable-input เฉพาะเมื่อ is_google = 0 --}}
                                <input type="text" id="username"
                                    @if ($user->is_google == 0) name="username" @endif
                                    value="{{ old('username', $user->username) }}"
                                    class="{{ $user->is_google == 0 ? 'editable-input' : '' }} bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-80 p-2 cursor-not-allowed"
                                    placeholder="กรอกชื่อผู้ใช้" required disabled>

                                {{-- ถ้า Login ด้วย Google ให้ส่งค่า Hidden ไปด้วย เพราะแก้ไม่ได้ --}}
                                @if ($user->is_google == 1)
                                    <input type="hidden" name="username" value="{{ $user->username }}">
                                @endif
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">{{ __('manages.password') }}</h3>
                        {{-- แสดง Hint เฉพาะคนทั่วไป (ไม่ใช่ Google) --}}
                        @if ($user->is_google == 0)
                            <p id="password-hint" class="text-sm text-gray-500 mb-2 hidden">{{ __('manages.ifchange') }}
                            </p>
                        @endif

                        <div class="border border-gray-200 rounded-sm">
                            <div class="flex flex-col md:flex-row border-b border-gray-200">
                                <div
                                    class="w-full md:w-[150px] p-3 flex items-center justify-start border-r border-gray-200 bg-gray-50">
                                    <label for="current_password"
                                        class="font-bold text-gray-600 text-sm">{{ __('manages.password_old') }}
                                        :</label>
                                </div>
                                <div class="p-2 bg-white relative flex items-center justify-start">
                                    {{-- ใส่เงื่อนไข editable-input --}}
                                    <input type="password" id="current_password" name="current_password"
                                        class="{{ $user->is_google == 0 ? 'editable-input' : '' }} bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-80 p-2 cursor-not-allowed"
                                        placeholder="{{ __('manages.pleasefill') }}" disabled>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200">
                                <div
                                    class="w-full md:w-[150px] p-3 flex items-center justify-start border-r border-gray-200 bg-gray-50">
                                    <label for="password"
                                        class="font-bold text-gray-600 text-sm">{{ __('manages.password_new') }} :</label>
                                </div>
                                <div class="p-2 bg-white relative flex items-center justify-start">
                                    {{-- ใส่เงื่อนไข editable-input --}}
                                    <input type="password" id="password" name="password"
                                        class="{{ $user->is_google == 0 ? 'editable-input' : '' }} bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-80 p-2 cursor-not-allowed"
                                        placeholder="••••••••" disabled>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row">
                                <div
                                    class="w-full md:w-[150px] p-3 flex items-center justify-start border-r border-gray-200 bg-gray-50">
                                    <label for="password_confirmation"
                                        class="font-bold text-gray-600 text-sm">{{ __('manages.password_confirmation') }}
                                        :</label>
                                </div>
                                <div class="p-2 bg-white relative flex items-center justify-start">
                                    {{-- ใส่เงื่อนไข editable-input --}}
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="{{ $user->is_google == 0 ? 'editable-input' : '' }} bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-80 p-2 cursor-not-allowed"
                                        placeholder="••••••••" disabled>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (Auth::user()->role_id == 1)
                        <div>
                            <div class="rounded-sm flex flex-col md:flex-row">
                                <div class="w-full md:w-[150px] p-3 flex justify-end"> <label for="role"
                                        class="font-bold text-gray-600 text-sm">สิทธิ์การใช้งาน :</label>
                                </div>
                                <div class="bg-white flex">
                                    <select id="role" name="role"
                                        class="editable-input bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg w-64 p-2 cursor-not-allowed"
                                        disabled>
                                        <option value="1" {{ $user->role_id == 1 ? 'selected' : '' }}>SuperAdmin
                                        </option>
                                        <option value="2" {{ $user->role_id == 2 ? 'selected' : '' }}>Admin</option>
                                        <option value="3" {{ $user->role_id == 3 ? 'selected' : '' }}>User</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    @else
                        <input type="hidden" name="role" value="{{ $user->role_id }}">
                    @endif

                    {{--
                    - แสดงปุ่ม ถ้าไม่ใช่ User + Login Google
                    - Admin SuperAdmin เห็นปุ่มเสมอ
                    - User ที่ Login Google จะไม่เห็นปุ่มนี้
                --}}
                    @if (!($user->is_google == 1 && Auth::user()->role_id == 3))
                        <div class="flex justify-center gap-4 pt-4 w-full">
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
                                    class="flex items-center gap-2 text-gray-900 bg-blue-400 hover:bg-blue-500 font-bold rounded-lg text-lg px-8 py-2 text-center shadow-md transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                    </svg>
                                    {{ __('manages.save') }}
                                </button>

                                <button type="button" onclick="cancelEditMode()"
                                    class="flex items-center gap-2 text-gray-600 bg-red-400 hover:bg-red-500 font-bold rounded-lg text-lg px-8 py-2 text-center shadow-md transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    {{ __('manages.cancel') }}
                                </button>
                            </div>
                        </div>
                    @endif

                </div>
            </form>
        </div>
    </div>

    <script>
        function enableEditMode() {
            // ซ่อนปุ่มแก้ไข / แสดงปุ่มบันทึก
            document.getElementById('editBtn').classList.add('hidden');
            const saveGroup = document.getElementById('saveCancelGroup');
            saveGroup.classList.remove('hidden');
            saveGroup.classList.add('flex');

            // เช็คก่อนว่ามี password-hint หรือไม่ กัน Error
            const passwordHint = document.getElementById('password-hint');
            if (passwordHint) {
                passwordHint.classList.remove('hidden');
            }

            // ปลดล็อค input ทั้งหมดที่มี class 'editable-input'
            const inputs = document.querySelectorAll('.editable-input');
            inputs.forEach(input => {
                input.disabled = false;
                input.classList.remove('bg-gray-100', 'text-gray-500', 'cursor-not-allowed');
                input.classList.add('bg-white', 'text-gray-900', 'focus:ring-yellow-400',
                    'focus:border-yellow-400');
            });
        }

        function cancelEditMode() {
            window.location.reload();
        }
    </script>
@endsection
