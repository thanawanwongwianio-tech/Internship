<!-- ตาราง -->
    <div >
        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
            <table class="w-full text-sm text-left rtl:text-right text-body">
                <thead class="text-sm text-body bg-yellow-300 border-b border-default-medium">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center">
                            <div class="flex items-center justify-center">
                                #
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex">
                                ชื่อ-นามสกุล
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex">
                                สถานะผู้ลงทะเบียน
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex">
                                คณะ
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                สถานะการอบรม
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                สถานะการประเมิน
                            </div>
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-heading text-center whitespace-nowrap">
                            <div class="flex items-center justify-center">
                                การเช็คชื่อ
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $enrollment)
                    <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-50">
                        <th scope="row" class="px-4 py-4 font-medium text-heading whitespace-nowrap text-center">
                            {{ $enrollments->firstItem() + $loop->index }}
                        </th>
                        <td class="px-4 py-4 text-body">
                            {{ $enrollment->user->information->title->title_name ?? '' }}
                            {{ $enrollment->user->information->firstname ?? '' }} {{ $enrollment->user->information->lastname ?? '' }}
                        </td>
                        <td class="px-4 py-4 text-body">
                            @if($enrollment->user->status == 'internal')
                                ภายใน
                            @elseif($enrollment->user->status == 'external')
                                ภายนอก
                            @else
                                ไม่ระบุ
                            @endif
                        </td>
                        <td class="px-4 py-4 text-body">
                            {{ $enrollment->user->information->faculty->faculty_name ?? 'ไม่ระบุ' }}
                        </td>
                        <td class="px-4 py-4 text-body text-center">
                            @if($enrollment->completion_status == 1)
                                ผ่านการอบรม
                            @elseif($enrollment->completion_status == 2)
                                ไม่ผ่านการอบรม
                            @else
                                รอผลการอบรม
                            @endif
                        </td>
                        <td class="px-4 py-4 text-body text-center">
                            @if($enrollment->evaluation_status == 1)
                                ประเมินแล้ว
                            @else
                                ยังไม่ประเมิน
                            @endif
                        </td>
                        <td class="px-4 py-4 text-body text-center">
                            {{ $enrollment->attendances->count() }} / {{ $courseSession->check_num }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-4 text-center text-body">
                            ไม่มีรายชื่อผู้ลงทะเบียน
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>