<!-- <button data-drawer-target="sidebar-multi-level-sidebar" data-drawer-toggle="sidebar-multi-level-sidebar" aria-controls="sidebar-multi-level-sidebar" type="button" class="text-heading bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-base ms-3 mt-3 text-sm p-2 focus:outline-none inline-flex sm:hidden">
    <span class="sr-only">Open sidebar</span>
    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
        <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h10" />
    </svg>
</button> -->

<aside id="sidebar" class="fixed top-20 left-0 z-40 w-64 h-screen transition-transform duration-300 -translate-x-full"
    aria-label="Sidebar">
    <div class="h-full px-3 py-4 overflow-y-auto bg-neutral-primary-soft border-e border-default">
        <ul class="space-y-2 font-medium">

            <li>
                <a href="{{ route('home') }}"
                    class="flex items-center px-2 py-1.5 rounded-base group
          {{ request()->routeIs('home')
              ? 'bg-yellow-100 text-yellow-800'
              : 'text-body hover:bg-neutral-tertiary hover:text-fg-brand' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m4 12 8-8 8 8M6 10.5V19a1 1 0 0 0 1 1h3v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3h3a1 1 0 0 0 1-1v-8.5" />
                    </svg>
                    <span class="ms-3">{{ __('messages.home') }}</span>
                </a>
            </li>

            @auth
                <li>
                    <a href="{{ route('statusenrollment') }}"
                        class="flex items-center px-2 py-1.5 rounded-base group
                    {{ request()->routeIs('statusenrollment')
                        ? 'bg-yellow-100 text-yellow-800'
                        : 'text-body hover:bg-neutral-tertiary hover:text-fg-brand' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-6 7 2 2 4-4m-5-9v4h4V3h-4Z" />
                        </svg>
                        <span class="ms-3">{{ __('messages.status_enrollment') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('historyenrollment') }}"
                        class="flex items-center px-2 py-1.5 rounded-base group
                    {{ request()->routeIs('historyenrollment')
                        ? 'bg-yellow-100 text-yellow-800'
                        : 'text-body hover:bg-neutral-tertiary hover:text-fg-brand' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7H5a2 2 0 0 0-2 2v4m5-6h8M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m0 0h3a2 2 0 0 1 2 2v4m0 0v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-6m18 0s-4 2-9 2-9-2-9-2m9-2h.01" />
                        </svg>
                        <span class="ms-3">{{ __('messages.history_enrollment') }}</span>
                    </a>
                </li>

                @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 2)
                    <li>
                        <button type="button"
                            class="flex items-center w-full justify-between px-2 py-1.5 rounded-base group
                                        {{ request()->is('user_manage*', 'location*', 'course*', 'course-session*')
                                            ? 'bg-yellow-100 text-yellow-800'
                                            : 'text-body hover:bg-neutral-tertiary hover:text-fg-brand' }}"
                            aria-controls="dropdown-manage" data-collapse-toggle="dropdown-manage">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13v-2a1 1 0 0 0-1-1h-.757l-.707-1.707.535-.536a1 1 0 0 0 0-1.414l-1.414-1.414a1 1 0 0 0-1.414 0l-.536.535L14 4.757V4a1 1 0 0 0-1-1h-2a1 1 0 0 0-1 1v.757l-1.707.707-.536-.535a1 1 0 0 0-1.414 0L4.929 6.343a1 1 0 0 0 0 1.414l.536.536L4.757 10H4a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h.757l.707 1.707-.535.536a1 1 0 0 0 0 1.414l1.414 1.414a1 1 0 0 0 1.414 0l.536-.535 1.707.707V20a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-.757l1.707-.708.536.536a1 1 0 0 0 1.414 0l1.414-1.414a1 1 0 0 0 0-1.414l-.535-.536.707-1.707H20a1 1 0 0 0 1-1Z" />
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                            </svg>
                            <span
                                class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">{{ __('manages.manage') }}</span>
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m19 9-7 7-7-7" />
                            </svg>
                        </button>
                        <ul id="dropdown-manage"
                            class="py-2 space-y-2 {{ request()->is('user_manage*', 'location*', 'course*', 'course-session*') ? '' : 'hidden' }}">

                            @if (Auth::user()->role_id == 1)
                                <li>
                                    <a href="{{ route('user_manage') }}"
                                        class="pl-10 flex items-center px-2 py-1.5 rounded-base
                                                        {{ request()->is('user_manage*')
                                                            ? 'bg-yellow-100 text-yellow-800'
                                                            : 'text-body hover:bg-neutral-tertiary hover:text-fg-brand' }}">
                                        {{ __('manages.manageuserandrole') }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('location') }}"
                                        class="pl-10 flex items-center px-2 py-1.5 rounded-base
                                                        {{ request()->routeIs('location')
                                                            ? 'bg-yellow-100 text-yellow-800'
                                                            : 'text-body hover:bg-neutral-tertiary hover:text-fg-brand' }}">
                                        {{ __('manages.managelocation') }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('course.index') }}"
                                        class="pl-10 flex items-center px-2 py-1.5 rounded-base
                                                        {{ request()->routeIs('course.*')
                                                            ? 'bg-yellow-100 text-yellow-800'
                                                            : 'text-body hover:bg-neutral-tertiary hover:text-fg-brand' }}">
                                        {{ __('manages.managecourses') }}
                                    </a>
                                </li>
                            @endif

                            <li>
                                <a href="{{ route('course-session.index') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 rounded-base
                                            {{ request()->routeIs('course-session.*')
                                                ? 'bg-yellow-100 text-yellow-800'
                                                : 'text-body hover:bg-neutral-tertiary hover:text-fg-brand' }}">
                                    {{ __('manages.managecoursesession') }}
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <button type="button"
                            class="flex items-center w-full justify-between px-2 py-1.5 rounded-base group
                                        {{ request()->routeIs('report.*')
                                            ? 'bg-yellow-100 text-yellow-800'
                                            : 'text-body hover:bg-neutral-tertiary hover:text-fg-brand' }}"
                            aria-controls="dropdown-report" data-collapse-toggle="dropdown-report">
                            <svg class="w-6 h-6 text-gray-800" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                                    d="M10 3v4a1 1 0 0 1-1 1H5m14-4v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V7.914a1 1 0 0 1 .293-.707l3.914-3.914A1 1 0 0 1 9.914 3H18a1 1 0 0 1 1 1Z" />
                            </svg>

                            <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">รายงาน</span>
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m19 9-7 7-7-7" />
                            </svg>
                        </button>
                        <ul id="dropdown-report" class="py-2 space-y-2 {{ request()->is('report*') ? '' : 'hidden' }}">
                            <li>
                                <a href="{{ route('report.index') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 rounded-base
                                        {{ request()->routeIs('report.index', 'report.show')
                                            ? 'bg-yellow-100 text-yellow-800'
                                            : 'text-body hover:bg-neutral-tertiary hover:text-fg-brand' }}">
                                    <span class="ms-3">รายงานทั้งหมด</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('report.monthly') }}"
                                    class="pl-10 flex items-center px-2 py-1.5 rounded-base
                                        {{ request()->routeIs('report.monthly')
                                            ? 'bg-yellow-100 text-yellow-800'
                                            : 'text-body hover:bg-neutral-tertiary hover:text-fg-brand' }}">
                                    <span class="ms-3">รายงานรายเดือน</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
            @endauth
        </ul>
    </div>
</aside>
