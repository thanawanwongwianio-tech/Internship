<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sortColumn = $request->get('sort', 'course_id');
        $sortDirection = $request->get('direction', 'asc');

        $allowedColumns = ['course_id', 'course_name_th', 'course_name_en', 'status'];
        if (!in_array($sortColumn, $allowedColumns)) {
            $sortColumn = 'course_id';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        $courses = Course::where('deleted_at', null)->orderBy($sortColumn, $sortDirection)->paginate(10);

        return view('pages.Course.index', compact('courses', 'sortColumn', 'sortDirection'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.Course.form', ['course' => null]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_name_th' => 'required|string|max:255',
            'course_name_en' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $validated['status'] = $request->input('status') ? 1 : 0;
        $validated['created_at'] = now();

        $course = Course::create($validated);
        return redirect()->route('course')->with('success', 'Course created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $course = Course::findOrFail($id);
        echo "<script>";
        echo "console.log(" . json_encode($course) . ");";
        echo "</script>";
        return view('pages.Course.form', ['course' => $course]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'course_name_th' => 'required|string|max:255',
            'course_name_en' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $validated['status'] = $request->input('status') ? 1 : 0;

        $course = Course::findOrFail($id);
        $course->update($validated);
        return redirect()->route('course')->with('success', 'Course updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $course = Course::findOrFail($id);
        $course['deleted_at'] = now();
        $course->save();
        return redirect()->route('course')->with('success', 'Course deleted successfully');
    }
}
