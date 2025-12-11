<header class="fixed top-0 w-full bg-yellow-400 px-6 h-20 flex justify-between items-center shadow-md z-50 flex-shrink-0">
    <div class="flex items-center gap-1">
        <!-- Sidebar toggle button -->
        <button id="sidebar-toggle" type="button"
            class="inline-flex items-center p-2 text-sm text-gray-800 rounded-lg hover:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-gray-200">
            <span class="sr-only">Open sidebar</span>
            <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path clip-rule="evenodd" fill-rule="evenodd"
                    d="M3 6.75A.75.75 0 013.75 6h16.5a.75.75 0 010 1.5H3.75A.75.75 0 013 6.75zM3 12a.75.75 0 01.75-.75h16.5a.75.75 0 010 1.5H3.75A.75.75 0 013 12zm0 5.25a.75.75 0 01.75-.75h16.5a.75.75 0 010 1.5H3.75a.75.75 0 01-.75-.75z">
                </path>
            </svg>
        </button>
        <a href="{{ route('home') }}" class="flex items-center gap-3 ml-2">
            <div class="h-10 w-10 flex items-center justify-center shadow-sm flex-shrink-0">
                <img src="{{ asset('asset/images/Buu-logo.png') }}"
                    alt="Logo"
                    class="h-12 w-auto object-contain">
            </div>

            <div class="flex flex-col justify-center leading-none -mt-1">
                <h1 class="text-gray-800 text-2xl md:text-3xl font-bold uppercase tracking-tight leading-none">BUU LIB</h1>
                <p class="text-gray-700 text-[10px] font-semibold tracking-wider uppercase">Burapha University Library</p>
            </div>
        </a>

        <div class="h-8 w-px bg-gray-800/20 mx-2 hidden md:block ml-7"></div>

        <h2 class="text-gray-800 text-lg font-bold hidden md:block">ระบบลงทะเบียนเข้าร่วมฝึกอบรม</h2>    
    </div>

    <a href="{{ route('login') }}" 
        class="bg-white border border-gray-300 text-gray-800 px-5 py-1.5 rounded hover:bg-gray-50 transition text-sm font-medium shadow-sm inline-block">
        เข้าสู่ระบบ
    </a>
</header>