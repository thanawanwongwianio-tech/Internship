@extends('layouts.main')

@section('content')
<div id="content-header"
    class="bg-gray-900 px-4 py-3 shadow-md transition-all duration-300 flex-shrink-0 mt-4">
    <div class="text-md font-medium text-white">
        <span class="text-gray-400">การจัดการ / </span>
        <a href="{{ route('course_session') }}" class="text-white">รอบการอบรม</a>
    </div>
</div>

<div class="p-4">
    <h2 class="text-gray-800 text-lg font-bold hidden md:block">จัดการรอบการอบรม</h2>
</div>

<div class="px-4 mb-6 bg-gray-100 rounded-lg">
    <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
        <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto flex-1">
            <div class="relative w-full md:w-96">
                <input type="text"
                    class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-4 p-2.5"
                    placeholder="ค้นหารอบการอบรม">
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto flex-1">
            <ul class="items-center w-full text-sm font-medium text-heading bg-neutral-primary-soft border border-default rounded-lg sm:flex">
                <li class="w-full border-b border-default sm:border-b-0 sm:border-r">
                    <div class="flex items-center ps-3">
                        <input checked id="filter-all" type="radio" value="" name="filter-session" class="w-4 h-4 text-neutral-primary border-default-medium bg-neutral-secondary-medium rounded-full checked:border-brand focus:ring-2 focus:outline-none focus:ring-brand-subtle border border-default appearance-none">
                        <label for="filter-all" class="w-full py-3 select-none ms-2 text-sm font-medium text-heading">รอบอบรมทั้งหมด</label>
                    </div>
                </li>
                <li class="w-full border-b border-default sm:border-b-0 sm:border-r">
                    <div class="flex items-center ps-3">
                        <input id="filter-open" type="radio" value="" name="filter-session" class="w-4 h-4 text-neutral-primary border-default-medium bg-neutral-secondary-medium rounded-full checked:border-brand focus:ring-2 focus:outline-none focus:ring-brand-subtle border border-default appearance-none">
                        <label for="filter-open" class="w-full py-3 select-none ms-2 text-sm font-medium text-heading">รอบอบรมที่เปิดเท่านั้น</label>
                    </div>
                </li>
                <li class="w-full border-b border-default sm:border-b-0 sm:border-r">
                    <div class="flex items-center ps-3">
                        <input id="filter-closed" type="radio" value="" name="filter-session" class="w-4 h-4 text-neutral-primary border-default-medium bg-neutral-secondary-medium rounded-full checked:border-brand focus:ring-2 focus:outline-none focus:ring-brand-subtle border border-default appearance-none">
                        <label for="filter-closed" class="w-full py-3 select-none ms-2 text-sm font-medium text-heading">รอบอบรมที่ปิดเท่านั้น</label>
                    </div>
                </li>
            </ul>
        </div>

        <div class="flex items-center justify-end gap-2">
            <a href="{{ route('add_course_session') }}"
                class="text-blue-600 bg-white border border-blue-600 hover:bg-blue-400 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                <svg class="w-6 h-6 text-blue-600 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5" />
                </svg>
                เพิ่มรอบการอบรม
            </a>
        </div>
    </div>
