<header
    class="fixed top-0 w-full bg-yellow-400 px-6 h-20 flex justify-between items-center shadow-md z-50 flex-shrink-0">
    <div class="flex items-center gap-1">
        <button id="sidebar-toggle" type="button"
            class="inline-flex items-center p-2 text-sm text-gray-800 rounded-lg hover:bg-yellow-200 focus:outline-none focus:ring-2 focus:ring-gray-200">
            <span class="sr-only">Open sidebar</span>
            <svg class="w-6 h-6 text-gray-800" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m7 10 1.99994 1.9999-1.99994 2M12 5v14M5 4h14c.5523 0 1 .44772 1 1v14c0 .5523-.4477 1-1 1H5c-.55228 0-1-.4477-1-1V5c0-.55228.44772-1 1-1Z" />
            </svg>
        </button>
        <a href="{{ route('home') }}" class="flex items-center gap-3 ml-2">
            <div class="h-10 w-10 flex items-center justify-center shadow-sm flex-shrink-0">
                <img src="{{ asset('asset/images/Buu-logo.png') }}" alt="Logo" class="h-12 w-auto object-contain">
            </div>

            <div class="flex flex-col justify-center leading-none -mt-1">
                <h1
                    class="text-gray-800 text-xl md:text-2xl lg:text-3xl font-bold uppercase tracking-tight leading-none leading-tight">
                    BUU LIB
                </h1>
                <p
                    class="text-gray-700 text-[10px] md:text-sm lg:text-base font-semibold tracking-wider uppercase hidden sm:block -mt-1.5">
                    {{ __('messages.training_system') }}
                </p>
            </div>
        </a>

        {{-- <div class="h-8 w-px bg-gray-800/20 mx-2 hidden md:block ml-7"></div>

        <h2 class="text-gray-800 text-lg font-bold hidden md:block"> {{ __('messages.training_system') }}
        </h2> --}}
    </div>
    {{-- ปุ่มสลับภาษา --}}
    <div class="flex items-center gap-1 ml-auto mr-4">
        <a href="{{ route('lang.switch', 'th') }}"
            class="px-2 py-1 text-sm font-medium rounded
       {{ session('locale') === 'th' ? 'bg-gray-800 text-white' : 'text-gray-800 hover:bg-yellow-200' }}">
            ไทย
        </a>
        <span class="text-gray-600">|</span>
        <a href="{{ route('lang.switch', 'en') }}"
            class="px-2 py-1 text-sm font-medium rounded
       {{ session('locale') === 'en' ? 'bg-gray-800 text-white' : 'text-gray-800 hover:bg-yellow-200' }}">
            EN
        </a>
    </div>



    @auth
        <div class="flex items-center gap-3 relative">

            <button id="dropdownUserAvatarButton" data-dropdown-toggle="dropdownAvatar"
                class="flex items-center gap-3 rounded-full hover:bg-yellow-500/10 p-1 pr-2 transition-colors"
                type="button">

                <div
                    class="w-9 h-9 rounded-full bg-white border border-gray-200 flex items-center justify-center overflow-hidden shadow-sm">
                    <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                            clip-rule="evenodd"></path>
                    </svg>
                </div>

                <div class="hidden md:flex flex-col items-end text-right">
                    <span class="text-sm font-semibold text-gray-900">
                        {{-- {{ Auth::user()->information->firstname ?? Auth::user()->username }}
                        {{ Auth::user()->information->lastname ?? '' }} --}}
                        @php
                            $locale = app()->getLocale();
                            $info = Auth::user()->information;

                            // Firstname
                            if ($locale === 'en') {
                                $firstName = $info->firstname_en ?: ($info->firstname ?: Auth::user()->username);
                            } else {
                                $firstName = $info->firstname ?: ($info->firstname_en ?: Auth::user()->username);
                            }

                            // Lastname
                            if ($locale === 'en') {
                                $lastName = $info->lastname_en ?: ($info->lastname ?: '');
                            } else {
                                $lastName = $info->lastname ?: ($info->lastname_en ?: '');
                            }
                        @endphp

                        {{ $firstName }} {{ $lastName }}


                    </span>
                    <span class="text-xs text-gray-700">
                        @if (Auth::user()->role_id == 1)
                            Super Admin
                        @elseif(Auth::user()->role_id == 2)
                            Admin
                        @else
                            User
                        @endif
                    </span>
                </div>



                <svg class="w-2.5 h-2.5 text-gray-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 10 6">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 1 4 4 4-4" />
                </svg>
            </button>

            <div id="dropdownAvatar"
                class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-xl w-48 border border-gray-100">

                {{-- ส่วน Header ใน Dropdown (เผื่อดูในมือถือ) --}}
                <div class="px-4 py-3 md:hidden text-sm text-gray-900">
                    <div class="font-bold truncate">{{ Auth::user()->information->firstname ?? Auth::user()->username }}
                    </div>
                    <div class="font-medium truncate text-xs text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownUserAvatarButton">

                    <li>
                        <a href="{{ route('user.edit', ['username' => Auth::user()->username]) }}"
                            class="block px-4 py-2 hover:bg-gray-100 transition-colors">
                            {{ __('messages.info') }}
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('user.edit_info', ['username' => Auth::user()->username]) }}"
                            class="block px-4 py-2 hover:bg-gray-100 transition-colors">
                            {{ __('messages.edit_profile') }}
                        </a>
                    </li>
                </ul>

                {{-- ปุ่มออกจากระบบ --}}
                <div class="py-2">
                    <form action="{{ route('logout') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit"
                            class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 font-medium transition-colors">
                            {{ __('messages.logout') }}
                        </button>
                    </form>
                </div>
            </div>

        </div>
    @else
        <a href="{{ route('login') }}"
            class="bg-white border border-gray-300 text-gray-800 px-5 py-1.5 rounded hover:bg-gray-50 transition text-sm font-medium shadow-sm inline-block">
            {{ __('messages.login') }}
        </a>
    @endauth
</header>
