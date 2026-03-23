<div>
    <div class="px-4 mb-4 bg-gray-100 rounded-lg">
        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
            <div class="flex flex-col w-full gap-4 md:flex-row md:w-auto">
                {{-- *** ช่องค้นหา *** --}}
                <div class="relative w-full md:w-64">
                    <input type="text" wire:model.live.debounce.300ms="search" name="search"
                        class="bg-white border border-gray-400 text-sm rounded-lg block w-full pl-4 p-2.5"
                        placeholder="ค้นหาสถานที่อบรม...">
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
                {{-- *** Dropdown Filter สำหรับสถานะ *** --}}
                <div class="flex flex-col w-full md:w-48">
                    <select name="filter" wire:model.live="filter"
                        class="bg-white border border-gray-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 shadow-sm">
                        <option value="all">
                            แสดงทั้งหมด
                        </option>
                        <option value="open">
                            เปิดใช้งาน
                        </option>
                        <option value="close">
                            ปิดใช้งาน
                        </option>
                    </select>
                    </form>
                </div>
            </div>
            {{-- Dialog เพิ่ม --}}
            <button type="button" data-modal-toggle="addlocation-dg"
                class="text-blue-600 bg-white border border-blue-600 hover:bg-blue-400 hover:text-white font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center transition-colors">
                <svg class="w-6 h-6 text-blue-600 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 12h14m-7 7V5" />
                </svg>
                เพิ่มสถานที่อบรม
            </button>
        </div>
    </div>

    <div class="px-4 pb-8">
        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
            <table class="w-full text-sm text-left rtl:text-right text-body">
                <thead class="text-sm text-body bg-yellow-300 border-b border-default-medium">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center w-12 hover:bg-yellow-400 cursor-pointer">
                            <div class="flex items-center justify-center cursor-pointer"
                                wire:click="sortBy('location_id')">
                                ลำดับ 
                                @if ($sortColumn == 'location_id')
                                <div class="ml-1 text-lg">
                                    {{ $sortDirection == 'asc' ? '↑' : '↓' }}
                                </div>
                                @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center min-w-[200px] hover:bg-yellow-400 cursor-pointer">
                            <div class="flex items-center justify-center cursor-pointer"
                                wire:click="sortBy('location_type')">
                                ประเภท/สถานที่ 
                                @if ($sortColumn == 'location_type')
                                <div class="ml-1 text-lg">
                                    {{ $sortDirection == 'asc' ? '↑' : '↓' }}
                                </div>
                                @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap hover:bg-yellow-400 cursor-pointer">
                            <div class="flex items-center cursor-pointer" wire:click="sortBy('room_name')">
                                ชื่อสถานที่
                                @if ($sortColumn == 'room_name')
                                <div class="ml-1 text-lg">
                                    {{ $sortDirection == 'asc' ? '↑' : '↓' }}
                                </div>
                                @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap hover:bg-yellow-400 cursor-pointer">
                            <div class="flex items-center justify-center cursor-pointer" wire:click="sortBy('floor')">
                                ชั้น 
                                @if ($sortColumn == 'floor')
                                    <div class="ml-1 text-lg">
                                    {{ $sortDirection == 'asc' ? '↑' : '↓' }}
                                    </div>
                                @endif
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                ตารางการใช้สถานที่
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                สถานะ
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                            จัดการ
                        </th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($locations as $loc)
                        <tr class="border-b bg-white hover:bg-gray-50">
                            <td class="px-6 py-4 text-center font-medium">{{ $locations->firstItem() + $loop->index }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{ $loc->location_type ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-left">
                                {{ $loc->room_name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{ $loc->floor ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{-- ตารางการใช้ห้อง (ยังไม่มีข้อมูล) --}}
                                <button onclick="openScheduleModal({{ $loc->location_id }}, '{{ $loc->room_name }}')"
                                    class="text-blue-600 hover:underline">
                                    📅
                                </button>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($loc->is_active)
                                    <span class="bg-green-200 text-green-800 text-xs font-medium px-2.5 py-1.5 rounded-full whitespace-nowrap">เปิดใช้งาน</span>
                                @else
                                    <span class="bg-red-200 text-red-800 text-xs font-medium px-2.5 py-1.5 rounded-full whitespace-nowrap">ปิดใช้งาน</span>
                                @endif
                            </td>

                            <td class="items-center px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Toggle สถานะ เปิด/ปิด -->
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer toggle-switch"
                                            data-id="{{ $loc->location_id }}" {{ $loc->is_active ? 'checked' : '' }}>
                                        <div
                                            class="relative w-9 h-5 bg-gray-200 rounded-full peer dark:bg-gray-700
                                                    peer-checked:after:translate-x-[100%] after:content-[''] after:absolute
                                                    after:top-[2px] after:left-[2px] after:bg-white after:rounded-full
                                                    after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600">
                                        </div>
                                    </label>

                                    <button onclick="document.getElementById('delete-location-modal').classList.remove('hidden')"
                                        data-location-id="{{ $loc->location_id }}"
                                        class="delete-btn text-red-600 hover:underline flex items-center gap-1">
                                        <svg class="w-6 h-6 text-red-600" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                        </svg>
                                        ลบ
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white">
                            <td class="px-6 py-4 text-center" colspan="6">ไม่มีข้อมูลสถานที่</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <nav class="flex items-center flex-column flex-wrap md:flex-row justify-between p-4"
                aria-label="Table navigation">
                <span class="text-sm font-normal text-body mb-4 md:mb-0 block w-full md:inline md:w-auto">
                    กำลังแสดงผล
                    <span class="font-semibold text-heading">{{ $locations->firstItem() }}</span>
                    -
                    <span class="font-semibold text-heading">{{ $locations->lastItem() }}</span>
                    จาก
                    <span class="font-semibold text-heading">{{ $locations->total() }}</span>
                </span>
                {{ $locations->links() }}
            </nav>
        </div>
    </div>
</div>