</div>
<!-- ตาราง -->
<div class="px-4 pb-8">
    <div class="relative bg-neutral-primary-soft shadow-xs rounded-lg border border-gray-200">
        <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead class="text-sm text-body bg-yellow-300 border-b border-default-medium">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center w-12">
                        <div class="flex items-center justify-center">
                            ลำดับ
                            <a href="#">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center min-w-[200px]">
                        <div class="flex items-center justify-center">
                            ชื่อหลักสูตรอบรม
                            <a href="#">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center">
                            สถานที่
                            <a href="#">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center">
                            วันที่เริ่ม
                            <a href="#">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center">
                            วันที่สิ้นสุด
                            <a href="#">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                        <div class="flex items-center justify-center">
                            จำนวนที่นั่ง/เหลือ
                            <a href="#">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                        <div class="flex items-center justify-center">
                            สถานะ
                            <a href="#">
                                <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                                </svg>
                            </a>
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                        จัดการ
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-50">
                    <th scope="row" class="px-4 py-4 font-medium text-heading whitespace-nowrap text-center">
                        1
                    </th>
                    <td class="px-4 py-4 font-medium text-heading text-center">
                        การใช้ CINAHL และ Sport Disscuss
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        Cyber Zone I ชั้น 6
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        31 พฤศจิกายน 2568<br>
                        <span class="text-xs text-gray-500">13.30 น.</span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        31 พฤศจิกายน 2568<br>
                        <span class="text-xs text-gray-500">15.30 น.</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        50/42
                    </td>
                    <td class="text-center">
                        <span class="text-green-600 font-medium">เปิดลงทะเบียน</span>
                    </td>
                    <td class="text-right px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" value="" class="sr-only peer" checked>
                                <div class="relative w-9 h-5 bg-neutral-quaternary rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600"></div>
                            </label>
                            
                            <button type="button" class="text-blue-600 hover:bg-yellow-400 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center">
                                <svg class="w-6 h-6 text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                </svg>
                            </button>
                            
                            <button type="button" class="text-red-600 hover:bg-yellow-400 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center">
                                <svg class="w-6 h-6 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>

                <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-50">
                    <th scope="row" class="px-4 py-4 font-medium text-heading whitespace-nowrap text-center">
                        2
                    </th>
                    <td class="px-4 py-4 font-medium text-heading text-center">
                        การใช้ฐานข้อมูล Knovel
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        Cyber Zone I ชั้น 6
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        24 สิงหาคม 2566<br>
                        <span class="text-xs text-gray-500">13.30 น.</span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        24 สิงหาคม 2566<br>
                        <span class="text-xs text-gray-500">15.30 น.</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        50/34
                    </td>
                    <td class="text-center">
                        <span class="text-red-600 font-medium">ปิดลงทะเบียน</span>
                    </td>
                    <td class="text-right px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" value="" class="sr-only peer">
                                <div class="relative w-9 h-5 bg-neutral-quaternary rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600"></div>
                            </label>
                            
                            <button type="button" class="text-blue-600 hover:bg-yellow-400 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center">
                                <svg class="w-6 h-6 text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                </svg>
                            </button>
                            <button type="button" class="text-red-600 hover:bg-yellow-400 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center">
                                <svg class="w-6 h-6 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>

                <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-50">
                    <th scope="row" class="px-4 py-4 font-medium text-heading whitespace-nowrap text-center">
                        3
                    </th>
                    <td class="px-4 py-4 font-medium text-heading text-center">
                        Gale Empowering Research ค้นคว้าฐานข้อมูลอย่างมีสไตล์
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        Cyber Zone I ชั้น 6
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        17 สิงหาคม 2566<br>
                        <span class="text-xs text-gray-500">13.30 น.</span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        17 สิงหาคม 2566<br>
                        <span class="text-xs text-gray-500">15.30 น.</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        50/10
                    </td>
                    <td class="text-center">
                        <span class="text-green-600 font-medium">เปิดลงทะเบียน</span>
                    </td>
                    <td class="text-right px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" value="" class="sr-only peer" checked>
                                <div class="relative w-9 h-5 bg-neutral-quaternary rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600"></div>
                            </label>
                            
                            <button type="button" class="text-blue-600 hover:bg-yellow-400 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center">
                                <svg class="w-6 h-6 text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                </svg>
                            </button>
                            <button type="button" class="text-red-600 hover:bg-yellow-400 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center">
                                <svg class="w-6 h-6 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>

                <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-50">
                    <th scope="row" class="px-4 py-4 font-medium text-heading whitespace-nowrap text-center">
                        4
                    </th>
                    <td class="px-4 py-4 font-medium text-heading text-center">
                        Online lesson: Information Literacy for Undergraduate Students Visual Content ทักษะการรู้สารสนเทศ
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        Cyber Zone I ชั้น 6
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        10 สิงหาคม 2566<br>
                        <span class="text-xs text-gray-500">13.30 น.</span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-center">
                        10 สิงหาคม 2566<br>
                        <span class="text-xs text-gray-500">15.30 น.</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        50/0
                    </td>
                    <td class="text-center">
                        <span class="text-red-600 font-medium">ปิดลงทะเบียน</span>
                    </td>
                    <td class="text-right px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" value="" class="sr-only peer">
                                <div class="relative w-9 h-5 bg-neutral-quaternary rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600"></div>
                            </label>
                            
                            <button type="button" class="text-blue-600 hover:bg-yellow-400 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center">
                                <svg class="w-6 h-6 text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                </svg>
                            </button>
                            <button type="button" class="text-red-600 hover:bg-yellow-400 font-medium rounded-lg text-sm p-2 text-center inline-flex items-center">
                                <svg class="w-6 h-6 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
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