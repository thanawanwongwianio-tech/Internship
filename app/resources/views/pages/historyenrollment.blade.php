@extends('layouts.main')
@section('content')

    <div id="content-header" class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
        <div class="text-md font-medium text-white">
            <span class="text-white">{{ __('messages.history_enrollment') }}</span>
        </div>
    </div>

    <div class="p-4">
        <div class="px-4 py-3 bg-white rounded-lg shadow-md flex items-center justify-between">
            <h2 class="text-gray-800 text-base md:text-lg font-bold truncate">{{ __('messages.enrollmented_training') }}
            </h2>
        </div>
    </div>

    <div class="px-4 py-4">
        <livewire:history-enrollment-table />
    </div>
    <!-- 🔹 Dialog: ดูรายละเอียดการอบรม -->
    <div id="detailcourse-dg" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40">

        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl p-6 relative">

            <!-- ปุ่มปิด -->
            <button type="button" data-modal-hide="detailcourse-dg"
                class="absolute top-4 right-4 text-gray-400 hover:text-black text-xl">
                ✕
            </button>

            <!-- Title -->
            <h2 id="dg-title" class="text-xl font-semibold text-center mb-6">
                ชื่อหลักสูตร
            </h2>

            <div class="space-y-3 text-sm text-gray-800">

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">{{ __('messages.Description') }} :</span>
                    <span id="dg-detail">-</span>
                </div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">{{ __('messages.Instructor') }} :</span>
                    <span id="dg-speaker">-</span>
                </div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">{{ __('messages.Location') }} :</span>
                    <span id="dg-location">-</span>
                </div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">{{ __('messages.DateStart') }} :</span>
                    <span id="dg-start">-</span>
                </div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">{{ __('messages.DateEnd') }} :</span>
                    <span id="dg-end">-</span>
                </div>

                   <div class="flex gap-4">
    <span class="w-32 text-gray-500">{{ __('messages.Results_enrollment') }} :</span>
    <span id="dg-result" class="font-medium">-</span>

    <!-- 👇 ครอบส่วน report ไว้ -->
    <div id="report-section" class="flex gap-2">
        <span class="w-32 text-gray-500">{{ __('messages.report') }} :</span>
        <span id="dg-report">-</span>
    </div>
</div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">{{ __('messages.Evaluation_status') }} :</span>
                    <span id="dg-eval" class="text-green-500 font-medium">-</span>
                </div>

                <div class="flex gap-4">
                    <span class="w-32 text-gray-500">{{ __('messages.receive_certificate') }} :</span>
                    <span id="dg-cert" class="text-green-500 font-medium">-</span>
                </div>
            </div>

            <!-- Actions -->
            {{-- <div class="flex gap-10 mt-6 text-sm">
                <button class="flex items-center gap-1 text-gray-400 hover:text-black">
                    📝 {{ __('messages.assess') }}
                </button>

                <a id="dg-download" href="#" class="flex items-center gap-1 text-green-500 hover:underline">
                    ⬇ {{ __('messages.certificate') }}
                </a>
            </div> --}}

        </div>
    </div>

@endsection
