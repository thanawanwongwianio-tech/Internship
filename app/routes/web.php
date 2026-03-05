<?php

use App\Http\Controllers\ValidateFormController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseSessionController;
use App\Models\CourseSession;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ReportController;
use App\Livewire\Attendance\CheckIn;

use Illuminate\Support\Facades\Mail;
use App\Mail\TestRegistrationMail;

// สร้าง Route โง่ๆ ขึ้นมาอันนึงเพื่อกดยิงอีเมล
Route::get('/test-email', function () {
    // ระบุอีเมลปลายทาง (ใส่อะไรก็ได้ เพราะ Mailtrap ดักไว้หมด)
    $targetEmail = 'user@example.com'; 

    // สั่งส่งอีเมล!
    Mail::to($targetEmail)->send(new TestRegistrationMail());

    return 'ส่งอีเมลทดสอบสำเร็จแล้ว! 🎉 ลองเปิดเช็คในกล่อง Inbox ของ Mailtrap ดูครับ';
});

// Route นี้ต้องเข้าถึงได้โดยไม่ต้อง Login ก่อน (เพื่อเช็คและ Redirect)
// แต่ในตัว Component เราจะบังคับ Login เองเพื่อให้ Laravel จำ Intended URL
Route::get('/attendance/check-in/{secret}', CheckIn::class)
    ->middleware('auth') // บังคับ Login ตรงนี้เลย Laravel จะจำ URL ให้อัตโนมัติ
    ->name('attendance.check-in');

//Guest ก็เข้าได้

// Route::get('/', function () {
//     $sessions = CourseSession::with(['course','locations'])
//         ->withCount([
//             'enrollments as approved_enrollments_count' => function ($q) {
//                 $q->where('registration_status', 'สำเร็จ');
//             }
//         ])
//         ->where('session_status', 'open')
//         ->orderBy('session_start_datetime', 'asc')
//         ->get();

//     return view('pages.Homepage.home', compact('sessions'));
// })->name('home');
Route::get('/', [TrainingController::class, 'index'])->name('home');

Route::get('lang/{locale}', function ($locale) {
    if (!in_array($locale, ['th', 'en'])) {
        abort(400);
    }

    session(['locale' => $locale]);

    return redirect()->back();
})->name('lang.switch');


Route::get('/calendar', function () {
    return view('pages.Homepage.calendar');
})->name('calendar');

Route::get('/calendar/events', [EnrollmentController::class, 'events'])
    ->name('calendar.events');

    Route::get('/calendar/date/{date}', [EnrollmentController::class, 'coursesByDate'])
    ->name('calendar.byDate');



Route::get('/detailcourse', function () {
    return view('pages.Homepage.detailcourse');
})->name('detailcourse');

//โหลด pdf วุฒิบัตร
        Route::any('/enrollment/certificate/{cert_number}', [EnrollmentController::class, 'downloadCertificate'])
            ->name('enrollment.certificate');

// หน้าตรวจสอบวุฒิบัตร ()
Route::get('/verification/{cert_number}', [EnrollmentController::class, 'verifyCertificate'])
    ->name('certificate.verify');

// Login & Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/loginTest', [AuthController::class, 'loginTest'])->name('loginTest');

// Google Auth
// รับ {type} เพื่อแยกว่ากดมาจากปุ่ม Login หรือ Register
Route::get('/auth/google/redirect/{type}', [GoogleAuthController::class, 'redirect'])
    ->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('auth.google.callback');
// หน้ากรอกข้อมูลเพิ่มเติม (สมัครสมาชิกแล้วข้อมูลไม่ครบ)
Route::get('/auth/google/continue', [GoogleAuthController::class, 'showContinueForm'])
    ->name('auth.google.continue');
// บันทึกข้อมูลจากหน้า continue ลง Database
Route::post('/auth/google/store', [GoogleAuthController::class, 'storeGoogleUser'])
    ->name('auth.google.store');

// test ASM Validate form
// Route::get('/validate-enrollment', [ValidateFormController::class, 'checkAccess'])->name('validateEnrollment');
Route::post('/send', [ValidateFormController::class, 'sendSigned'])->name('sendtoassess');
Route::get('/status/check', [ValidateFormController::class, 'checkStatus'])->name('checkStatus');

        Route::get(
            '/training/{courseSession}',
            [TrainingController::class, 'detail']
        )->name('training.detail');
