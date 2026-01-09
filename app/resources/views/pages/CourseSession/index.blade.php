@extends('layouts.main')

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('course-session.index') }}" class="text-white">รอบการอบรม</a>
    </div>
</div>

<div class="p-4">
    <div class="px-4 py-3 bg-white rounded-lg shadow-md flex items-center justify-between">
        <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">จัดการการอบรม</h2>
    </div>
</div>

<!-- Livewire Component สำหรับตารางรอบการอบรม -->
<div>
    <livewire:course-session-table />
</div>

@include('components.CourseSession.delete-modal')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteForm = document.getElementById('deleteCourseSessionForm');

        // *** กำหนด ID Placeholder ให้ง่ายและแน่นอน ***
        const deleteUrl = '{{ route("course-session.destroy", ["id" => "__id__"]) }}'; 

        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function () {
                const courseSessionId = this.getAttribute('data-course-id');
                
                // *** แทนที่ Placeholder ที่แน่นอนด้วย ID ***
                const finalUrl = deleteUrl.replace('__id__', courseSessionId);
                
                deleteForm.setAttribute('action', finalUrl);
            });
        });
    });
</script>
@endsection