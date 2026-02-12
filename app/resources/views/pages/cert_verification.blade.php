<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
     @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตรวจสอบวุฒิบัตร | Verification</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 flex flex-col h-screen relative">

    @include('layouts.header-auth')



    {{-- 2. Main Content (แบ่งครึ่ง ซ้าย-ขวา เต็มพื้นที่ที่เหลือ) --}}
    <div class="flex-1 flex flex-col md:flex-row overflow-hidden relative">
        
        {{-- [ฝั่งซ้าย] ข้อมูล (Scroll ได้ถ้าเนื้อหายาว) --}}
        <div class="w-full md:w-5/12 lg:w-4/12 bg-white border-r border-gray-200 overflow-y-auto custom-scrollbar shadow-lg z-10">
            <div class="p-6 md:p-8 space-y-6">
                
                {{-- กล่องสถานะ --}}
                <div class="bg-green-50 rounded-lg p-4 border border-green-200 flex items-start gap-3">
                    <div class="bg-green-100 p-2 rounded-full text-green-600 mt-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-green-800 font-bold text-lg">Verified Certificate</h2>
                        <p class="text-green-600 text-sm">เอกสารนี้ได้รับการตรวจสอบแล้วว่าถูกต้อง</p>
                    </div>
                </div>

                {{-- รายละเอียด --}}
                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">
                            มอบให้แก่ (Awarded to)
                        </label>
                        <div class="text-xl md:text-2xl font-bold text-gray-800">
                            {{ $cert->fullname_on_cert }}
                        </div>
                    </div>

                    <div class="h-px bg-gray-100"></div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">
                            หลักสูตร (Course)
                        </label>
                        <div class="text-base font-semibold text-gray-700">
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
                            {{ \Carbon\Carbon::parse($cert->issue_date)->locale($cert->language == 'en' ? 'en' : 'th')->translatedFormat('j F Y') }}
                            @if($cert->language != 'en')
                                ({{ \Carbon\Carbon::parse($cert->issue_date)->addYears(543)->year }})
                            @endif
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <label class="block text-xs font-medium text-gray-500 mb-1">
                            Certificate Number
                        </label>
                        <div class="text-sm font-mono font-medium text-gray-700 select-all">
                            {{ $cert->cert_number }}
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- [ฝั่งขวา] PDF Viewer (เต็มพื้นที่) --}}
        <div class="w-full md:w-7/12 lg:w-8/12 bg-gray-500 relative flex items-center justify-center">
            
            {{-- Loading Spinner --}}
            <div class="absolute inset-0 flex items-center justify-center z-0">
                <div class="animate-spin rounded-full h-12 w-12 border-4 border-gray-300 border-t-white"></div>
            </div>

            {{-- Iframe --}}
            <iframe 
                src="{{ route('enrollment.certificate', $cert->cert_number) }}#view=FitH&toolbar=0&navpanes=0" 
                class="w-full h-full relative z-10 shadow-inner"
                style="border: none;"
                title="Certificate PDF">
            </iframe>
        </div>

    </div>

</body>
</html>