@extends('layouts.main')

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <a href="#" class="text-gray-400">การจัดการ / </a>
        <a href="{{ route('course_session') }}" class="text-white">รอบการอบรม</a>
    </div>
</div>

<div class="p-4">
    <h2 class="text-gray-800 text-lg font-bold hidden md:block">จัดการรอบการอบรม</h2>
</div>

<!-- ตาราง -->
 <div class="px-4 mb-6 bg-gray-100 rounded-lg">
    <div class="flex flex-col items-center justify-between gap-4 p-4 md:flex-row">
        
        <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto flex-1">
            
            <div class="relative w-full md:w-96">
                <input type="text"
                    class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-4 p-2.5"
                    placeholder="ค้นหาหลักสูตรอบรม">
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <ul class="items-center w-full text-sm font-medium text-heading bg-neutral-primary-soft border border-gray-400 rounded-lg sm:flex bg-white">
                <li class="w-full border-b border-gray-400 sm:border-b-0 sm:border-r">
                    <div class="flex items-center ps-3">
                        <input checked id="filter-all" type="radio" value="" name="filter-session" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                        <label for="filter-all" class="w-full py-3 select-none ms-2 text-sm font-medium text-gray-900">รอบอบรมทั้งหมด</label>
                    </div>
                </li>
                <li class="w-full border-b border-gray-400 sm:border-b-0 sm:border-r">
                    <div class="flex items-center ps-3">
                        <input id="filter-open" type="radio" value="" name="filter-session" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                        <label for="filter-open" class="w-full py-3 select-none ms-2 text-sm font-medium text-gray-900">รอบอบรมที่เปิดเท่านั้น</label>
                    </div>
                </li>
                <li class="w-full">
                    <div class="flex items-center ps-3">
                        <input id="filter-closed" type="radio" value="" name="filter-session" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500">
                        <label for="filter-closed" class="w-full py-3 select-none ms-2 text-sm font-medium text-gray-900">รอบอบรมที่ปิดเท่านั้น</label>
                    </div>
                </li>
            </ul>

        </div>

        <div class="flex items-center justify-end gap-2 w-full md:w-auto">
            <a href="#"
                class="text-blue-600 bg-white border border-blue-600 hover:bg-yellow-400 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap">
                <svg class="w-6 h-6 text-blue-600 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                เพิ่มรอบการอบรม
            </a>
        </div>
    </div>
</div>

<div class="px-4">
    <div class="relative overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">
        <table class="w-full text-sm text-left rtl:text-right text-gray-700">
            <thead class="text-sm text-gray-800 bg-yellow-300 border-b border-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                        <div class="flex items-center">
                            ลำดับ
                            <a href="#"><svg class="w-4 h-4 ms-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/></svg></a>
                        </div>
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium text-heading min-w-[250px]">
                        <div class="flex items-center">
                            ชื่อหลักสูตรอบรม
                            <a href="#"><svg class="w-4 h-4 ms-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/></svg></a>
                        </div>
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                        สถานที่
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                        <div class="flex items-center">
                            วันที่เริ่ม
                            <a href="#"><svg class="w-4 h-4 ms-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/></svg></a>
                        </div>
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                        <div class="flex items-center">
                            วันที่สิ้นสุด
                            <a href="#"><svg class="w-4 h-4 ms-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/></svg></a>
                        </div>
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium text-heading text-center whitespace-nowrap">
                        จำนวนที่นั่ง/เหลือ
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium text-heading text-center">
                        สถานะ
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium text-heading text-right">
                        การจัดการ
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap text-center">
                        1
                    </th>
                    <td class="px-6 py-4 font-medium text-gray-900">
                        การใช้ CINAHL และ Sport Disscuss
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        Cyber Zone I ชั้น 6
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        31 พฤศจิกายน 2568<br>
                        <span class="text-xs text-gray-500">13.30 น.</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        31 พฤศจิกายน 2568<br>
                        <span class="text-xs text-gray-500">15.30 น.</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        50/42
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full border border-green-400">
                            เปิดลงทะเบียน
                        </span>
                    </td>
                    <td class="text-right px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                             <button type="button" class="text-blue-600 hover:bg-yellow-400 p-1.5 rounded-lg transition-colors">
                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                                </svg>
                            </button>
                            <button type="button" class="text-red-600 hover:bg-yellow-400 p-1.5 rounded-lg transition-colors">
                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>

                <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap text-center">
                        2
                    </th>
                    <td class="px-6 py-4 font-medium text-gray-900">
                        การใช้ฐานข้อมูล Knovel
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        Cyber Zone I ชั้น 6
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        24 สิงหาคม 2566<br>
                        <span class="text-xs text-gray-500">13.30 น.</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        24 สิงหาคม 2566<br>
                        <span class="text-xs text-gray-500">15.30 น.</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        50/34
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full border border-red-400">
                            ปิดลงทะเบียน
                        </span>
                    </td>
                    <td class="text-right px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                             <button type="button" class="text-blue-600 hover:bg-yellow-400 p-1.5 rounded-lg transition-colors">
                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                                </svg>
                            </button>
                            <button type="button" class="text-red-600 hover:bg-yellow-400 p-1.5 rounded-lg transition-colors">
                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                 <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap text-center">
                        3
                    </th>
                    <td class="px-6 py-4 font-medium text-gray-900">
                        Gale Empowering Research ค้นคว้าฐานข้อมูลอย่างมีสไตล์
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        Cyber Zone I ชั้น 6
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        17 สิงหาคม 2566<br>
                        <span class="text-xs text-gray-500">13.30 น.</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        17 สิงหาคม 2566<br>
                        <span class="text-xs text-gray-500">15.30 น.</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        50/10
                    </td>
                    <td class="px-6 py-4 text-center">
                         <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full border border-green-400">
                            เปิดลงทะเบียน
                        </span>
                    </td>
                    <td class="text-right px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                             <button type="button" class="text-blue-600 hover:bg-yellow-400 p-1.5 rounded-lg transition-colors">
                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                                </svg>
                            </button>
                            <button type="button" class="text-red-600 hover:bg-yellow-400 p-1.5 rounded-lg transition-colors">
                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>
</div>
@endsection