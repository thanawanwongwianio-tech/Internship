@extends('layouts.main')

@section('content')
{{-- 1. อัปเดต x-data: รับข้อมูลจริงจาก Controller ผ่าน Blade --}}
<div x-data="qrSystem({ 
    sessionId: '{{ $session->course_session_id }}', 
    {{-- แปลง Collection PHP เป็น JSON Array ให้ JS ใช้ --}}
    checkPoints: {{ $session->checkPoints->map(fn($cp) => [
        'id' => $cp->check_point_id, 
        'name' => 'จุดเช็คชื่อที่ ' . $cp->sequence_number
    ])->toJson() }}, 
    csrfToken: '{{ csrf_token() }}' 
})" class="relative">

    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-gray-400">การจัดการ / </span>
            <a href="{{ route('course-session.index') }}" class="text-gray-400 hover:text-white transition">การอบรม /
            </a>
            <a href="{{ route('course-session.show', $session->course_session_id) }}"
                class="text-gray-400 hover:text-white transition">รายละเอียดการอบรม / </a>
            <a href="{{ route('course-session.attendance-check', $session->course_session_id) }}"
                class="text-white">เช็คชื่อผู้เข้าอบรม</a>
        </div>
    </div>

    <div class="px-4 lg:px-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-4 mt-4">
            <a href="{{ route('course-session.show', $session->course_session_id) }}"
                class="flex items-center gap-2 bg-white border border-red-500 text-red-500 hover:bg-red-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                ย้อนกลับ
            </a>

            <div class="flex flex-wrap items-center gap-2">

                <!-- <button type="button" data-modal-target="create-qr-modal" data-modal-toggle="create-qr-modal"
                    class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                    <svg class="w-6 h-6 text-blue-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 17h6m-3 3v-6M4.857 4h4.286c.473 0 .857.384.857.857v4.286a.857.857 0 0 1-.857.857H4.857A.857.857 0 0 1 4 9.143V4.857C4 4.384 4.384 4 4.857 4Zm10 0h4.286c.473 0 .857.384.857.857v4.286a.857.857 0 0 1-.857.857h-4.286A.857.857 0 0 1 14 9.143V4.857c0-.473.384-.857.857-.857Zm-10 10h4.286c.473 0 .857.384.857.857v4.286a.857.857 0 0 1-.857.857H4.857A.857.857 0 0 1 4 19.143v-4.286c0-.473.384-.857.857-.857Z" />
                    </svg>
                    สร้าง QR โค้ดเช็คชื่อ
                </button> -->
                <button @click="openModal()" type="button"
                    class="flex items-center gap-2 bg-white border border-blue-500 text-blue-500 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition shadow-sm">
                    <svg class="w-6 h-6 text-blue-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                            d="M4 4h6v6H4V4Zm10 10h6v6h-6v-6Zm0-10h6v6h-6V4Zm-4 10h.01v.01H10V14Zm0 4h.01v.01H10V18Zm-3 2h.01v.01H7V20Zm0-4h.01v.01H7V16Zm-3 2h.01v.01H4V18Zm0-4h.01v.01H4V14Z" />
                        <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01v.01H7V7Zm10 10h.01v.01H17V17Z" />
                    </svg>
                    จัดการ QR Code เช็คชื่อ
                </button>
            </div>
        </div>

        <div class="px-4 py-3 mb-4 bg-white rounded-lg shadow-md flex items-center justify-between">
            <h2 class="text-gray-800 text-lg font-bold hidden md:block">เช็คชื่อผู้เข้าอบรม หลักสูตร
                {{ $session->course->course_name_th }}
            </h2>
        </div>

        <!-- Livewire Component: ตารางเช็คชื่อ -->
        <div>
            <livewire:attendance-table :courseSessionId="$session->course_session_id" />
        </div>

    </div>

    {{-- 3. แทรก Modal Component ไว้ท้ายสุด --}}
    @include('components.Attendance.qr-manager-modal') 

</div> 
{{-- ปิด div x-data หลัก --}}
    <script>
        function submitAttendance(button, enrollmentId, checkPointId) {
            const originalContent = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<span class="animate-pulse">กำลังบันทึก...</span>';

            fetch("{{ route('attendance.mark') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    enrollment_id: enrollmentId,
                    check_point_id: checkPointId
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // 1. เปลี่ยนปุ่มเป็นสถานะเช็คแล้ว
                        const container = button.parentElement;
                        container.innerHTML = `
                        <div class="flex flex-col items-center text-green-600 animate-bounce">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span class="text-[10px] font-bold">${data.attendance.timestamp}</span>
                        </div>
                    `;

                        // 2. อัปเดต Progress ใน Alpine.js ทันที
                        // หา element ที่มี x-data (คือ tbody) แล้วเข้าถึงตัวแปร checkedCount
                        const alpineRoot = container.closest('[x-data]');
                        if (alpineRoot && alpineRoot.__x) {
                            alpineRoot.__x.$data.checkedCount = data.current_count;
                        } else if (window.Alpine) {
                            // สำหรับ Alpine v3
                            Alpine.$data(alpineRoot).checkedCount = data.current_count;
                        }
                    } else {
                        alert(data.message);
                        button.disabled = false;
                        button.innerHTML = originalContent;
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("ไม่สามารถเชื่อมต่อกับ Server ได้");
                    button.disabled = false;
                    button.innerHTML = originalContent;
                });
        }
    </script>

