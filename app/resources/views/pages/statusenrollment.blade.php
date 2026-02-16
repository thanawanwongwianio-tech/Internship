@extends('layouts.main')
@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-white">{{ __('messages.status_enrollment') }}</span>
        </div>
    </div>

    <div class="p-4">
        <div class="px-4 py-3 bg-white rounded-lg shadow-md flex items-center justify-between">
            <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">{{ __('messages.registration_results') }}</h2>
        </div>
    </div>

    <div class="px-4 py-4">

        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet">

        <livewire:status-enrollment-table />
        <div class="relative overflow-x-auto shadow-sm rounded-lg border border-gray-200">
        </div>
    </div>



    {{-- ส่วนของ cancel-dg  --}}
    <div id="cancelcourse-dg" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-50 backdrop-blur-sm">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white border border-gray-200 rounded-lg shadow-sm p-4 md:p-6">
                {{-- ปุ่มกากบาท (X) มุมขวาบน --}}
                {{-- data-modal-hide="confirm-delete-modal": กดแล้วสั่งปิด Modal ตัวนี้ --}}
                <button type="button"
                    class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                    data-modal-hide="cancelcourse-dg">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
                <div class="p-4 md:p-5 text-center">
                    {{-- ไอคอนตกใจตรงกลาง --}}
                    <svg class="mx-auto mb-4 text-gray-400 w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <h3 class="mb-5 text-lg font-normal text-gray-500">{{ __('messages.confirm_cancel_enrollment') }}</h3>


                    <form id="cancel-form" method="POST">
                        @csrf
                        @method('PATCH')
                        {{-- เหตุผลการยกเลิก --}}
                        <div class="mb-4 text-left">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('messages.note') }} <span class="text-red-500">*</span>
                            </label>
                            <textarea name="note" rows="3" required
                                class="w-full rounded-lg border border-gray-300 text-sm p-2.5 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="{{ __('messages.note_placeholder') }}"></textarea>
                        </div>

                        {{-- ใครเป็นคนยกเลิก --}}
                        <input type="hidden" name="cancel_by" value="user">
                        <div class="flex items-center justify-center gap-4">
                            <button type="submit"
                                class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-bold rounded-lg text-sm px-8 py-2.5 text-center shadow-md">
                                {{ __('messages.Yes') }}
                            </button>
                            <button type="button" data-modal-hide="cancelcourse-dg"
                                class="text-white bg-red-500 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-bold rounded-lg text-sm px-8 py-2.5 text-center shadow-md">
                                {{ __('messages.No') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.open-cancel-modal').forEach(button => {
            button.addEventListener('click', function() {
                const enrollmentId = this.dataset.enrollmentId;
                const form = document.getElementById('cancel-form');

                form.action = `/enrollment/${enrollmentId}/cancel`;
            });
        });
    </script>

    <div id="detailcourse-dg" tabindex="-1" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="relative bg-white rounded-lg shadow-lg w-full max-w-2xl p-6">

            {{-- ปุ่มปิด --}}
            <button type="button" class="absolute top-3 right-3 text-gray-400 hover:text-gray-700"
                data-modal-hide="detailcourse-dg">
                ✕
            </button>

            <h3 id="dc-title" class="text-xl font-semibold text-center mb-6">
                ชื่อหลักสูตร
            </h3>

            <div class="space-y-3 text-sm">
                <div class="flex">
                    <span class="w-28 font-medium">{{ __('messages.Description') }} :</span>
                    <span id="dc-desc">-</span>
                </div>

                <div class="flex">
                    <span class="w-28 font-medium">{{ __('messages.Instructor') }} :</span>
                    <span id="dc-instructor">-</span>
                </div>

                <div class="flex">
                    <span class="w-28 font-medium">{{ __('messages.Location') }} :</span>
                    <span id="dc-location">-</span>
                </div>

                <div class="flex">
                    <span class="w-28 font-medium">{{ __('messages.Link') }} :</span>
                    <a id="dc-link" href="#" target="_blank" class="text-blue-600 hover:underline">-</a>
                </div>

                <div class="flex">
                    <span class="w-28 font-medium">{{ __('messages.DateStart') }} :</span>
                    <span id="dc-start">-</span>
                </div>

                <div class="flex">
                    <span class="w-28 font-medium">{{ __('messages.DateEnd') }} :</span>
                    <span id="dc-end">-</span>
                </div>

                <div id="cancel-wrapper" class="hidden">
                    <div class="mb-2">
                        <span class="font-medium text-red-700">{{ __('messages.note') }} :</span>
                        <span id="cancel-note" class="text-gray-700"></span>
                        <span class="font-medium text-red-700">{{ __('status.by') }} : </span>
                        <span id="cancel-by"></span>
                    </div>

                    {{-- <div class="text-xs text-gray-500">
        By <span id="cancel-by"></span>
    </div> --}}
                </div>


            </div>
        </div>
    </div>
    <script>
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.open-detail-modal');
            if (!btn) return;

            document.getElementById('dc-title').textContent = btn.dataset.courseName;
            document.getElementById('dc-desc').textContent = btn.dataset.courseDesc;
            document.getElementById('dc-instructor').textContent = btn.dataset.courseInstructor;
            document.getElementById('dc-location').textContent = btn.dataset.location;

            const linkEl = document.getElementById('dc-link');
            if (btn.dataset.link && btn.dataset.link !== '-') {
                linkEl.href = btn.dataset.link;
                linkEl.textContent = btn.dataset.link;
            } else {
                linkEl.textContent = '-';
                linkEl.removeAttribute('href');
            }

            document.getElementById('dc-start').textContent = btn.dataset.start;
            document.getElementById('dc-end').textContent = btn.dataset.end;
            const status = btn.dataset.status;
            const note = btn.dataset.note;
            const cancelBy = btn.dataset.cancelBy;

            const cancelBox = document.getElementById('cancel-info');
            const wrapper = document.getElementById('cancel-wrapper');

            document.getElementById('cancel-by').innerText =
                cancelBy === 'admin' ? 'Admin' : 'User';

            // เงื่อนไข: แสดงเฉพาะสถานะ "ยกเลิก"
            // ซ่อนก่อนทุกครั้ง
            wrapper.classList.add('hidden');

            if (status === '3') {
                document.getElementById('cancel-note').innerText = note || '-';
                document.getElementById('cancel-by').innerText = cancelBy || '-';

                wrapper.classList.remove('hidden');
            }

            // เปิด dialog (ถ้าใช้ Flowbite)
            document.getElementById('detail-modal').classList.remove('hidden');
        });

        function closeDetailModal() {
            document.getElementById('detail-modal').classList.add('hidden');

            // reset cancel info
            document.getElementById('cancel-info').classList.add('hidden');
            document.getElementById('cancel-note').textContent = '';
            document.getElementById('cancel-by').textContent = '';
        }
    </script>
@endsection
