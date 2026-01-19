<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseSession;
use App\Models\Course;
use App\Models\Location;
use App\Models\Enrollment;
use App\Models\User;

class ReportController extends Controller
{   
    public function index() {
        return view('pages.Report.index');
    }

    public function dashboard() {
        return view('pages.Report.dashboard');
    }
}