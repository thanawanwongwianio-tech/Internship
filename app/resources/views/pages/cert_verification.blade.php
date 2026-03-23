<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ตรวจสอบวุฒิบัตร | Verification</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
        iframe {
            display: block; 
            width: 100%;
            height: 100%;
            border: none;
        }
    </style>
</head>
{{-- 
    [แก้ไขจุดสำคัญ] 
    - pt-16: ดันเนื้อหาลงมา 64px เพื่อไม่ให้โดน Header บัง (ถ้า Header สูงกว่านี้ให้เพิ่มเป็น pt-20 หรือ pt-24)
    - h-screen: บังคับให้ความสูงเท่ากับหน้าจอ 100%
--}}
<body class="bg-gray-100 flex flex-col h-screen overflow-hidden pt-16">

    {{-- 1. Header (บังคับ Fix ด้านบนสุด) --}}
    <header class="fixed top-0 left-0 w-full z-50 bg-white shadow-sm h-16">
        @include('layouts.header-auth')
    </header>

    {{-- 2. Main Content (เต็มพื้นที่ที่เหลือ) --}}
    <main class="flex-1 flex flex-col md:flex-row overflow-hidden w-full max-w-screen-2xl mx-auto relative z-0">
        
        {{-- [ฝั่งซ้าย] ข้อมูล (Scroll ได้อิสระ) --}}
        <div class="w-full md:w-5/12 lg:w-4/12 bg-white border-r border-gray-200 overflow-y-auto h-full z-10 relative custom-scrollbar">
            <div class="p-6 md:p-8 space-y-6 pb-20"> 
                
                {{-- กล่องสถานะ --}}
                <div class="bg-green-50 rounded-lg p-4 border border-green-200 flex items-start gap-3">
                    <div class="bg-green-100 p-2 rounded-full text-green-600 mt-1 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-green-800 font-bold text-lg leading-tight">Verified Certificate</h2>
                        <p class="text-green-600 text-sm mt-1">เอกสารนี้ได้รับการตรวจสอบแล้วว่าถูกต้อง</p>
                    </div>
                </div>

                {{-- รายละเอียด --}}
                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">
                            มอบให้แก่ (Awarded to)
                        </label>
                        <div class="text-xl md:text-2xl font-bold text-gray-800 break-words">
                            {{ $cert->fullname_on_cert }}
                        </div>
                    </div>

                    <div class="h-px bg-gray-100 w-full"></div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">
                            หลักสูตร (Course)
                        </label>
                        <div class="text-base font-semibold text-gray-700 leading-relaxed">
                            @if($cert->language == 'en')
                                {{ $enrollment->courseSession->course->course_name_en ?? $enrollment->courseSession->course->course_name_th }}
                            @else
                                {{ $enrollment->courseSession->course->course_name_th }}
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">
                            วันที่มอบวุฒิบัตร (Issued Date)
                        </label>
                        <div class="text-base text-gray-700">
                            @if($cert->language == 'en')
                                {{-- แบบ EN --}}
                                {{ \Carbon\Carbon::parse($cert->issue_date)->locale('en')->isoFormat('D MMMM YYYY') }}
                            @else
                                {{-- แบบ TH --}}
                                {{ \Carbon\Carbon::parse($cert->issue_date)->locale('th')->isoFormat('D MMMM') }} 
                                พ.ศ. {{ \Carbon\Carbon::parse($cert->issue_date)->addYears(543)->year }}
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">
                            Certificate Number
                        </label>
                        <div class="text-base font-semibold text-gray-700 leading-relaxed">
                            {{ $cert->cert_number }}
                        </div>
                    </div>

                    {{-- <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <label class="block text-xs font-medium text-gray-500 mb-1">
                            Certificate Number
                        </label>
                        <div class="text-sm font-mono font-medium text-gray-700 select-all break-all">
                            {{ $cert->cert_number }}
                        </div>
                    </div> --}}
                </div>

            </div>
        </div>

        {{-- [ฝั่งขวา] PDF Viewer (เต็มพื้นที่ที่เหลือ) --}}
        <div class="w-full md:w-7/12 lg:w-8/12 bg-gray-200 p-4 md:p-10 relative flex items-center justify-center h-full">
            
            {{-- Loading Spinner --}}
            <div class="absolute inset-0 flex items-center justify-center z-0">
                <div class="animate-spin rounded-full h-12 w-12 border-4 border-gray-400 border-t-transparent"></div>
            </div>

            {{-- 🟢 กรอบคุมสัดส่วน A4 แนวนอน (297:210) --}}
            <div class="relative w-full max-w-5xl aspect-[297/210] shadow-2xl overflow-hidden rounded-lg z-10 border border-gray-300">
                {{-- เปลี่ยนจาก view=FitH เป็น view=Fit เพื่อให้มันจัดพอดีกล่อง --}}
                <iframe 
                    src="{{ route('enrollment.certificate', $cert->cert_number) }}#view=Fit&toolbar=0&navpanes=0" 
                    class="absolute top-0 left-0 w-full h-full bg-white"
                    title="Certificate PDF">
                </iframe>
            </div>
        </div>

    </main>

</body>
</html>