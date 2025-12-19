<?php

namespace App\Http\Controllers;

use App\Models\CourseSession;

class CourseSessionPublicController extends Controller
{
public function detail(CourseSession $courseSession)
{
    $courseSession->load([
        'course',
        'locations',
        'enrollments'
    ]);

    return view('Homepage.detail', compact('courseSession'));
}

}
