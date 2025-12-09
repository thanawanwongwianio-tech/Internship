@extends('layouts.main')

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('course_session') }}" class="text-white">ข้อมูลผู้ใช้งานและสิทธิ์การใช้งาน</a>
    </div>
</div>

<div class="p-4">
    <h2 class="text-gray-800 text-lg font-bold hidden md:block">จัดการข้อมูลผู้ใช้งานและสิทธิ์การใช้งาน</h2>
</div>
<!-- ช่องค้นหา -->
<div class="px-4 mb-6 bg-gray-100 rounded-lg">
    <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
        <div class="flex flex-col w-full md:flex-row md:w-auto flex-1">
            <div class="relative w-full md:w-96">
                <input type="text"
                    class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-4 p-2.5"
                    placeholder="ค้นหาผู้ใช้งาน">
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2">
            <a href="{{ route('add_user') }}"
                class="text-blue-600 bg-white border border-blue-600 hover:bg-blue-400 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                <svg class="w-6 h-6 text-blue-600 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5" />
                </svg>
                เพิ่มผู้ใช้งาน
            </a>
        </div>
    </div>
</div>

<!-- ตาราง -->
<div class="px-4 pb-8">
    <!-- ลบ overflow-x-auto ตามที่คุณเคยขอไว้เพื่อให้เต็มจอและไม่เลื่อน -->
    <div class="relative bg-white shadow-md rounded-lg border border-gray-200">
        <table class="w-full text-sm text-left rtl:text-right text-gray-700">
            <thead class="text-sm text-gray-800 bg-yellow-300 border-b border-default-medium">
                <tr>
                    <!-- ลำดับที่ -->
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                        <div class="flex items-center justify-center gap-1 cursor-pointer">
                            ลำดับที่
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/></svg>
                        </div>
                    </th>
                    <!-- ชื่อ-นามสกุล -->
                    <th scope="col" class="px-4 py-3 font-medium text-heading min-w-[150px]">
                        <div class="flex items-center gap-1 cursor-pointer">
                            ชื่อ-นามสกุล
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/></svg>
                        </div>
                    </th>
                    <!-- Email -->
                    <th scope="col" class="px-4 py-3 font-medium text-heading">
                        <div class="flex items-center gap-1 cursor-pointer">
                            Email
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/></svg>
                        </div>
                    </th>
                    <!-- คณะ -->
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center gap-1 cursor-pointer">
                            คณะ
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/></svg>
                        </div>
                    </th>
                    <!-- สถานะ -->
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center gap-1 cursor-pointer">
                            สถานะ
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/></svg>
                        </div>
                    </th>
                    <!-- สิทธิ์การใช้งาน -->
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center gap-1 cursor-pointer">
                            สิทธิ์การใช้งาน
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/></svg>
                        </div>
                    </th>
                    <!-- จัดการ -->
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center w-32">
                        จัดการ
                    </th>
                </tr>
            </thead>
            <tbody>
                <!-- Row 1 -->
                <tr class="bg-white border-b hover:bg-gray-50">
                    <th scope="row" class="px-4 py-4 font-medium text-gray-900 text-center">1</th>
                    <td class="px-4 py-4 font-medium text-gray-900">ศุภกร แสงจิต</td>
                    <td class="px-4 py-4 text-gray-600">65160196@go.buu.ac.th</td>
                    <td class="px-4 py-4 text-center">วิทยาการสารสนเทศ</td>
                    <td class="px-4 py-4 text-center">นิสิต</td>
                    <td class="px-4 py-4 text-center">SuperAdmin</td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex items-center justify-center gap-3 text-sm whitespace-nowrap">
                            <a href="#" class="text-blue-600 hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                ดูเพิ่มเติม
                            </a>
                            <span class="text-gray-300">|</span>
                            <a href="{{ route('delete_user_modal') }}" class="text-red-600 hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                ลบ
                            </a>
                        </div>
                    </td>
                </tr>

                <!-- Row 2 -->
                <tr class="bg-white border-b hover:bg-gray-50">
                    <th scope="row" class="px-4 py-4 font-medium text-gray-900 text-center">2</th>
                    <td class="px-4 py-4 font-medium text-gray-900">ธนวันต์ วงเวียน</td>
                    <td class="px-4 py-4 text-gray-600">65160170@go.buu.ac.th</td>
                    <td class="px-4 py-4 text-center">วิทยาการสารสนเทศ</td>
                    <td class="px-4 py-4 text-center">นิสิต</td>
                    <td class="px-4 py-4 text-center">Admin</td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex items-center justify-center gap-3 text-sm whitespace-nowrap">
                            <a href="#" class="text-blue-600 hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                ดูเพิ่มเติม
                            </a>
                            <span class="text-gray-300">|</span>
                            <a href="#" class="text-red-600 hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                ลบ
                            </a>
                        </div>
                    </td>
                </tr>

                <!-- Row 3 -->
                <tr class="bg-white border-b hover:bg-gray-50">
                    <th scope="row" class="px-4 py-4 font-medium text-gray-900 text-center">3</th>
                    <td class="px-4 py-4 font-medium text-gray-900">อธิชนม์ ประยูรศักดิ์</td>
                    <td class="px-4 py-4 text-gray-600">65160204@go.buu.ac.th</td>
                    <td class="px-4 py-4 text-center">วิทยาการสารสนเทศ</td>
                    <td class="px-4 py-4 text-center">นิสิต</td>
                    <td class="px-4 py-4 text-center">User</td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex items-center justify-center gap-3 text-sm whitespace-nowrap">
                            <a href="#" class="text-blue-600 hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                ดูเพิ่มเติม
                            </a>
                            <span class="text-gray-300">|</span>
                            <a href="#" class="text-red-600 hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                ลบ
                            </a>
                        </div>
                    </td>
                </tr>

                <!-- Row 4 -->
                <tr class="bg-white border-b hover:bg-gray-50">
                    <th scope="row" class="px-4 py-4 font-medium text-gray-900 text-center">4</th>
                    <td class="px-4 py-4 font-medium text-gray-900">สิรภพ วงศ์ทิม</td>
                    <td class="px-4 py-4 text-gray-600">65160085@go.buu.ac.th</td>
                    <td class="px-4 py-4 text-center">วิทยาการสารสนเทศ</td>
                    <td class="px-4 py-4 text-center">นิสิต</td>
                    <td class="px-4 py-4 text-center">User</td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex items-center justify-center gap-3 text-sm whitespace-nowrap">
                            <a href="#" class="text-blue-600 hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                ดูเพิ่มเติม
                            </a>
                            <span class="text-gray-300">|</span>
                            <a href="#" class="text-red-600 hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                ลบ
                            </a>
                        </div>
                    </td>
                </tr>

                 <!-- แถว 5 -->
                <tr class="bg-white border-b hover:bg-gray-50">
                    <th scope="row" class="px-4 py-4 font-medium text-gray-900 text-center">4</th>
                    <td class="px-4 py-4 font-medium text-gray-900">มานะ เก่งกาจ</td>
                    <td class="px-4 py-4 text-gray-600">manakeng@gmail.com</td>
                    <td class="px-4 py-4 text-center">-</td>
                    <td class="px-4 py-4 text-center">บุคคลภายนอก</td>
                    <td class="px-4 py-4 text-center">User</td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex items-center justify-center gap-3 text-sm whitespace-nowrap">
                            <a href="#" class="text-blue-600 hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                ดูเพิ่มเติม
                            </a>
                            <span class="text-gray-300">|</span>
                            <a href="#" class="text-red-600 hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                ลบ
                            </a>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection