@extends('layouts.main')

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <a href="#" class="text-gray-400">การจัดการ / </a>
        <a href="{{ route('course.index') }}" class="text-white">หลักสูตรอบรม</a>
    </div>
</div>

<div class="p-4">
    <div class="px-4 py-3 bg-white rounded-lg shadow-md flex items-center justify-between">
        <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">จัดการหลักสูตรอบรม</h2>
    </div>
</div>

<!-- Livewire Component สำหรับตารางหลักสูตรอบรม -->
<div>
    <livewire:course-table />
</div>

@include('components.Course.delete-modal')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteForm = document.getElementById('deleteCourseForm');

        // *** กำหนด ID Placeholder ให้ง่ายและแน่นอน ***
        const deleteUrl = '{{ route("course.destroy", ["id" => "__id__"]) }}'; 

        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function () {
                const courseId = this.getAttribute('data-course-id');
                
                // *** แทนที่ Placeholder ที่แน่นอนด้วย ID ***
                const finalUrl = deleteUrl.replace('__id__', courseId);
                
                deleteForm.setAttribute('action', finalUrl);
            });
        });
    });
</script>

@endsection