<?php
namespace App\Http\Controllers;

use App\Models\CourseSession;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index()
    {
        $sessions = CourseSession::with([
            'course',
            'locations'
        ])->withCount('enrollments')->get();

        return view('pages.Homepage.home', compact('sessions'));
    }

    public function detail(CourseSession $courseSession)
    {
        $courseSession->load([
            'course',
            'locations',
            'enrollments'
        ]);

        return view('pages.Homepage.detail', compact('courseSession'));
    }


    
}


