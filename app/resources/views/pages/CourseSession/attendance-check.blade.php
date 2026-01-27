@extends('layouts.main')

@section('content')
{{-- 1. ประกาศ x-data เพื่อคุม State ของ QR Code ทั้งหน้า --}}
<div x-data="qrSystem({ 
    sessionId: 'test-session', 
    checkPoints: [], 
    csrfToken: '' 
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

{{-- Script Logic ของ QR System --}}
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('qrSystem', (config) => ({
            isOpen: false,
            isLoading: false,
            hasActiveQR: false,
            
            // --- [MOCK 1] จำลองข้อมูล Dropdown ---
            // ของจริง: ใช้ config.checkPoints
            checkPoints: [
                { id: 1, name: 'เช็คชื่อช่วงเช้า (เข้าแถว)' },
                { id: 2, name: 'เช็คชื่อก่อนเข้าเรียน' },
                { id: 3, name: 'เช็คชื่อหลังเลิกเรียน' }
            ], 
            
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

            openModal() {
                this.isOpen = true;
                // this.checkActiveSession(); // <--- [COMMENT OUT] ปิดการเช็ค Server ชั่วคราว
            },

            closeModal() {
                this.isOpen = false;
            },

            async checkActiveSession() {
                // ข้ามไปก่อนตอน Test UI
            },

            // --- [MOCK 2] จำลองการสร้าง QR Code ---
            async generateQR() {
                if(!this.form.check_point_id) return alert('กรุณาเลือกครั้งที่เช็คชื่อ (Test Mode)');
                
                this.isLoading = true;

                // จำลอง Delay เหมือนโหลดจาก Server 1 วินาที
                setTimeout(() => {
                    
                    // สร้าง Mock Data ตอบกลับมา
                    const mockResponse = {
                        qr_image: `
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="200" height="200" fill="currentColor">
                                <path d="M10 10h30v30h-30zM50 10h30v30h-30zM10 50h30v30h-30z" fill="black"/>
                                <rect x="15" y="15" width="20" height="20" fill="white"/>
                                <rect x="55" y="15" width="20" height="20" fill="white"/>
                                <rect x="15" y="55" width="20" height="20" fill="white"/>
                                <rect x="20" y="20" width="10" height="10" fill="black"/>
                                <rect x="60" y="20" width="10" height="10" fill="black"/>
                                <rect x="20" y="60" width="10" height="10" fill="black"/>
                                <path d="M50 50h10v10h-10zM70 50h10v10h-10zM50 70h10v10h-10zM70 70h10v10h-10z" fill="black"/>
                            </svg>
                        `, // รูป QR ปลอมๆ
                        check_point_name: this.checkPoints.find(c => c.id == this.form.check_point_id).name,
                        expires_at: new Date(new Date().getTime() + (this.form.minutes * 60000)) // หมดอายุในอีก X นาทีตามที่เลือก
                    };

                    this.setupActiveState(mockResponse);
                    this.isLoading = false;

                }, 800); 
            },

            // --- [MOCK 3] จำลองการกดจบ Session ---
            async stopSession() {
                if(!confirm('ต้องการจบการเช็คชื่อนี้ใช่หรือไม่? (Test Mode)')) return;
                
                // ไม่ต้องยิง API
                this.hasActiveQR = false;
                clearInterval(this.timerInterval);
                this.timerDisplay = '00:00';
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
                
                this.timerInterval = setInterval(() => {
                    const now = new Date().getTime();
                    const distance = this.activeData.expiryTime - now;

                    if (distance < 0) {
                        clearInterval(this.timerInterval);
                        this.timerDisplay = "หมดเวลา";
                        return;
                    }

                    const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const s = Math.floor((distance % (1000 * 60)) / 1000);
                    this.timerDisplay = `${m}:${s < 10 ? '0' + s : s}`;
                }, 1000);
            }
        }));
    });
</script>
@endsection