{{-- Script Logic ของ QR System (อัปเดตใหม่ให้ต่อ API) --}}
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('qrSystem', (config) => ({
            isOpen: false,
            isLoading: false,
            hasActiveQR: false,
            
            checkPoints: config.checkPoints, 
            
            form: {
                minutes: 15,
                check_point_id: '' 
            },
            
            activeData: {
                qrImage: '',
                checkPointName: '',
                expiryTime: null
            },
            
            timerDisplay: '00:00',
            timerInterval: null,

            init() {
                // ✅ ฟังชั่นพิเศษของ Alpine: เฝ้าดูตัวแปร form.check_point_id
                // ถ้ามีการเลือกค่าใหม่ ให้รันฟังก์ชัน checkActiveQR ทันที
                this.$watch('form.check_point_id', (value) => {
                    if (value) {
                        this.checkActiveQR(value);
                    } else {
                        this.hasActiveQR = false; // ถ้าเลือกค่าว่าง ก็รีเซ็ต
                    }
                });
            },

            openModal() {
                this.isOpen = true;
                // ถ้าเคยเลือกค้างไว้ ให้เช็คใหม่อีกรอบตอนเปิด Modal
                if (this.form.check_point_id) {
                    this.checkActiveQR(this.form.check_point_id);
                }
            },

            closeModal() {
                this.isOpen = false;
            },

            // --- 🟢 ฟังก์ชันใหม่: กู้คืนสถานะ QR ---
            async checkActiveQR(id) {
                this.isLoading = true;
                try {
                    // ยิงไปถาม Server ว่าจุดนี้มี QR ค้างอยู่ไหม
                    const url = "{{ route('attendance.qr.active', ':id') }}".replace(':id', id);
                    const response = await fetch(url); // แก้ URL ให้ตรงกับ Route ของคุณถ้ามี Prefix
                    const data = await response.json();

                    if (data.active) {
                        // ถ้ามี -> Restore สถานะกลับมาเลย
                        this.form.minutes = data.minutes_setting; // คืนค่านาทีที่เคยตั้ง
                        this.setupActiveState(data);
                    } else {
                        // ถ้าไม่มี -> เข้าสู่โหมดสร้างใหม่
                        this.hasActiveQR = false;
                        clearInterval(this.timerInterval);
                    }
                } catch (error) {
                    console.error("Error checking active QR:", error);
                } finally {
                    this.isLoading = false;
                }
            },

            async generateQR() {
                if(!this.form.check_point_id) return alert('กรุณาเลือกรอบการเช็คชื่อ');
                
                this.isLoading = true;

                try {
                    const response = await fetch("{{ route('attendance.qr.generate') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": config.csrfToken
                        },
                        body: JSON.stringify({
                            check_point_id: this.form.check_point_id,
                            minutes: this.form.minutes
                        })
                    });

                    const data = await response.json();

                    if(data.success) {
                        this.setupActiveState(data);
                    } else {
                        alert('เกิดข้อผิดพลาด: ' + (data.message || 'ไม่สามารถสร้าง QR Code ได้'));
                    }

                } catch (error) {
                    console.error(error);
                    alert('เกิดข้อผิดพลาดในการเชื่อมต่อ');
                } finally {
                    this.isLoading = false;
                }
            },

            async stopSession() {
                if(!confirm('ต้องการปิดรับการเช็คชื่อด้วย QR Code นี้ใช่หรือไม่?')) return;
                
                try {
                    await fetch("{{ route('attendance.qr.stop') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": config.csrfToken
                        },
                        body: JSON.stringify({
                            check_point_id: this.form.check_point_id
                        })
                    });
                } catch (error) {
                    console.error("Warning: Could not stop session on server", error);
                }

                this.hasActiveQR = false;
                clearInterval(this.timerInterval);
                this.timerDisplay = '00:00';
                
                // เช็คสถานะใหม่ทันที เพื่อความชัวร์
                this.checkActiveQR(this.form.check_point_id);
            },

            setupActiveState(data) {
                this.hasActiveQR = true;
                this.activeData.qrImage = data.qr_image; 
                this.activeData.checkPointName = data.check_point_name;
                this.activeData.expiryTime = new Date(data.expires_at).getTime();
                
                this.startTimer();
            },

            startTimer() {
                if (this.timerInterval) clearInterval(this.timerInterval);
                this.updateTime();
                this.timerInterval = setInterval(() => {
                    this.updateTime();
                }, 1000);
            },

            updateTime() {
                const now = new Date().getTime();
                const distance = this.activeData.expiryTime - now;

                if (distance < 0) {
                    clearInterval(this.timerInterval);
                    this.timerDisplay = "หมดเวลา";
                    // อาจจะเพิ่ม logic ให้มันรีเฟรช UI อัตโนมัติว่า QR หมดอายุแล้ว
                    return;
                }

                const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((distance % (1000 * 60)) / 1000);
                this.timerDisplay = `${m}:${s < 10 ? '0' + s : s}`;
            }
        }));
    });
</script>
@endsection