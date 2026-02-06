@extends('layouts.main')

@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-gray-400">{{ __('manages.manage') }} / </span>
            <a href="{{ route('user_manage') }}" class="text-white">{{ __('manages.manageuserandrole') }} </a>
        </div>
    </div>

    <div class="p-4">
        <div class="px-4 py-3 bg-white rounded-lg shadow-md flex items-center justify-between">
            <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">{{ __('manages.manageuserandrole_title') }}
            </h2>
        </div>
    </div>

    @if (session('success'))
        <div class="px-4 mb-4">
            <div class="p-4 text-green-700 bg-green-100 rounded-lg" role="alert">
                <span class="font-medium">สำเร็จ!</span> {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- Livewire Component สำหรับตารางผู้ใช้งาน -->
    <div>
        <livewire:user-table />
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
