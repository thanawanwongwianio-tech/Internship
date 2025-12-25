@extends('layouts.main')

@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-gray-400">การจัดการ / </span>
            <a href="{{ route('location') }}" class="text-white">สถานที่อบรม</a>
        </div>
    </div>

    <div class="p-4">
        <h2 class="text-gray-800 text-lg font-bold hidden md:block">ประเภทการอบรม</h2>
    </div>

    <!-- Livewire Component สำหรับตารางสถานที่อบรม -->
    <div>
        <livewire:location-table />
    </div>
    
    @include('pages.Location.dialogAddlocation')

    {{-- ส่วนของ อัปเดต toggle สถานะ --}}
    <script>
        document.addEventListener("change", function(e) {
            if (e.target.classList.contains("toggle-switch")) {

                let id = e.target.dataset.id;

                fetch("/location/toggle/" + id, {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Content-Type": "application/json",
                        },
                    })
                    .then(res => res.json())
                    .then(data => {
                        console.log("Status updated:", data.status);
                    })
                    .catch(err => console.error(err));
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForm = document.getElementById('deleteForm');
            const deleteUrl = '{{ route('location.destroy', ['id' => '__id__']) }}';

            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const locationId = this.dataset.locationId || this.getAttribute(
                        'data-location-id') || this.getAttribute('data-course-id');
                    if (!locationId) return;
                    const finalUrl = deleteUrl.replace('__id__', locationId);
                    deleteForm.setAttribute('action', finalUrl);

                    // show modal
                    const modal = document.getElementById('popup-location-modal');
                    if (modal) {
                        modal.classList.remove('hidden');
                        document.body.style.overflow = 'hidden';
                    }
                });
            });
            // hide modal when clicking data-modal-hide or clicking outside
            document.addEventListener('click', function(e) {
                const closeBtn = e.target.closest('[data-modal-hide="popup-location-modal"]');
                const modal = document.getElementById('popup-location-modal');
                if (closeBtn && modal) {
                    modal.classList.add('hidden');
                    document.body.style.overflow = '';
                }
                // clicking the backdrop directly (id or class) - fallback
                if (e.target.id === 'popup-location-modal' && modal) {
                    modal.classList.add('hidden');
                    document.body.style.overflow = '';
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    const modal = document.getElementById('popup-location-modal');
                    if (modal && !modal.classList.contains('hidden')) {
                        modal.classList.add('hidden');
                        document.body.style.overflow = '';
                    }
                }
            });
        });
    </script>

    @include('components.Location.delete-location-modal')
@endsection
