<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseSession;
use App\Models\Course;
use App\Models\Location;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\SessionCheckPoint;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\EnrollmentStatusMail;

class CourseSessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sortColumn = $request->get('sort', 'course_session_id');
        $sortDirection = $request->get('direction', 'desc');
        $search = $request->get('search');
        $filter = $request->get('filter', 'all');

        // ตรวจสอบ $sortColumn และ $sortDirection
        $allowedColumns = ['course_session_id', 'course_name_th', 'room_name', 'session_start_datetime', 'session_end_datetime'];
        if (!in_array($sortColumn, $allowedColumns)) {
            $sortColumn = 'course_session_id';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        // 1. เริ่มต้น Query
        $query = CourseSession::query()
            ->select('CourseSession.*')
            // Join ตาราง Course (One-to-Many)
            ->join('Course', 'CourseSession.course_id', '=', 'Course.course_id')
            // Join ตารางตัวกลาง (Many-to-Many) - ใช้ leftJoin เพื่อให้ Session ที่ไม่มีสถานที่ยังคงแสดงผล
            ->leftJoin('CourseSessionLocation', 'CourseSession.course_session_id', '=', 'CourseSessionLocation.course_session_id')
            // Join ไปที่ตาราง Location จริงๆ
            ->leftJoin('Location', 'CourseSessionLocation.location_id', '=', 'Location.location_id')

            ->with(['course', 'locations']) // Eager load เพื่อใช้ใน Blade
            ->withCount(['enrollments as approved_enrollments_count' => function ($q) {
                $q->where('registration_status', 1);
            }])
            ->where('CourseSession.deleted_at', null)
            // ใช้ groupBy เพื่อป้องกันกรณี 1 Session มีหลายสถานที่แล้วทำให้แถวในตารางเบิ้ล
            ->groupBy('CourseSession.course_session_id');

        // 2. เงื่อนไข Search (ถ้ามีคำค้นหา)
        if ($search) {
            $searchTerm = '%' . $search . '%';
            // ใช้ where() และ orWhere() เพื่อค้นหาใน 2 คอลัมน์พร้อมกัน
            $query->whereHas('course', function ($q) use ($searchTerm) {
                // $q คือ Query Builder ที่กำลังทำงานกับตาราง Course
                $q->where('course_name_th', 'LIKE', $searchTerm)
                    ->orWhere('course_name_en', 'LIKE', $searchTerm);
            });
        }

        // *** 3. เงื่อนไข Filter สถานะ ***
        if ($filter === 'open') {
            $query->where('session_status', 'open');
        } elseif ($filter === 'close') {
            $query->where('session_status', 'close');
        }

        // 4. ตรวจสอบการ Sort
        if ($sortColumn == 'course_name_th') {
            // ใช้ MIN หรือ MAX เพื่อหลบเลี่ยง only_full_group_by
            $query->orderByRaw("MIN(Course.course_name_th) {$sortDirection}");
        } elseif ($sortColumn == 'room_name') {
            $query->orderByRaw("MIN(Location.room_name) {$sortDirection}");
        } elseif (in_array($sortColumn, ['session_start_datetime', 'session_end_datetime', 'course_session_id'])) {
            $query->orderBy('CourseSession.' . $sortColumn, $sortDirection);
        }

        $courseSessions = $query->paginate(10);

        return view('pages.CourseSession.index', compact('courseSessions', 'sortColumn', 'sortDirection', 'search', 'filter'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $locations = Location::where('deleted_at', null)->where('is_active', 1)->get();
        $courses = Course::where('deleted_at', null)->where('status', 1)->get();

        return view('pages.CourseSession.add', compact('locations', 'courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. ตรวจสอบข้อมูล (เอา location_id แยกออกมาตรวจสอบต่างหาก)
        $validated = $request->validate([
            'course_id' => 'required|exists:Course,course_id',
            'lecturer_name' => 'nullable|string|max:255',
            'online_link' => 'nullable|url|max:500',
            'registration_start_datetime' => 'required|date',
            'registration_end_datetime' => 'required|date|after:registration_start_datetime',
            'session_start_datetime' => 'required|date:after:registration_end_datetime',
            'session_end_datetime' => 'required|date|after:session_start_datetime',
            'seats_total' => 'required|integer|min:1',
            'check_num' => 'nullable|integer|min:1',
            // ตรวจสอบ location_id แค่ให้แน่ใจว่าส่งมา และมีอยู่ใน DB
            'location_id' => 'required|exists:Location,location_id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        ]);

        // 2. จัดเตรียมข้อมูลสำหรับตาราง CourseSession (ตารางหลัก)
        // ดึงเฉพาะ field ที่มีอยู่ในตาราง CourseSession จริงๆ
        $sessionData = [
            'course_id' => $validated['course_id'],
            'lecturer_name' => $validated['lecturer_name'],
            'online_link' => $validated['online_link'],
            'session_start_datetime' => $validated['session_start_datetime'],
            'session_end_datetime' => $validated['session_end_datetime'],
            'registration_start_datetime' => $validated['registration_start_datetime'],
            'registration_end_datetime' => $validated['registration_end_datetime'],
            'seats_total' => $validated['seats_total'],
            'check_num' => $validated['check_num'] ?? null,
            'attendance_check' => $request->has('is_check_name') ? 1 : 0,
            'auto_close_if_full' => $request->has('auto_close_if_full') ? 1 : 0,
            'auto_approve_registration' => $request->has('auto_approve_registration') ? 1 : 0,
            'created_at' => now(),
        ];
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('course_sessions', $filename, 'public');
            $sessionData['image_path'] = $path;
        }
        if ($request->has('has_evaluation')) {
            $sessionData['uuid'] = substr(
                str_replace('-', '', Str::uuid()->toString()),
                0,
                16
            );
        }
        // กำหนด session_status ตามวันที่ ปัจจุบันเทียบกับ registration_start_datetime และ registration_end_datetime
        $now = Carbon::now();
        if ($now->lt(Carbon::parse($validated['registration_start_datetime']))) {
            $sessionData['session_status'] = 'close';
        } elseif ($now->between(Carbon::parse($validated['registration_start_datetime']), Carbon::parse($validated['registration_end_datetime']))) {
            $sessionData['session_status'] = 'open';
        } elseif ($now->gt(Carbon::parse($validated['registration_end_datetime']))) {
            $sessionData['session_status'] = 'close';
        }

        // echo '<script>console.log("Validated Data: ", ' . json_encode($validated) . ');</script>';

        $courseSession = CourseSession::create($sessionData);

        // หากมีความสัมพันธ์ Many-to-Many กับ Location อย่าลืม sync
        if ($courseSession && $request->has('location_id')) {
            try {
                $courseSession->locations()->attach($request->location_id, [
                    'start_datetime' => $validated['session_start_datetime'],
                    'end_datetime'   => $validated['session_end_datetime']
                ]);
            } catch (\Exception $e) {
                // ถ้าพังตรงนี้ มันจะโชว์ Error ออกมาให้เห็นเลยว่าติดอะไร (เช่น ชื่อคอลัมน์ผิด)
                dd("Pivot Error: " . $e->getMessage());
            }
        }

        // 3. จัดเตรียมข้อมูลสำหรับตาราง SessionCheckPoint (ถ้ามีการเช็คชื่อ)
        if ($sessionData['attendance_check']) {
            for ($i = 1; $i <= ($sessionData['check_num'] ?? 1); $i++) {
                SessionCheckPoint::create([
                    'course_session_id' => $courseSession->course_session_id,
                    'sequence_number' => $i,
                    'qr_duration_minutes' => 10, // ค่าเริ่มต้น 10 นาที
                ]);
            }
        }

        return redirect()->route('course-session.index')->with('success', 'Course Session created successfully');
    }

    public function edit(int $id)
    {
        // 1. ดึงข้อมูล Session ที่ต้องการแก้ไข พร้อมความสัมพันธ์
        $courseSession = CourseSession::with(['course', 'locations'])->findOrFail($id);

        // 2. ดึงลิสต์หลักสูตรและสถานที่ทั้งหมด เพื่อให้ User เลือกเปลี่ยนได้
        $courses = Course::where('status', 1)->get();
        $locations = Location::where('is_active', 1)->get();

        // 3. ส่งข้อมูลทั้งหมดไปที่หน้า View
        return view('pages.CourseSession.edit', compact('courseSession', 'courses', 'locations'));
    }

    public function update(Request $request, int $id)
    {
        // 1. Validate ข้อมูล (เหมือนเดิม)
        $validated = $request->validate([
            'course_id' => 'required|exists:Course,course_id',
            'lecturer_name' => 'nullable|string|max:255',
            'location_id' => 'required|exists:Location,location_id',
            'online_link' => 'nullable|url|max:500',
            'registration_start_datetime' => 'required|date',
            'registration_end_datetime' => 'required|date|after:registration_start_datetime',
            'session_start_datetime' => 'required|date:after:registration_end_datetime',
            'session_end_datetime' => 'required|date|after:session_start_datetime',
            'capacity' => 'required|integer|min:1',
            'check_num' => 'nullable|integer|min:0', // ปรับเป็น 0 ได้กรณียกเลิก
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $courseSession = CourseSession::findOrFail($id);

        // 2. อัปเดตข้อมูลหลัก (เหมือนเดิม)
        $courseSession->course_id = $request->course_id;
        $courseSession->lecturer_name = $request->lecturer_name;
        $courseSession->online_link = $request->online_link;
        $courseSession->session_start_datetime = $request->session_start_datetime;
        $courseSession->session_end_datetime = $request->session_end_datetime;
        $courseSession->registration_start_datetime = $request->registration_start_datetime;
        $courseSession->registration_end_datetime = $request->registration_end_datetime;
        $courseSession->seats_total = $request->capacity;

        // เก็บค่าสถานะการเช็คชื่อไว้ตรวจสอบ
        $oldAttendanceCheck = $courseSession->attendance_check;
        $newAttendanceCheck = $request->has('is_check_name') ? 1 : 0;
        $newCheckNum = $newAttendanceCheck ? ($request->check_num ?? 1) : null;

        $courseSession->check_num = $newCheckNum;
        $courseSession->attendance_check = $newAttendanceCheck;
        $courseSession->auto_close_if_full = $request->has('auto_close_if_full') ? 1 : 0;
        $courseSession->auto_approve_registration = $request->has('auto_approve_registration') ? 1 : 0;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('course_sessions', $filename, 'public');
            $courseSession->image_path = $path;
        }

        if ($request->has('has_evaluation')) {
            // กรณีติ๊กถูก: ให้สร้าง UUID ใหม่ "เฉพาะเมื่อของเดิมยังไม่มีค่า (null หรือ ว่าง)"
            if (empty($courseSession->uuid)) {
                $courseSession->uuid = substr(
                    str_replace('-', '', Str::uuid()->toString()),
                    0,
                    16
                );
            }
            // ถ้ามี uuid อยู่แล้ว ($courseSession->uuid ไม่ว่าง) ก็จะข้ามไปใช้ค่าเดิม ไม่สร้างใหม่
        } else {
            // กรณีไม่ได้ติ๊ก (เอาออก): ให้เคลียร์ค่า UUID เป็น null (ปิดแบบประเมิน)
            $courseSession->uuid = null;
        }

        // Save
        $courseSession->save();

        // 3. [หัวใจสำคัญ] จัดการ SessionCheckPoint
        if (!$newAttendanceCheck) {
            // กรณีที่ 1: ปิดการเช็คชื่อ -> ลบ CheckPoint ทั้งหมดของรอบนี้
            $courseSession->checkPoints()->delete();
        } else {
            // กรณีที่ 2: เปิดการเช็คชื่อ (หรือเปลี่ยนจำนวน)
            $currentCheckPoints = $courseSession->checkPoints()->orderBy('sequence_number', 'asc')->get();
            $currentCount = $currentCheckPoints->count();

            if ($newCheckNum < $currentCount) {
                // กรณีจำนวนลดลง: ลบตัวที่เกินออก (เช่น จาก 3 เหลือ 1 ลบ sequence 2,3)
                $courseSession->checkPoints()
                    ->where('sequence_number', '>', $newCheckNum)
                    ->delete();
            } elseif ($newCheckNum > $currentCount) {
                // กรณีจำนวนมากขึ้น: สร้างเพิ่มเฉพาะส่วนที่ยังไม่มี
                for ($i = $currentCount + 1; $i <= $newCheckNum; $i++) {
                    $courseSession->checkPoints()->create([
                        'course_session_id' => $courseSession->course_session_id,
                        'sequence_number' => $i,
                        'qr_duration_minutes' => 10,
                    ]);
                }
            }
            // กรณีเท่าเดิม: ไม่ต้องทำอะไรกับฐานข้อมูล
        }

        // 3. อัปเดตตาราง Pivot (CourseSessionLocation)
        // sync จะลบข้อมูลเก่าของ session นี้ออกแล้วใส่ location ใหม่เข้าไป
        $courseSession->locations()->sync([
            $request->location_id => [
                'start_datetime' => $request->session_start_datetime,
                'end_datetime' => $request->session_end_datetime
            ]
        ]);
        
        return redirect()->route('course-session.show', $id)->with('success', 'แก้ไขรอบการอบรมเรียบร้อยแล้ว');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $courseSession = CourseSession::findOrFail($id);
        $courseSession['deleted_at'] = now();
        $courseSession->save();
        return redirect()->route('course-session.index')->with('success', 'Course Session deleted successfully');
    }

    /**
     * แสดงรายละเอียดของ Course Session ที่เลือก
     */
    public function show(int $id)
    {
        // ดึงข้อมูล CourseSession พร้อม Course, Locations และ Enrollments
        $courseSession = CourseSession::with(['course', 'locations', 'enrollments'])
            ->findOrFail($id);

        return view('pages.CourseSession.info_course_session', compact('courseSession'));
    }

    public function toggleStatus(Request $request, $id)
    {
        $session = CourseSession::findOrFail($id);
        // รับค่า status ที่ส่งมา (true/false) แล้วแปลงเป็น string
        $session->session_status = $request->status == 'true' ? 'open' : 'close';
        $session->save();

        return response()->json(['success' => true, 'new_status' => $session->session_status]);
    }

    public function getLocationsByType($type)
    {
        // ดึงเฉพาะห้องที่ตรงกับประเภทที่เลือก (onsite/online)
        $locations = Location::where('location_type', $type)
            ->where('is_active', 1)
            ->get();
        return response()->json($locations);
    }

    // public function getLocationSchedule($id)
    // {
    //     // ดึงข้อมูลการใช้ห้องจากตาราง CourseSession ที่เชื่อมกับ Location นี้
    //     // โดยดึงเฉพาะรอบที่ยังไม่จบ (End Date > Now)
    //     $location = Location::with(['courseSessions' => function($q) {
    //         // $q->where('session_end_datetime', '>=', now())
    //         $q->whereNull('CourseSession.deleted_at');
    //         // ->whereNull('deleted_at');
    //         $q->with(['course']);
    //     }])->findOrFail($id);

    //     // แปลง Format วันที่ใน Collection ก่อนส่งออก
    //     $formattedSessions = $location->courseSessions->map(function ($session) {
    //         return [
    //             'start' => \Carbon\Carbon::parse($session->session_start_datetime)
    //                         ->locale('th')
    //                         ->translatedFormat('j F Y H:i น.'),
    //             'end' => \Carbon\Carbon::parse($session->session_end_datetime)
    //                         ->locale('th')
    //                         ->translatedFormat('j F Y H:i น.'),
    //             'course' => $session->course->course_name_th ?? '-', // ⭐ ชื่อคอร์ส
    //         ];
    //     });

    //     return response()->json($formattedSessions);
    // }
    public function getLocationSchedule($id)
    {
        // ดึงข้อมูลการใช้ห้องจากตาราง CourseSession ที่เชื่อมกับ Location นี้
        $location = Location::with(['courseSessions' => function ($q) {
            $q->where('session_end_datetime', '>=', now())
            ->whereNull('CourseSession.deleted_at')
                ->with('course')
                ->orderBy('session_start_datetime', 'asc');
        }])->findOrFail($id);

        $formattedSessions = $location->courseSessions->map(function ($session) {
            return [
                'start' => \Carbon\Carbon::parse($session->session_start_datetime)
                    ->locale('th')
                    ->translatedFormat('j F Y H:i น.'),
                'end' => \Carbon\Carbon::parse($session->session_end_datetime)
                    ->locale('th')
                    ->translatedFormat('j F Y H:i น.'),
                'course' => $session->course->course_name_th ?? '-',
            ];
        });

        return response()->json($formattedSessions);
    }


    public function showAttendanceSheet($course_session_id)
    {
        $session = CourseSession::with([
            'checkPoints', // ดึงรอบการเช็คชื่อ (1, 2, 3...)
            'enrollments.user.information', // ดึงรายชื่อผู้เข้าร่วม
            'enrollments.attendances' // ดึงข้อมูลว่าใครเช็คชื่อรอบไหนไปแล้วบ้าง
        ])->findOrFail($course_session_id);

        return view('pages.CourseSession.attendance-check', compact('session'));
    }

    // หน้าจัดการรายชื่อผู้เข้าร่วม
    public function participants(Request $request, $id)
    {
        $search = $request->get('search');

        $courseSession = CourseSession::with('course')->findOrFail($id);

        $query = Enrollment::with(['user.information.faculty', 'user.information.department', 'user.information.title'])
            ->where('course_session_id', $id);

        if ($search) {
            $query->whereHas('user.information', function ($q) use ($search) {
                $q->where('firstname', 'LIKE', "%{$search}%")
                    ->orWhere('lastname', 'LIKE', "%{$search}%")
                    ->orWhere('username', 'LIKE', "%{$search}%");
            });
        }

        $enrollments = $query
            ->orderByRaw("CASE WHEN registration_status = 3 THEN 1 ELSE 0 END ASC")
            ->orderBy('registration_date', 'asc')
            ->paginate(10)
            ->withQueryString();

        // 1.1 ดึง username ของ "ทุกคน" ที่เคยลงทะเบียนในรอบนี้แล้ว (ไม่ว่าจะสถานะอะไรก็ตาม)
        // เพื่อเอาไปตัดออกจากรายชื่อที่จะให้เลือกเพิ่ม
        $enrolledUsernames = Enrollment::where('course_session_id', $id)
            ->pluck('username'); // ได้ array ของ username ที่มีอยู่ในคอร์สนี้แล้ว

        // 1.2 ดึง User ที่เหลือทั้งหมด (ที่ยังไม่มีชื่อในคอร์สนี้)
        // - ไม่จำกัด role_id (แสดงทุก Role)
        // - ตัดคนที่มีชื่อใน $enrolledUsernames ออก
        $candidates = User::whereNotIn('username', $enrolledUsernames)
            ->with(['information.faculty', 'information.title']) // 🟢 เพิ่ม information.title
            ->get();

        return view('pages.CourseSession.participants', compact('courseSession', 'enrollments', 'search', 'candidates'));
    }


    //อัปเดตสถานะรายบุคคล (ยืนยัน / ยกเลิก)

    /* public function updateEnrollmentStatus(Request $request, $enrollment_id)
    {
        $enrollment = Enrollment::findOrFail($enrollment_id);

        // รับค่า status ที่ส่งมา ('สำเร็จ' หรือ 'ยกเลิก')
        $newStatus = $request->input('status');

        if (in_array($newStatus, [1, 3, 2])) {
            $enrollment->registration_status = $newStatus;
            $enrollment->save();
            return redirect()->back()->with('success', 'อัปเดตสถานะเรียบร้อยแล้ว');
        }

        return redirect()->back()->with('error', 'สถานะไม่ถูกต้อง');
    } */
    public function updateEnrollmentStatus(Request $request, $enrollment_id)
    {
        $enrollment = Enrollment::with(['user', 'courseSession.course'])->find($enrollment_id);
        $newStatus = $request->input('status');

        if (in_array($newStatus, [1, 3, 2, 'สำเร็จ', 'ยกเลิก'])) {

            // Logic เมื่อกดยกเลิก
            if ($newStatus == 'ยกเลิก' || $newStatus == 3) {
                // ตรวจสอบ note
                $request->validate([
                    'note' => 'required|string|max:255',
                ]);

                $enrollment->note = $request->input('note');
                $enrollment->cancel_by = 'admin';

                // --- [จุดที่ต้องแก้] ---
                // บังคับเปลี่ยนค่าเป็นเลข 3 ทันที เพื่อไม่ให้ Error ตอน save
                $newStatus = 3;
            }

            // เพิ่มเติม: เผื่อกรณี 'สำเร็จ' ถ้า Database เก็บเป็นเลข 2 ก็ควรแปลงตรงนี้ด้วย
            // if ($newStatus == 'สำเร็จ') { $newStatus = 2; }

            $enrollment->registration_status = $newStatus; // ตอนนี้จะเป็นเลข 3 แล้ว ไม่ใช่คำว่า 'ยกเลิก'
            $enrollment->save();

            // 🟢 เตรียมข้อมูลส่งเข้าอีเมล
            $user = $enrollment->user;
            $courseName = $enrollment->courseSession->course->course_name_th ?? $enrollment->courseSession->course->course_name_en ?? 'ไม่ระบุชื่อคอร์ส';
            $note = $enrollment->note; // ข้อความ note ที่ใส่ตอนยกเลิก (ถ้ามี)

            // 🟢 สั่งส่งอีเมล! (ไม่ต้องกลัวเว็บค้าง เพราะเราใส่ ShouldQueue ไว้แล้ว ระบบจะเอาไปหย่อนลงตู้ไปรษณีย์ให้ทันที)
            Mail::to($user->email)->send(new EnrollmentStatusMail($user, $courseName, $newStatus == 3 ? 'rejected' : 'approved', $note));

            return redirect()->back()->with('success', 'อัปเดตสถานะเรียบร้อยแล้ว');
        }

        return redirect()->back()->with('error', 'สถานะไม่ถูกต้อง');
    }


    //ยืนยันผู้สมัครทั้งหมด (ที่สถานะเป็น 'รอยืนยัน')

    public function confirmAllParticipants($id)
    {
        Enrollment::where('course_session_id', $id)
            ->where('registration_status', 2)
            ->update(['registration_status' => 1]);

        return redirect()->back()->with('success', 'ยืนยันผู้เข้าร่วมทั้งหมดเรียบร้อยแล้ว');
    }

    // เพิ่มผู้เข้าอบรมคนใหม่
    public function storeParticipant(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|exists:User,username',
            'registration_status' => 'required|in:1,2,3', // 1=สำเร็จ, 2=รอยืนยัน, 3=ยกเลิก
        ]);

        // ตรวจสอบซ้ำกันเหนียว
        $exists = Enrollment::where('course_session_id', $id)
            ->where('username', $request->username)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'ผู้ใช้นี้มีรายชื่อในการลงทะเบียนแล้ว');
        }

        // 🟢 แก้ไขข้อ 4: กำหนดค่าสถานะต่างๆ เป็น NULL
        Enrollment::create([
            'course_session_id' => $id,
            'username' => $request->username,
            'registration_status' => $request->registration_status,
            'registration_date' => now(),
            'completion_status' => null,  // แก้เป็น NULL
            'evaluation_status' => null,  // แก้เป็น NULL
            'final_score' => null         // แก้เป็น NULL
        ]);

        return redirect()->back()->with('success', 'เพิ่มผู้เข้าอบรมเรียบร้อยแล้ว');
    }

    // แสดงหน้าอนุมัติวุฒิบัตร
    public function certificateApproval(Request $request, $id)
    {
        $courseSession = CourseSession::with('course')->findOrFail($id);
        $search = $request->get('search');
        $titles = \App\Models\Title::all();

        // ดึงข้อมูล Enrollment ของ CourseSession นี้ทั้งหมด
        // เงื่อนไขข้อ 1: ไม่กรอง completion หรือ evaluation (ดึงมาหมด)
        // แต่ควรเอาเฉพาะคนที่ registration_status ไม่ใช่ 'ยกเลิก' เพื่อความถูกต้องของข้อมูล
        $query = Enrollment::with(['user.information.title'])
            ->where('course_session_id', $id)
            ->where('registration_status', '1');

        if ($search) {
            $query->whereHas('user.information', function ($q) use ($search) {
                $q->where('firstname', 'LIKE', "%{$search}%")
                    ->orWhere('lastname', 'LIKE', "%{$search}%")
                    ->orWhere('username', 'LIKE', "%{$search}%");
            });
        }

        $enrollments = $query->paginate(20)->withQueryString();

        return view('pages.CourseSession.certificate_approval', compact('courseSession', 'enrollments', 'search', 'titles'));
    }

    // อนุมัติ/ยกเลิก รายบุคคล
    public function updateCertificateStatus(Request $request, $enrollmentId)
    {
        // 1. Load Relation certificate มาด้วยเพื่อใช้ตรวจสอบและลบ
        $enrollment = Enrollment::with(['courseSession.course', 'userInformation.title', 'certificate'])
                        ->findOrFail($enrollmentId);
        
        $status = $request->input('certificate_status'); // 1=อนุมัติ, 0=ไม่อนุมัติ

        // เตรียมข้อมูลที่จะอัปเดต
        $dataToUpdate = [
            'certificate_status' => $status
        ];

        // จัดการวันที่ใน Enrollment
        if ($status == '1') {
            $dataToUpdate['certificate_date'] = Carbon::now();
        } else {
            $dataToUpdate['certificate_date'] = null;
        }

        $enrollment->update($dataToUpdate);

        // --- Logic จัดการ Certificate ---
        if ($status == '1') {
            // กรณีอนุมัติ: สร้าง Certificate (ถ้ายังไม่มี)
            $this->createCertificateRecord($enrollment);
        } else {
            // กรณีไม่อนุมัติ/ยกเลิก (status != 1): ลบ Certificate ทิ้ง
            if ($enrollment->certificate) {
                $enrollment->certificate->delete();
            }
        }

        $msg = $status == '1' ? 'อนุมัติเรียบร้อยแล้ว' : 'ยกเลิกการอนุมัติเรียบร้อยแล้ว';
        return redirect()->back()->with('success', $msg);
    }

    // อนุมัติทั้งหมด (แก้ไขส่วนนี้)
    public function approveAllCertificates($id)
    {
        // เปลี่ยนมาดึง Model พร้อม Relation แทนการดึงแค่ ID
        // เพื่อนำข้อมูลไปสร้าง Certificate ได้เลย
        $enrollments = Enrollment::where('course_session_id', $id)
            ->where('registration_status', 1) // เอาเฉพาะคนที่ลงทะเบียนสำเร็จ (ไม่ใช่ยกเลิก หรือ รออนุมัติ)
            ->with(['courseSession.course', 'userInformation.title'])
            ->get();

        foreach ($enrollments as $enrollment) {
            // อัปเดตสถานะใน Enrollment
            $enrollment->update([
                'certificate_status' => 1,
                'certificate_date' => Carbon::now()
            ]);

            // [เพิ่ม] สร้าง Certificate Record ให้แต่ละคน
            $this->createCertificateRecord($enrollment);
        }

        return redirect()->back()->with('success', 'อนุมัติวุฒิบัตรทั้งหมดเรียบร้อยแล้ว');
    }

    public function completionApproval($id)
    {
        $courseSession = CourseSession::findOrFail($id);

        return view('pages.CourseSession.completion-approval', compact('courseSession'));
    }

    private function createCertificateRecord($enrollment)
    {
        // เช็คก่อนว่ามีข้อมูลอยู่แล้วหรือไม่ (ผ่าน Relation)
        if ($enrollment->certificate) {
            return; // ถ้ามีอยู่แล้ว ไม่ต้องสร้างใหม่
        }

        // ตรวจสอบผ่าน Query อีกครั้งเพื่อความชัวร์ (กรณี Relation ยังไม่อัปเดต)
        $exists = \App\Models\Certificate::where('enrollment_id', $enrollment->enrollment_id)->exists();
        if ($exists) return;

        // 2. ดึงภาษา
        $lang = $enrollment->courseSession->course->language ?? 'th';
        
        // 3. เตรียมชื่อเริ่มต้น (Default Name)
        $fullname = '';
        if ($lang === 'en') {
            $titleEN = $enrollment->userInformation->title->title_en ?? '';
            $fullname = $titleEN . ' ' . $enrollment->userInformation->firstname_en . ' ' . $enrollment->userInformation->lastname_en;
        } else {
            $title = $enrollment->userInformation->title->title_name ?? '';
            $fullname = $title . ' ' . $enrollment->userInformation->firstname . ' ' . $enrollment->userInformation->lastname;
        }

        // 4. สร้างเลข Cert Number (สุ่ม 15 ตัวอักษรพิมพ์ใหญ่)
        $certNumber = strtoupper(Str::random(15)); 

        // 5. บันทึกลง Database
        \App\Models\Certificate::create([
            'enrollment_id' => $enrollment->enrollment_id,
            'cert_number' => $certNumber,
            'fullname_on_cert' => $fullname,
            'issue_date' => now()->toDateString(),
            'language' => $lang,
            'is_change_name' => 0, // เริ่มต้นยังไม่ได้ยืนยัน
            'created_at' => now(),
        ]);
    }

    public function updateParticipantName(Request $request)
    {
        // 1. Validate ข้อมูล
        $request->validate([
            'username' => 'required',
            'title_id' => 'required',
            'enrollment_id' => 'required',
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'firstname_en' => 'required|string|max:255',
            'lastname_en' => 'required|string|max:255',
        ]);

        // 2. อัปเดตตาราง UserInformation เสมอ (ข้อ 4.3, 4.4)
        $userInfo = \App\Models\UserInformation::where('username', $request->username)->first();
        if ($userInfo) {
            $userInfo->update([
                'title_id' => $request->title_id,
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'firstname_en' => $request->firstname_en,
                'lastname_en' => $request->lastname_en,
            ]);
        }

        // 3. ตรวจสอบว่าวุฒิบัตรถูกอนุมัติไปแล้วหรือยัง (ข้อ 4.5)
        $enrollment = \App\Models\Enrollment::with('certificate')->find($request->enrollment_id);

        // ถ้าสถานะเป็น 1 (อนุมัติแล้ว) และมีข้อมูลในตาราง Certificate แล้ว
        if ($enrollment && $enrollment->certificate_status == 1 && $enrollment->certificate) {
            $cert = $enrollment->certificate;
            // ดึงคำนำหน้าใหม่ที่เพิ่งเลือกมาใช้ประกอบชื่อ
            $titleInfo = \App\Models\Title::find($request->title_id);
            
            // เตรียมชื่อให้ตรงกับภาษาของวุฒิบัตร
            if ($cert->language === 'en') {
                $titleEN = $titleInfo ? $titleInfo->title_en : '';
                $fullName = trim("{$titleEN} {$request->firstname_en} {$request->lastname_en}");
            } else {
                $titleTH = $titleInfo ? $titleInfo->title_name : '';
                $fullName = trim("{$titleTH} {$request->firstname} {$request->lastname}");
            }

            // Generate รหัสใบประกาศใหม่ 15 หลัก
            $newCertNumber = strtoupper(Str::random(15));

            // อัปเดตข้อมูลในตาราง Certificate (จะทำให้ QR Code และ Link เก่าเข้าไม่ได้ทันที)
            $cert->update([
                'cert_number' => $newCertNumber,
                'fullname_on_cert' => $fullName,
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'แก้ไขชื่อ-นามสกุลเรียบร้อยแล้ว');
    }
    
    // บันทึกคำนำหน้าผ่าน AJAX
    public function storeTitleAjax(Request $request)
    {
        try {
            // 1. ตรวจสอบข้อมูลที่ส่งเข้ามา (ให้ title_en เป็น nullable)
            $request->validate([
                'title_name' => 'required|string|max:255',
                'title_en'   => 'nullable|string|max:255', 
            ]);

            $titleName = trim($request->title_name);
            // 2. ถ้ากรอก title_en มาให้ลบช่องว่างหัวท้าย ถ้าไม่ได้กรอกให้เป็น null
            $titleEn = $request->filled('title_en') ? trim($request->title_en) : null;

            // 3. ปรับการเช็คข้อมูลซ้ำ 
            $query = \App\Models\Title::where('title_name', $titleName);
            
            // ถ้ามีการกรอก title_en มาด้วย ค่อยเอาไปเช็ค orWhere
            if ($titleEn) {
                $query->orWhere('title_en', $titleEn);
            }

            $exists = $query->first();

            // 4. ถ้ามีอยู่แล้ว ให้ส่ง response แจ้งกลับไปว่าซ้ำ
            if ($exists) {
                return response()->json([
                    'success' => false,
                    'is_duplicate' => true,
                    'message' => 'คำนำหน้านี้มีอยู่ในระบบแล้ว'
                ]);
            }

            // 5. บันทึกข้อมูล (ถ้า $titleEn เป็น null Database ก็จะเก็บเป็น null ปกติ)
            $title = \App\Models\Title::create([
                'title_name' => $titleName,
                'title_en'   => $titleEn
            ]);

            // ส่งข้อมูลกลับไปให้ Frontend วาด Dropdown
            return response()->json([
                'success' => true,
                'title' => $title
            ]);

        } catch (\Exception $e) {
            // ดักจับ Error อื่นๆ เพื่อไม่ให้หน้าเว็บพัง
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
            ], 500);
        }
    }
}
