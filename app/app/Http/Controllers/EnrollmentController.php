<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use setasign\Fpdi\Fpdi; // Library FPDI จัดการไฟล์ PDF Template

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

        // session จบแล้ว
        ->whereHas('courseSession', function ($q) use ($now) {
            $q->whereNotNull('session_end_datetime')
              ->where('session_end_datetime', '<', $now);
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
    public function events()
    {
        $sessions = \App\Models\CourseSession::with('course')->get();

    return response()->json(
        $sessions->map(fn ($s) => [
            'title' => $s->course->course_name_th,
            'start' => \Carbon\Carbon::parse($s->session_start_datetime)->toDateString(),
            'end'   => \Carbon\Carbon::parse($s->session_start_datetime)->addDay()->toDateString(),
            'allDay' => true,
        ])
    );
}
public function coursesByDate($date)
{
    $sessions = \App\Models\CourseSession::with('course', 'locations')
        ->whereDate('session_start_datetime', $date)
        ->get();

    return view('pages.Homepage.calendar_by_date', compact('sessions', 'date'));
}

    // วุฒิบัตร
    public function downloadCertificate($enrollment_id)
    {
        $user = Auth::user();

        // ดึงข้อมูล
        $enrollment = Enrollment::with(['userInformation.title', 'courseSession.course'])
                        ->findOrFail($enrollment_id);
        // 1. Check Permission
        if ($user->role_id == 3 && $enrollment->username !== $user->username) {
            abort(403, 'Unauthorized action.');
        }

        // 2. Check Status
        if ($enrollment->certificate_status != 1) {
             return back()->with('error', 'วุฒิบัตรยังไม่ได้รับการอนุมัติ');
        }

        if (!defined('FPDF_FONTPATH')) {
            // เช็คว่าโฟลเดอร์ในเครื่องจริงชื่อ 'asset' หรือ 'assets' (โค้ดเก่าคุณใช้ asset ไม่มี s)
            define('FPDF_FONTPATH', public_path('asset/fonts/'));
        }

        // 3. เริ่มสร้าง PDF (Library จะโหลด config จากบรรทัดบนทันที)
        $pdf = new Fpdi();

        // เพิ่ม Font (ต้องมีไฟล์ .php และ .z ในโฟลเดอร์ asset/fonts/)
        $pdf->AddFont('NotoSansThai', '', 'NotoSansThai-Regular.php');

        // ถ้าไฟล์จริงชื่อ "THSarabunNew Bold.php" ก็ใช้ตามนี้ได้เลย
        $pdf->AddFont('NotoSansThai', 'B', 'NotoSansThai-Bold.php');

        //แยก th, en
        $courseLang = $enrollment->courseSession->course->language; // 'th' หรือ 'en'
        $isEnglish = ($courseLang === 'en');
        // เลือกชื่อไฟล์ Template ตามภาษา
        $templateFilename = $isEnglish ? 'eng_certificate_template.pdf' : 'certificate_template.pdf';
        $templatePath = public_path('asset/templates/' . $templateFilename);

        if (!file_exists($templatePath)) {
            // Error แจ้งเตือนชัดเจนว่าหาไฟล์ไหนไม่เจอ
            dd("หาไฟล์ Template ไม่เจอ: " . $templateFilename . " (ตรวจสอบโฟลเดอร์ public/asset/templates/)");
        }


        if (!file_exists($templatePath)) {
            dd("หาไฟล์ Template ไม่เจอที่: " . $templatePath); // ดัก Error ไว้เช็ค
        }

        $pageCount = $pdf->setSourceFile($templatePath);
        $tplId = $pdf->importPage(1);
        $pdf->AddPage('L'); // แนวนอน
        $pdf->useTemplate($tplId, 0, 0, 297);

        // --- ส่วนเขียนข้อมูล ---

        // 1. ชื่อ-นามสกุล
        $pdf->SetFont('NotoSansThai', 'B', 18);
        $pdf->SetXY(0, 70);
        $titleName = optional($enrollment->userInformation->title)->title_name ?? '';
        $fullName = $titleName . '  ' . $enrollment->userInformation->firstname . '  ' . $enrollment->userInformation->lastname;
        $pdf->Cell(297, 10, iconv('UTF-8', 'cp874', $fullName), 0, 1, 'C');

        // 2. ชื่อหลักสูตร
        $pdf->SetFont('NotoSansThai', 'B', 16);
        $pdf->SetXY(0, 99);
        if ($isEnglish) {
            // ถ้าเป็น Eng ให้ใช้ชื่อ Eng (ถ้าไม่มีให้ถอยกลับมาใช้ชื่อ Th)
            $courseName = $enrollment->courseSession->course->course_name_en ?? $enrollment->courseSession->course->course_name_th;
        } else {
            $courseName = $enrollment->courseSession->course->course_name_th;
        }
        $pdf->MultiCell(297, 8, iconv('UTF-8', 'cp874', $courseName), 0, 'C');

        // 3. วันที่อนุมัติ
        $pdf->SetFont('NotoSansThai', '', 16);
        $pdf->SetXY(10, 116.8);

        // เดี๋ยวมาแก้ วันที่ ให้ดึงจาก DB
        $certDate = $enrollment->certificate_date ? Carbon::parse($enrollment->certificate_date) : Carbon::now();
        $Date = $this->formatDate($certDate, $isEnglish);

        $pdf->Cell(297, 10, iconv('UTF-8', 'cp874', "$Date"), 0, 1, 'C');

        // ลายเซ็น
        $sigPath = public_path('asset/images/signature_certificate.png');
        // เช็คก่อนว่ามีไฟล์ไหม
        if (file_exists($sigPath)) {
            // $pdf->Image('path_to_file', x, y, width, height);
            $pdf->Image($sigPath, 115, 145, 0, 0);
        }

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

}
