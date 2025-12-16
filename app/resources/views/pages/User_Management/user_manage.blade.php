@extends('layouts.main')

@php
    // Helper function สำหรับสร้าง URL ลิงก์ Sort (ก๊อปปี้มาจากหน้า Location ตามที่คุณต้องการ)
    function sortableUrl($column, $currentSortColumn, $currentSortDirection)
    {
        // หากคลิกคอลัมน์เดิม ให้สลับทิศทาง (asc/desc)
        if ($column === $currentSortColumn) {
            $direction = $currentSortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            // หากคลิกคอลัมน์ใหม่ ให้เริ่มต้นด้วย 'asc'
            $direction = 'asc';
        }

        // ใช้ request()->except('page') เพื่อไม่ส่งค่า page กลับไปในการ Sort ครั้งแรก
        // และใช้ request()->query() เพื่อรักษา Query Parameter อื่นๆ (เช่น search, filter)
        return request()->fullUrlWithQuery(
            array_merge(request()->except(['page', 'sort', 'direction']), [
                'sort' => $column,
                'direction' => $direction,
            ]),
        );
    }
@endphp

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('user_manage') }}" class="text-white">ข้อมูลผู้ใช้งานและสิทธิ์การใช้งาน</a>
    </div>
</div>

<div class="p-4">
    <h2 class="text-gray-800 text-lg font-bold hidden md:block">จัดการข้อมูลผู้ใช้งานและสิทธิ์การใช้งาน</h2>
</div>

@if(session('success'))
<div class="px-4 mb-4">
    <div class="p-4 text-green-700 bg-green-100 rounded-lg" role="alert">
        <span class="font-medium">สำเร็จ!</span> {{ session('success') }}
    </div>
</div>
@endif

<div class="px-4 mb-6 bg-gray-100 rounded-lg">
    <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
        <form action="{{ route('user_manage') }}" method="GET" class="flex flex-col w-full md:flex-row md:w-auto flex-1">
            <div class="relative w-full md:w-96">
                <input type="text" name="search" value="{{ request('search') }}"
                    class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-4 p-2.5"
                    placeholder="ค้นหาผู้ใช้งาน (ชื่อ, อีเมล)">
                
                <input type="hidden" name="sort" value="{{ request('sort') }}">
                <input type="hidden" name="direction" value="{{ request('direction') }}">

                <button type="submit" class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer border-none bg-transparent">
                    <svg class="w-5 h-5 text-gray-500 hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </div>
        </form>

        <div class="flex items-center justify-end gap-2">
            <a href="{{ route('add_user') }}"
                class="text-blue-600 bg-white border border-blue-600 hover:bg-blue-400 hover:text-white font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center transition-colors">
                <svg class="w-6 h-6 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5" />
                </svg>
                เพิ่มผู้ใช้งาน
            </a>
        </div>
    </div>
</div>

<div class="px-4 pb-8">
    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left rtl:text-right text-gray-700">
            
            <thead class="text-sm text-gray-800 bg-yellow-300 border-b border-default-medium">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                        <div class="flex items-center justify-center">
                            ลำดับที่
                            <a href="{{ sortableUrl('created_at', request('sort'), request('direction')) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    @if (request('sort') == 'created_at' && request('direction') == 'asc')
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>

                    <th scope="col" class="px-4 py-3 font-medium text-heading min-w-[150px]">
                        <div class="flex items-center">
                            ชื่อ-นามสกุล
                            <a href="{{ sortableUrl('name', request('sort'), request('direction')) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    @if (request('sort') == 'name' && request('direction') == 'asc')
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>

                    <th scope="col" class="px-4 py-3 font-medium text-heading">
                        <div class="flex items-center">
                            Email
                            <a href="{{ sortableUrl('email', request('sort'), request('direction')) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    @if (request('sort') == 'email' && request('direction') == 'asc')
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>

                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center">
                            คณะ/หน่วยงาน
                            <a href="{{ sortableUrl('faculty', request('sort'), request('direction')) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    @if (request('sort') == 'faculty' && request('direction') == 'asc')
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>

                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center">
                            สถานะ
                            <a href="{{ sortableUrl('status', request('sort'), request('direction')) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    @if (request('sort') == 'status' && request('direction') == 'asc')
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>

                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center">
                            สิทธิ์การใช้งาน
                            <a href="{{ sortableUrl('role_id', request('sort'), request('direction')) }}">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    @if (request('sort') == 'role_id' && request('direction') == 'asc')
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15l4 4 4-4m0-6-4-4-4 4" />
                                    @else
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                    @endif
                                </svg>
                            </a>
                        </div>
                    </th>

                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center w-32">
                        จัดการ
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
                        {{ $user->information ? $user->information->title . ' ' . $user->information->firstname . ' ' . $user->information->lastname : '-' }}
                    </td>
                    <td class="px-4 py-4 text-gray-600">{{ $user->email }}</td>
                    <td class="px-4 py-4 text-center">
                        {{ $user->information ? ($user->information->institute ?? $user->information->faculty_id ?? '-') : '-' }}
                    </td>
                    <td class="px-4 py-4 text-center">{{ $user->status }}</td>
                    <td class="px-4 py-4 text-center">
                        @if($user->role_id == 1) SuperAdmin
                        @elseif($user->role_id == 2) Admin
                        @else User
                        @endif
                    </td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex items-center justify-center gap-3 text-sm whitespace-nowrap">
                            <a href="{{ route('user.edit', ['username' => $user->username]) }}" class="text-blue-600 hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                แก้ไข
                            </a>
                            <span class="text-gray-300">|</span>
                            
                            <button type="button" 
                                onclick="openDeleteModal('{{ route('user.destroy', $user->username) }}')"
                                class="text-red-600 hover:underline flex items-center gap-1 border-none bg-transparent cursor-pointer p-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                ลบ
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
        <nav class="flex items-center flex-column flex-wrap md:flex-row justify-between p-4" aria-label="Table navigation">
            <span class="text-sm font-normal text-body mb-4 md:mb-0 block w-full md:inline md:w-auto">
                กำลังแสดงผล
                <span class="font-semibold text-heading">{{ $users->firstItem() }}</span>
                -
                <span class="font-semibold text-heading">{{ $users->lastItem() }}</span>
                จาก
                <span class="font-semibold text-heading">{{ $users->total() }}</span>
            </span>
            {{ $users->links('pagination::tailwind') }}
        </nav>
    </div>
    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>

@include('components.User_Management.delete_user_modal')

<script>
    function openDeleteModal(actionUrl) {
        const modal = document.getElementById('deleteUserModal'); 
        const form = modal.querySelector('form');
        
        if (form) {
            form.action = actionUrl; 
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    document.querySelectorAll('[data-modal-hide="deleteUserModal"]').forEach(button => {
        button.addEventListener('click', () => {
            const modal = document.getElementById('deleteUserModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });
    });
</script>

@endsection