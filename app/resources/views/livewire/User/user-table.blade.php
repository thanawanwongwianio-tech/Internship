<div>
    <div class="px-4 mb-4 bg-gray-100 rounded-lg">
        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
            <div class="relative w-full md:w-96">
                <input type="text" name="search" wire:model.live.debounce.300ms="search"
                    class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-4 p-2.5"
                    placeholder="{{ __('manages.searchuser') }}">
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2">
                <a href="{{ route('add_user') }}"
                    class="text-blue-600 bg-white border border-blue-600 hover:bg-blue-400 hover:text-white font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center transition-colors">
                    <svg class="w-6 h-6 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 12h14m-7 7V5" />
                    </svg>
                    {{ __('manages.adduser') }}
                </a>
            </div>
        </div>
    </div>

    <div class="px-4 pb-8">
        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
            <table class="w-full text-sm text-left rtl:text-right text-gray-700">

                <thead class="text-sm text-gray-800 bg-yellow-300 border-b border-default-medium">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center hover:bg-yellow-400 cursor-pointer whitespace-nowrap">
                            <div class="flex items-center justify-center cursor-pointer"
                                wire:click="sortBy('created_at')">
                                {{ __('messages.No.') }} 
                                @if ($sortColumn == 'created_at')
                                <div class="ml-1 text-lg">
                                    {{ $sortDirection == 'asc' ? '↑' : '↓' }}
                                </div>
                                @endif
                            </div>
                        </th>

                        <th scope="col" class="px-4 py-3 font-medium text-heading min-w-[150px] hover:bg-yellow-400 cursor-pointer">
                            <div class="flex items-center cursor-pointer" wire:click="sortBy('name')">
                                {{ __('manages.namelastname') }} 
                                @if ($sortColumn == 'name')
                                    <div class="ml-1 text-lg">
                                    {{ $sortDirection == 'asc' ? '↑' : '↓' }}
                                </div>
                                @endif
                            </div>
                        </th>

                        <th scope="col" class="px-4 py-3 font-medium text-heading hover:bg-yellow-400 cursor-pointer">
                            <div class="flex items-center cursor-pointer" wire:click="sortBy('email')">
                                {{ __('manages.email') }} 
                                @if ($sortColumn == 'email')
                                <div class="ml-1 text-lg">
                                    {{ $sortDirection == 'asc' ? '↑' : '↓' }}
                                </div>
                                @endif
                            </div>
                        </th>

                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap hover:bg-yellow-400 cursor-pointer">
                            <div class="flex items-center justify-center cursor-pointer" wire:click="sortBy('faculty')">
                                {{ __('manages.faculty') }} 
                                @if ($sortColumn == 'faculty')
                                <div class="ml-1 text-lg">
                                    {{ $sortDirection == 'asc' ? '↑' : '↓' }}
                                </div>
                                @endif
                            </div>
                        </th>

                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap hover:bg-yellow-400 cursor-pointer">
                            <div class="flex items-center justify-center cursor-pointer" wire:click="sortBy('status')">
                                {{ __('manages.status') }} 
                                @if ($sortColumn == 'status')
                                <div class="ml-1 text-lg">
                                    {{ $sortDirection == 'asc' ? '↑' : '↓' }}
                                </div>
                                @endif
                            </div>
                        </th>

                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap hover:bg-yellow-400 cursor-pointer">
                            <div class="flex items-center justify-center cursor-pointer" wire:click="sortBy('role_id')">
                                {{ __('manages.role') }} 
                                @if ($sortColumn == 'role_id')
                                <div class="ml-1 text-lg">
                                    {{ $sortDirection == 'asc' ? '↑' : '↓' }}
                                @endif
                            </div>
                        </th>

                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center w-32">
                            {{ __('messages.manage') }}
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $index => $user)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-4 py-4 font-medium text-gray-900 text-center">
                                {{ $users->firstItem() + $index }}
                            </td>
                            <td class="px-4 py-4 font-medium text-gray-900">
                                {{-- {{ $user->information ? ($user->information->title->title_name ?? '') . ' ' . $user->information->firstname . ' ' . $user->information->lastname : '-' }} --}}
                                @php
                                    $info = $user->information;
                                    $locale = app()->getLocale();

                                    if ($info) {
                                        if ($locale === 'en') {
                                            $first = $info->firstname_en ?: $info->firstname;
                                            $last = $info->lastname_en ?: $info->lastname;
                                            $title = $info->title->title_en ?? ($info->title->title_name ?? '');
                                        } else {
                                            $first = $info->firstname ?: $info->firstname_en;
                                            $last = $info->lastname ?: $info->lastname_en;
                                            $title = $info->title->title_name ?? ($info->title->title_en ?? '');
                                        }

                                        $fullName = trim($title . ' ' . $first . ' ' . $last);
                                    } else {
                                        $fullName = '-';
                                    }
                                @endphp

                                {{ $fullName }}

                            </td>
                            <td class="px-4 py-4 text-gray-600">{{ $user->email }}</td>
                            <td class="px-4 py-4 text-center">
                                {{ $user->information->faculty->faculty_name ?? '-' }}
                            </td>
                            <td class="px-4 py-4 text-center">{{ $user->status }}</td>
                            <td class="px-4 py-4 text-center">
                                @if ($user->role_id == 1)
                                    SuperAdmin
                                @elseif($user->role_id == 2)
                                    Admin
                                @else
                                    User
                                @endif
                            </td>
                            <td class="px-4 py-4 text-center">
                                <div class="flex items-center justify-center gap-3 text-sm whitespace-nowrap">
                                    <a href="{{ route('user.edit', ['username' => $user->username]) }}"
                                        class="text-blue-600 hover:underline flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                        {{ __('manages.edituser') }}
                                    </a>
                                    <span class="text-gray-300">|</span>

                                    <button type="button"
                                        onclick="openDeleteModal('{{ route('user.destroy', $user->username) }}')"
                                        class="text-red-600 hover:underline flex items-center gap-1 border-none bg-transparent cursor-pointer p-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        {{ __('manages.deleteuser') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">ไม่พบข้อมูลผู้ใช้งาน</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <nav class="flex items-center flex-column flex-wrap md:flex-row justify-between p-4"
                aria-label="Table navigation">
                <span class="text-sm font-normal text-body mb-4 md:mb-0 block w-full md:inline md:w-auto">
                    {{ __('messages.display') }}
                    <span class="font-semibold text-heading">{{ $users->firstItem() }}</span>
                    -
                    <span class="font-semibold text-heading">{{ $users->lastItem() }}</span>
                    {{ __('messages.jak') }}
                    <span class="font-semibold text-heading">{{ $users->total() }}</span>
                </span>
                {{ $users->links() }}
            </nav>
        </div>
    </div>
</div>
