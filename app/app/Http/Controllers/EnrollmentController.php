<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Certificate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use setasign\Fpdi\Fpdi; // Library FPDI จัดการไฟล์ PDF Template
use Illuminate\Support\Facades\Mail;
use App\Mail\EnrollmentStatusMail;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
    //         $user = Auth::user(); // ผู้ใช้ปัจจุบัน

    //         $sortColumn = $request->get('sort', 'enrollment_id');
    //         $sortDirection = $request->get('direction', 'asc');
    //         $search = $request->get('search');
    //         $filter = $request->get('filter', 'all');

    //         $allowedColumns = ['enrollment_id', 'registration_date', 'registration_status'];
    //         if (!in_array($sortColumn, $allowedColumns)) {
    //             $sortColumn = 'enrollment_id';
    //         }

    //         if (!in_array($sortDirection, ['asc', 'desc'])) {
    //             $sortDirection = 'asc';
    //         }

    //         // 1. เริ่ม Query
    //         $query = Enrollment::with(['courseSession.course','courseSession.locations']);

    //         // 2. จำกัดการเห็นข้อมูลตาม role
    //         // role_id = 3 คือ user → เห็นเฉพาะของตัวเอง
    //         if (in_array($user->role_id, [3,2,1])) {
    //             $query->where('username', $user->username);
    //         }
    //         // admin / superadmin ไม่ต้อง where เพิ่ม

    //         // 3. Search
    //     if ($search) {
    //         $query->where(function ($q) use ($search) {
    //             $searchTerm = '%' . $search . '%';
    //             $q->where('registration_status', 'LIKE', $searchTerm)
    //               ->orWhereHas('courseSession.course', function ($q2) use ($searchTerm) {
    //                   $q2->where('course_name_th', 'LIKE', $searchTerm)
    //                      ->orWhere('course_name_en', 'LIKE', $searchTerm);
    //               });
    //         });
    //     }

    //         // 4. Filter
    //         if ($filter === 'completed') {
    //             $query->where('completion_status', 1);
    //         } elseif ($filter === 'incomplete') {
    //             $query->where('completion_status', 0);
    //         } elseif ($filter === 'success') {
    //             $query->where('registration_status', 1);
    //         } elseif ($filter === 'pending') {
    //             $query->where('registration_status', 2);
    //         } elseif ($filter === 'cancelled') {
    //             $query->where('registration_status', 3);
    //         }

    //         // 5. Pagination
    //         // $enrollments = $query
    //         //     ->orderBy($sortColumn, $sortDirection)
    //         //     ->paginate(10)
    //         //     ->withQueryString();
    //         // $enrollments = $query->paginate(10)->appends($request->all());
    //     // ✅ เรียงข้อมูลล่าสุดก่อน
    //     $enrollments = $query
    //         ->orderByDesc('registration_date') // หรือ created_at
    //         ->paginate(10)
    //         ->withQueryString();
    //             // ✅ ถ้าเป็น AJAX → ส่งเฉพาะ table
    //     if ($request->ajax()) {
    //     return view('pages.statusenrollment', [
    //         'enrollments' => $enrollments
    //     ])->render();
    // }


    //         return view(
    //             'pages.statusenrollment',
    //             compact('enrollments', 'sortColumn', 'sortDirection', 'search', 'filter')
    //         );
        return view('pages.statusenrollment');
    }

    public function cancel(Request $request, Enrollment $enrollment)
    {
        $user = Auth::user();

        // user ธรรมดา ยกเลิกได้เฉพาะของตัวเอง (Logic เดิม)
        if ($user->role_id == 3 && $enrollment->username !== $user->username) {
            abort(403);
        }

        // ถ้าเคยยกเลิกแล้ว (Logic เดิม)
        if ($enrollment->registration_status == 3) {
            return back()->with('error', 'รายการนี้ถูกยกเลิกไปแล้ว');
        }

        // Validate: บังคับกรอก note ทั้ง User และ Admin
        $request->validate([
            'note' => 'required|string|max:255',
        ]);

        // กำหนดค่า cancel_by
        // ถ้าเป็น Role 3 ให้เป็น 'user'
        // ถ้าไม่ใช่ (เป็น Admin) ให้เป็น 'admin'
        $cancelBy = $user->role_id == 3 ? 'user' : 'admin';

        $enrollment->update([
            'registration_status' => 3,
            'cancel_by' => $cancelBy,
            'note' => $request->note,
        ]);

        // 🟢 เตรียมข้อมูลส่งเข้าอีเมล
        $user = $enrollment->user;
        $courseName = $enrollment->courseSession->course->course_name_th ?? $enrollment->courseSession->course->course_name_en ?? 'ไม่ระบุชื่อคอร์ส';
        $note = $request->note; // ข้อความ note ที่ใส่ตอนยกเลิก (ถ้ามี)

        // 🟢 สั่งส่งอีเมล! (ไม่ต้องกลัวเว็บค้าง เพราะเราใส่ ShouldQueue ไว้แล้ว ระบบจะเอาไปหย่อนลงตู้ไปรษณีย์ให้ทันที)
        Mail::to($user->email)->send(new EnrollmentStatusMail($user, $courseName, 'canceled', $note));

        return back()->with('success', 'ยกเลิกการลงทะเบียนเรียบร้อยแล้ว');
    }
    
    public function historyenrollment(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now();
        $search = $request->get('search');

        $query = Enrollment::with(['courseSession.course'])
            ->where('username', $user->username)

            // เคยลงทะเบียนสำเร็จ
            ->where('registration_status', 1)

            // session อยู่ระหวางที่เริ่มแล้ว (ไม่เอา session ที่ยังไม่เริ่ม)
            ->whereHas('courseSession', function ($q) use ($now) {
                $q->whereNotNull('session_start_datetime')
                ->where('session_start_datetime', '<', $now);
            });

        // 🔍 Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('courseSession.course', function ($q2) use ($search) {
                    $q2->where('course_name_th', 'LIKE', "%{$search}%")
                    ->orWhere('course_name_en', 'LIKE', "%{$search}%");
                });
            });
        }

        $enrollments = $query
            ->orderByDesc('enrollment_id')
            ->paginate(10)
            ->withQueryString();

    // ✅ ถ้าเป็น AJAX → ส่งเฉพาะ table
        if ($request->ajax()) {
            return view('pages.historyenrollment', compact('enrollments'))->render();}

        return view('pages.historyenrollment', compact('enrollments', 'search'));
        }
    //     public function events()
    //     {
    //         $sessions = \App\Models\CourseSession::with('course')->get();

    //     return response()->json(
    //         $sessions->map(fn ($s) => [
    //             'title' => $s->course->course_name_th,
    //             'start' => \Carbon\Carbon::parse($s->session_start_datetime)->toDateString(),
    //             'end'   => \Carbon\Carbon::parse($s->session_start_datetime)->addDay()->toDateString(),
    //             'allDay' => true,
    //         ])
    //     );
    // }
    public function events()
    {
        $locale = app()->getLocale(); // th / en

        $sessions = \App\Models\CourseSession::with('course')
            ->where('session_status', 'open')
            ->whereNotNull('session_start_datetime')
            ->whereNotNull('session_end_datetime')
            ->get();

        return response()->json(
            $sessions->map(fn ($s) => [
                'id'    => $s->course_session_id,

                'title' => $locale === 'en'
                    ? ($s->course->course_name_en ?? $s->course->course_name_th)
                    : $s->course->course_name_th,

                // ✅ ใช้ datetime เต็มรูปแบบ
                'start' => Carbon::parse($s->session_start_datetime)->format('Y-m-d H:i:s'),
                'end'   => Carbon::parse($s->session_end_datetime)->format('Y-m-d H:i:s'),

                'allDay' => false,

                // ส่ง date เผื่อใช้ตอนคลิก
                'extendedProps' => [
                    'date' => Carbon::parse($s->session_start_datetime)->toDateString(),
                ],
            ])
        );
    }

    // public function coursesByDate($date)
    // {
    //     $sessions = \App\Models\CourseSession::with('course', 'locations')
    //         ->whereDate('session_start_datetime', $date)
    //         ->get();

    //     return view('pages.Homepage.calendar_by_date', compact('sessions', 'date'));
    // }
    public function coursesByDate($date)
    {
        $locale = app()->getLocale();

        $sessions = \App\Models\CourseSession::with('course', 'locations')
            ->where('session_status', 'open')   // ✅ เฉพาะที่เปิด
            ->whereDate('session_start_datetime', $date)
            ->get();

        return view('pages.Homepage.calendar_by_date', compact('sessions', 'date', 'locale'));
    }

    // วุฒิบัตร
    public function downloadCertificate(Request $request, $cert_number)
    {
        // 1. ค้นหาข้อมูลจากตาราง Certificate โดยใช้ cert_number (ทำก่อนเช็ค Auth)
        $cert = \App\Models\Certificate::where('cert_number', $cert_number)->first();

        if (!$cert) {
            return abort(404, 'ไม่พบข้อมูลวุฒิบัตรนี้ในระบบ');
        }

        // 2. ดึงข้อมูล Enrollment
        $enrollment = $cert->enrollment()
                           ->with(['userInformation.title', 'courseSession.course', 'courseSession.locations'])
                           ->first();

        if (!$enrollment) {
            return abort(404, 'ไม่พบข้อมูลการลงทะเบียนที่เกี่ยวข้อง');
        }

        // 3. ตรวจสอบสถานะการอนุมัติ (ถ้าไม่อนุมัติ ใครก็ห้ามดู)
        if ($enrollment->certificate_status != 1) {
             return abort(403, 'วุฒิบัตรยังไม่ได้รับการอนุมัติ');
        }

        $user = Auth::user(); // ดึง User (จะเป็น null ถ้าไม่ได้ Login)

        // 4. Logic ตรวจสอบสิทธิ์ (Permission Check)

        // กรณี: ยังไม่ได้ยืนยันชื่อ (is_change_name = 0)
        // -> บังคับต้องเป็นเจ้าของเท่านั้น (Guest ดูไม่ได้)
        // if ($cert->is_change_name == 0) {
        //     if (!$user) {
        //         // ถ้ายังไม่ Login ให้ไป Login ก่อน
        //         return redirect()->route('login');
        //     }
        //     // ถ้า Login แล้ว แต่ไม่ใช่เจ้าของ (และไม่ใช่ Admin role 1,2) -> ห้ามเข้า
        //     if ($user->role_id == 3 && $enrollment->username !== $user->username) {
        //         abort(403, 'Unauthorized action.');
        //     }
        // }
        // กรณี: ยืนยันชื่อแล้ว (is_change_name = 1)
        // -> ปล่อยผ่านให้ Guest ดูได้เลย (Public Access)


        // --- ส่วนจัดการชื่อ (POST) ---
        $fullNameDisplay = $cert->fullname_on_cert;

        // การแก้ไขชื่อ (POST) ทำได้เฉพาะตอนยังไม่ยืนยัน และต้อง Login แล้วเท่านั้น
        if ($request->isMethod('post') && $cert->is_change_name == 0) {

            if (!$user) abort(403); // กัน Guest ยิง Post

            // ย้าย Validate มาไว้ในนี้ (เพื่อไม่ให้กระทบตอน GET)
            $request->validate([
                'firstname' => 'required|string',
                'lastname' => 'required|string',
                'firstname_en' => 'required|string',
                'lastname_en' => 'required|string',
            ]);

            if ($cert->language === 'en') {
                $titleNameEN = optional($enrollment->userInformation->title)->title_en ?? '';
                $fullNameToSave = $titleNameEN . '' . $request->firstname_en . ' ' . $request->lastname_en;
            } else {
                $titleName = optional($enrollment->userInformation->title)->title_name ?? '';
                $fullNameToSave = $titleName . ' ' . $request->firstname . ' ' . $request->lastname;
            }

            $cert->update([
                'fullname_on_cert' => $fullNameToSave,
                'is_change_name' => 1,
                'updated_at' => now(),
            ]);

            $fullNameDisplay = $fullNameToSave;
        }

        // --- เริ่มสร้าง PDF ---

        if (!defined('FPDF_FONTPATH')) {
            define('FPDF_FONTPATH', public_path('asset/fonts/'));
        }

        $pdf = new Fpdi();
        $pdf->AddFont('NotoSansThai', '', 'NotoSansThai-Regular.php');
        $pdf->AddFont('NotoSansThai', 'B', 'NotoSansThai-Bold.php');

        $isEnglish = ($cert->language === 'en');
        $templateFilename = $isEnglish ? 'eng_certificate_template.pdf' : 'certificate_template.pdf';
        $templatePath = public_path('asset/templates/' . $templateFilename);

        if (!file_exists($templatePath)) {
            dd("หาไฟล์ Template ไม่เจอ: " . $templateFilename);
        }

        $pageCount = $pdf->setSourceFile($templatePath);
        $tplId = $pdf->importPage(1);
        $pdf->AddPage('L');
        $pdf->useTemplate($tplId, 0, 0, 297);

        // ชื่อ-นามสกุล
        $pdf->SetFont('NotoSansThai', 'B', 20);
        $pdf->SetXY(0, 70);
        $pdf->Cell(297, 10, iconv('UTF-8', 'cp874', $fullNameDisplay), 0, 1, 'C');

        // ชื่อหลักสูตร
        $pdf->SetFont('NotoSansThai', 'B', 16);
        $pdf->SetXY(0, 101);

        if ($isEnglish) {
            $courseName = $enrollment->courseSession->course->course_name_en ?? $enrollment->courseSession->course->course_name_th;
        } else {
            $courseName = $enrollment->courseSession->course->course_name_th;
        }
        $pdf->MultiCell(297, 8, iconv('UTF-8', 'cp874', $courseName), 0, 'C');

        // วันที่อนุมัติ
        $pdf->SetFont('NotoSansThai', '', 16);
        $pdf->SetXY(0, 115);

        $issueDate = $cert->issue_date ? Carbon::parse($cert->issue_date) : Carbon::now();
        $DateStr = $this->formatDate($issueDate, $isEnglish);

        $prefixDate = $isEnglish ? "Given  " : "ให้ไว้ ณ วันที่ ";
        $fullDateStr = $prefixDate . $DateStr;

        $pdf->Cell(297, 10, iconv('UTF-8', 'cp874', $fullDateStr), 0, 1, 'C');

        //วันที่อบรม
       /* if ($enrollment->courseSession->session_start_datetime) {
            $pdf->SetXY(0, 124);

            $startDate = Carbon::parse($enrollment->courseSession->session_start_datetime);
            $startDateStr = $this->formatDate($startDate, $isEnglish);

            $prefixStart = $isEnglish ? "Training Date  " : "ฝึกอบรมเมื่อวันที่ ";
            $fullStartStr = $prefixStart . $startDateStr;

            $pdf->Cell(297, 10, iconv('UTF-8', 'cp874', $fullStartStr), 0, 1, 'C');
        } */

        // สถานที่อบรม (Location)
        /* $locations = $enrollment->courseSession->locations->pluck('room_name')->filter()->implode(', ');

        if (!empty($locations)) {
            $pdf->SetXY(0, 134.5);
            $pdf->SetFont('NotoSansThai', '', 16);

            $prefixLoc = $isEnglish ? "at " : "ณ ";
            $fullLocStr = $prefixLoc . $locations;

            $pdf->Cell(297, 10, iconv('UTF-8', 'cp874', $fullLocStr), 0, 1, 'C');
        } */
       // สถานที่อบรม (Location) แบบ Fix
        $pdf->SetXY(0, 128); // ขยับตำแหน่ง Y ลงมาจากวันที่อนุมัติ
        $pdf->SetFont('NotoSansThai', '', 16);

        if ($isEnglish) {
            $fullLocStr = "at Burapha University Library";
        } else {
            $fullLocStr = "ณ สำนักหอสมุด มหาวิทยาลัยบูรพา";
        }

        $pdf->Cell(297, 10, iconv('UTF-8', 'cp874', $fullLocStr), 0, 1, 'C');

        // ลายเซ็น
        $sigPath = public_path('asset/images/signature_certificate.png');

        // ลายเซ็น
        $sigPath = public_path('asset/images/signature_certificate.png');
        if (file_exists($sigPath)) {
            $pdf->Image($sigPath, 118, 144, 60, 0);
        }

        // QR Code & Verify Link
        $verifyUrl = route('certificate.verify', ['cert_number' => $cert_number]);

        // สร้าง QR Code
        // ใช้ API สร้าง QR Code (ไม่ต้องลง Library เพิ่ม)
        $qrApiUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($verifyUrl);

        $pdf->Image($qrApiUrl, 245, 160, 25, 25, 'PNG');

        //Link Text
        /* $pdf->SetXY(145, 175); // เริ่มเขียนจาก X=145
        $pdf->SetFont('NotoSansThai', '', 7);

        $verifyText = "Verify this certificate at:\n" . $verifyUrl;
        $pdf->MultiCell(110, 5, iconv('UTF-8', 'cp874', $verifyText), 0, 'R'); */

        return response($pdf->Output('I', 'certificate.pdf'), 200)
            ->header('Content-Type', 'application/pdf');
    }
    // Helper แปลงวันที่ไทย
    private function formatDate($date, $isEnglish)
    {
        if ($isEnglish) {
            $months = [
                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
            ];
            return $date->day . '  ' . $months[$date->month] . '  ' . ($date->year);
        } else {
            $months = [
                1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
                5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
                9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
            ];
            return $date->day . ' ' . $months[$date->month] . ' พ.ศ. ' . ($date->year + 543);
        }
    }

    // หน้าตรวจสอบวุฒิบัตร (ใครเข้าก็ได้)
    public function verifyCertificate($cert_number)
    {
        $cert = \App\Models\Certificate::where('cert_number', $cert_number)->first();
        // ถ้าไม่เจอ แสดง 404 หรือหน้า Error
        if (!$cert) {
            return view('pages.cert_not_found');
        }

        // โหลดความสัมพันธ์
        $enrollment = $cert->enrollment()
                           ->with(['courseSession.course'])
                           ->first();

        if (!$enrollment) {
            abort(404, 'ข้อมูลไม่สมบูรณ์');
        }

        // ส่งข้อมูลไปที่ View
        return view('pages.cert_verification', compact('cert', 'enrollment'));
    }
}
