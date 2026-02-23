@extends('layouts.main')

@section('content')
<div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('location') }}" class="text-white">สถานที่อบรม</a>
    </div>
</div>

<div class="p-4">
    <div class="px-4 py-3 bg-white rounded-lg shadow-md flex items-center justify-between">
        <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">จัดการสถานที่อบรม</h2>
    </div>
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
<div id="scheduleModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeScheduleModal()"></div>

    <div class="relative bg-white w-full max-w-3xl rounded-lg p-6 shadow-xl">
        <div class="flex justify-between mb-4">
            <h3 class="text-lg font-semibold">
                ตารางการใช้สถานที่: <span id="roomName"></span>
            </h3>
            <button onclick="closeScheduleModal()" class="text-gray-500 hover:text-gray-800 transition">✖</button>
        </div>

        <table class="w-full text-sm border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">วันที่</th>
                    <th class="px-4 py-2">ถึงวันที่</th>
                    <th class="px-4 py-2">หลักสูตร</th>
                </tr>
            </thead>
            <tbody id="scheduleBody">
                <tr>
                    <td colspan="3" class="text-center py-6 text-gray-500">
                        กรุณาเลือกสถานที่เพื่อดูตารางการใช้งาน
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<script>
function openScheduleModal(locationId, roomName) {
    document.getElementById('roomName').innerText = roomName;
    document.getElementById('scheduleModal').classList.remove('hidden');

    const body = document.getElementById('scheduleBody');
    body.innerHTML = `<tr>
        <td colspan="3" class="text-center py-6">กำลังโหลด...</td>
    </tr>`;

    fetch(`/locations/${locationId}/schedule`)
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                body.innerHTML = `
                    <tr>
                        <td colspan="3" class="text-center py-6 text-green-600">
                            ไม่มีการใช้งาน
                        </td>
                    </tr>`;
                return;
            }

            body.innerHTML = '';
            data.forEach(row => {
                body.innerHTML += `
                    <tr class="border-t">
                        <td class="px-4 py-2">${row.start}</td>
                        <td class="px-4 py-2">${row.end}</td>
                        <td class="px-4 py-2 font-medium">${row.course}</td>
                    </tr>`;
            });
        });
}

function closeScheduleModal() {
    document.getElementById('scheduleModal').classList.add('hidden');
    document.getElementById('scheduleBody').innerHTML = '';
}
</script>

@include('components.Location.delete-location-modal')
@endsection