//Authen
Route::middleware(['auth'])->group(function () {

    // เข้าได้ทุก Role 1,2,3
    Route::middleware(['role:1,2,3'])->group(function () {
        Route::get('/statusenrollment', [EnrollmentController::class, 'index'])->name('statusenrollment');
        Route::patch(
            '/enrollment/{enrollment}/cancel',
            [EnrollmentController::class, 'cancel']
        )->name('enrollment.cancel');


        Route::get('historyenrollment', [EnrollmentController::class, 'historyenrollment'])
            ->name('historyenrollment');

        // Route::get('/historyenrollment', function () {
        //     return view('pages.historyenrollment');
        // })->name('historyenrollment');



        Route::prefix('user_manage')->group(function () {
            Route::get('/{username}/edit', [UserController::class, 'edit'])->name('user.edit');
            Route::put('/{username}', [UserController::class, 'update'])->name('user.update');
            Route::get('/{username}/edit_info', [UserController::class, 'editInfo'])->name('user.edit_info');
            Route::put('/{username}/info', [UserController::class, 'updateInfo'])->name('user.update_info');
        });

        // Route::get(
        //     '/training/{courseSession}',
        //     [TrainingController::class, 'detail']
        // )->name('training.detail');

        Route::post(
            '/training/{courseSession}/register',
            [TrainingController::class, 'register']
        )->name('training.register');
    });

    // Super และ Admin 1,2
    Route::middleware(['role:1,2'])->group(function () {

        // Route สำหรับสร้าง QR Code (AJAX)
            Route::post('/attendance/qr/generate', [AttendanceController::class, 'generateQrCode'])->name('attendance.qr.generate');

        // Route สำหรับยกเลิก QR Code (AJAX)
        Route::post('/attendance/qr/stop', [AttendanceController::class, 'stopQrCode'])->name('attendance.qr.stop');

        // ✅ เพิ่ม Route นี้: เอาไว้ดึง QR ล่าสุดที่ยังไม่หมดอายุ
        Route::get('/attendance/qr/active/{check_point_id}', [AttendanceController::class, 'getActiveQrCode'])
            ->name('attendance.qr.active');

        Route::prefix('course-session')->group(function () {
            Route::get('/', [CourseSessionController::class, 'index'])->name('course-session.index');
            Route::get('/create', [CourseSessionController::class, 'create'])->name('course-session.create');
            Route::post('/store', [CourseSessionController::class, 'store'])->name('course-session.store');
            Route::get('/edit/{id}', [CourseSessionController::class, 'edit'])->name('course-session.edit');
            Route::put('/update/{id}', [CourseSessionController::class, 'update'])->name('course-session.update');
            Route::delete('/destroy/{id}', [CourseSessionController::class, 'destroy'])->name('course-session.destroy');
            Route::get('/info/{id}', [CourseSessionController::class, 'show'])->name('course-session.show');
            Route::post('/toggle-status/{id}', [CourseSessionController::class, 'toggleStatus'])->name('course-session.toggle-status');

            // เช็คชื่อ
            Route::get('/{id}/attendance', [AttendanceController::class, 'showAttendanceSheet'])->name('course-session.attendance-check');
            Route::post('/attendance/mark', [AttendanceController::class, 'markAttendance'])->name('attendance.mark');

            // จัดการรายชื่อ
            Route::get('/{id}/participants', [CourseSessionController::class, 'participants'])->name('course-session.participants');
            // ปุ่มยืนยัน / ยกเลิก รายบุคคล
            Route::post('/enrollment/{enrollment_id}/update-status', [CourseSessionController::class, 'updateEnrollmentStatus'])->name('enrollment.update-status');
            // ปุ่มยืนยันทั้งหมด
            Route::post('/{id}/participants/confirm-all', [CourseSessionController::class, 'confirmAllParticipants'])->name('course-session.participants.confirm-all');

            Route::post('/{id}/participants/store', [CourseSessionController::class, 'storeParticipant'])->name('course-session.participants.store');
            // อนุมัติวุฒิบัตร
            Route::get('/{id}/certificate-approval', [CourseSessionController::class, 'certificateApproval'])->name('course-session.certificate-approval');
            Route::post('/{id}/approve-all-certificates', [CourseSessionController::class, 'approveAllCertificates'])->name('course-session.approve-all-certificates');
            // อนุมัติรายบุคคล
            Route::post('/enrollment/{id}/update-certificate', [CourseSessionController::class, 'updateCertificateStatus'])->name('enrollment.update-certificate');
            //แก้ไขชื่อ-นามสกุล ในวุฒิบัตร
            Route::post('/update-participant-name', [CourseSessionController::class, 'updateParticipantName'])->name('course-session.update_participant_name');
            // เพิ่มคำนำหน้าใหม่ (AJAX)
            Route::post('/title/ajax-store', [CourseSessionController::class, 'storeTitleAjax'])->name('course-session.store_title_ajax');
            // อนุมัติผลการอบรม
            Route::get('/{id}/completion-approval', [CourseSessionController::class, 'completionApproval'])->name('course-session.completion-approval');
        });

        // AJAX/API Routes ที่ใช้ในหน้า Admin
        Route::get('/course-session/location/type/{type}', [CourseSessionController::class, 'getLocationsByType']);
        Route::get('/course-session/location/schedule/{id}', [CourseSessionController::class, 'getLocationSchedule']);
        Route::get(
            '/locations/{id}/schedule',
            [CourseSessionController::class, 'getLocationSchedule']
        )->name('locations.schedule');

        // รายงาน
        Route::prefix('report')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('report.index');
            Route::get('/show/{id}', [ReportController::class, 'show'])->name('report.show');
            Route::get('/monthly', [ReportController::class, 'monthlyReport'])->name('report.monthly');
            Route::get('/export/monthly', [ReportController::class, 'exportMonthly'])->name('report.export.monthly');
            Route::get('/export/all', [ReportController::class, 'exportCourseSession'])->name('report.export.all');
            Route::get('/export/{course_session_id}/participants', [ReportController::class, 'exportParticipants'])->name('report.export.participants');
        });
    });

    // Super Admin 1
    Route::middleware(['role:1'])->group(function () {

        Route::prefix('course')->group(function () {
            Route::get('/', [CourseController::class, 'index'])->name('course.index');
            Route::get('/create', [CourseController::class, 'create'])->name('course.create');
            Route::post('/store', [CourseController::class, 'store'])->name('course.store');
            Route::get('/edit/{id}', [CourseController::class, 'edit'])->name('course.edit');
            Route::put('/update/{id}', [CourseController::class, 'update'])->name('course.update');
            Route::delete('/destroy/{id}', [CourseController::class, 'destroy'])->name('course.destroy');
        });

        Route::prefix('location')->group(function () {
            Route::get('/', [LocationController::class, 'index'])->name('location');
            Route::get('/create', [LocationController::class, 'create'])->name('location.create');
            Route::post('/store', [LocationController::class, 'store'])->name('location.store');
            Route::get('/edit/{id}', [LocationController::class, 'edit'])->name('location.edit');
            Route::put('/update/{id}', [LocationController::class, 'update'])->name('location.update');
            Route::delete('/destroy/{id}', [LocationController::class, 'destroy'])->whereNumber('id')->name('location.destroy');
            Route::post('/toggle/{id}', [LocationController::class, 'toggle'])->name('location.toggle');
        });

        Route::prefix('user_manage')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('user_manage');
            Route::get('/add', [UserController::class, 'create'])->name('add_user');
            Route::post('/add', [UserController::class, 'store'])->name('user.store');
            Route::get('/{username}/info', [UserController::class, 'createInfo'])->name('user.create_info');
            Route::post('/{username}/info', [UserController::class, 'storeInfo'])->name('user.store_info');
            Route::delete('/{username}', [UserController::class, 'destroy'])->name('user.destroy');
            // ยกเลิกการเพิ่มผู้ใช้และลบข้อมูลที่ค้างอยู่
            Route::post('/{username}/cancel-creation', [UserController::class, 'cancelCreation'])->name('user.cancel_creation');
        });
    });
});
