<header
    class="fixed top-0 w-full bg-yellow-400 px-6 h-20 flex justify-between items-center shadow-md z-50 flex-shrink-0">
    <div class="flex items-center gap-1">
        <a href="{{ route('home') }}" class="flex items-center gap-3 ml-2">
            <div class="h-10 w-10 flex items-center justify-center shadow-sm flex-shrink-0">
                <img src="{{ asset('asset/images/Buu-logo.png') }}" alt="Logo" class="h-12 w-auto object-contain">
            </div>

            <div class="flex flex-col justify-center leading-none -mt-1">
                <h1 class="text-gray-800 text-2xl md:text-3xl font-bold uppercase tracking-tight leading-none">BUU LIB
                </h1>
                <p
                    class="text-gray-700 text-[10px] md:text-sm lg:text-base font-semibold tracking-wider uppercase hidden sm:block -mt-1.5">
                    {{ __('messages.training_system') }}
                </p>
            </div>
        </a>

        {{-- <div class="h-8 w-px bg-gray-800/20 mx-2 hidden md:block ml-7"></div>

        <h2 class="text-gray-800 text-lg font-bold hidden md:block">{{ __('messages.training_system') }}</h2> --}}
    </div>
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
</header>
