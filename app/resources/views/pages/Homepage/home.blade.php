@extends('layouts.main')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script>

@section('content')
    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-white">{{ __('messages.home') }}</span>
        </div>
    </div>
    
    <!-- livewire component สำหรับการ์ดการอบรม -->
    <div id="training-container">
        @livewire('home.training-card')
    </div>


    {{-- <script>
        const searchInput = document.getElementById('search');
        const startInput = document.getElementById('date_start');
        const endInput = document.getElementById('date_end');

        function fetchSessions() {
            const search = searchInput.value;
            const start = startInput.value;
            const end = endInput.value;

            const params = new URLSearchParams({
                search: search,
                start_date: start,
                end_date: end
            });

            fetch(`/?${params.toString()}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    document.getElementById('session-list').innerHTML =
                        doc.getElementById('session-list').innerHTML;

                    document.getElementById('pagination').innerHTML =
                        doc.getElementById('pagination').innerHTML;
                });

        }

        searchInput.addEventListener('keyup', fetchSessions);
        startInput.addEventListener('change', fetchSessions);
        endInput.addEventListener('change', fetchSessions);
    </script> --}}
    <script>
        const searchInput = document.getElementById('search');
        const startInput = document.getElementById('date_start');
        const endInput = document.getElementById('date_end');

        let startPicker, endPicker;

        function initThaiPicker(input) {
            return flatpickr(input, {
                locale: 'th',
                dateFormat: "Y-m-d", // ส่ง backend = ค.ศ.
                altInput: true,
                altFormat: "d F", // ❗ ไม่ให้ Flatpickr ใส่ปี
                allowInput: true,

                onReady: function(_, __, instance) {
                    updateThaiYear(instance);
                    updateAltInputToThaiYear(instance);
                },
                onChange: function(_, __, instance) {
                    updateThaiYear(instance);
                    updateAltInputToThaiYear(instance);
                    fetchSessions();
                },
                onMonthChange: function(_, __, instance) {
                    updateThaiYear(instance);
                },
                onYearChange: function(_, __, instance) {
                    updateThaiYear(instance);
                }
            });
        }

        // 🔹 แปลงปีหัวปฏิทินเป็น พ.ศ.
        function updateThaiYear(instance) {
            const yearEl = instance.calendarContainer.querySelector(
                ".flatpickr-current-month input.cur-year"
            );
            if (yearEl) {
                yearEl.value = instance.currentYear + 543;
            }
        }

        // 🔹 แปลงปีในช่อง input เป็น พ.ศ. (แค่รอบเดียว!)
        function updateAltInputToThaiYear(instance) {
            if (!instance.selectedDates[0]) return;

            const d = instance.selectedDates[0];
            const day = d.getDate();
            const month = d.toLocaleString('th-TH', {
                month: 'long'
            });
            const year = d.getFullYear() + 543;

            instance.altInput.value = `${day} ${month} ${year}`;
        }

        startPicker = initThaiPicker(startInput);
        endPicker = initThaiPicker(endInput);

        // ปุ่มล้าง
        document.getElementById('clear_start').addEventListener('click', () => {
            startPicker.clear();
            fetchSessions();
        });

        document.getElementById('clear_end').addEventListener('click', () => {
            endPicker.clear();
            fetchSessions();
        });

        function fetchSessions() {
            const search = searchInput.value;
            const start = startInput.value;
            const end = endInput.value;

            const params = new URLSearchParams({
                search: search,
                start_date: start,
                end_date: end
            });

            fetch(`/?${params.toString()}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    document.getElementById('session-list').innerHTML =
                        doc.getElementById('session-list').innerHTML;

                    document.getElementById('pagination').innerHTML =
                        doc.getElementById('pagination').innerHTML;
                });
        }

        searchInput.addEventListener('keyup', fetchSessions);
    </script>
@endsection
