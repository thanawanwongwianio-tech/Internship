<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HistoryEnrollmentTable extends Component
{
    use WithPagination;

    public $search = '';
    public $sortColumn = 'session_end_datetime';
    public $sortDirection = 'desc';

    public function sortBy($column)
    {
        $allowedColumns = ['session_start_datetime', 'session_end_datetime', 'completion_status'];
        if (!in_array($column, $allowedColumns)) {
            return;
        }

        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function paginationView()
    {
        return 'pagination::tailwind';
    }

    public function render()
    {
        $user = Auth::user();
        $now = Carbon::now();

        $query = Enrollment::with(['courseSession.course', 'courseSession.locations'])
            ->where('username', $user->username)
            // เคยลงทะเบียนสำเร็จ
            ->where('registration_status', 1)
            // session จบแล้ว
            ->whereHas('courseSession', function ($q) use ($now) {
                $q->whereNotNull('session_end_datetime')
                  ->where('session_end_datetime', '<', $now);
            });

        // 🔍 Search
        if ($this->search) {
            $query->where(function ($q) {
                $searchTerm = '%' . $this->search . '%';
                $q->whereHas('courseSession.course', function ($q2) use ($searchTerm) {
                    $q2->where('course_name_th', 'LIKE', $searchTerm)
                       ->orWhere('course_name_en', 'LIKE', $searchTerm);
                });
            });
        }

        // Sort by columns with proper mapping
        if ($this->sortColumn === 'session_start_datetime') {
            $query->leftJoin('CourseSession', 'Enrollment.course_session_id', '=', 'CourseSession.course_session_id')
                  ->select('Enrollment.*')
                  ->orderBy('CourseSession.session_start_datetime', $this->sortDirection);
        } elseif ($this->sortColumn === 'session_end_datetime') {
            $query->leftJoin('CourseSession', 'Enrollment.course_session_id', '=', 'CourseSession.course_session_id')
                  ->select('Enrollment.*')
                  ->orderBy('CourseSession.session_end_datetime', $this->sortDirection);
        } else {
            $query->orderBy('Enrollment.' . $this->sortColumn, $this->sortDirection);
        }

        $enrollments = $query->paginate(10);

        return view('livewire.history-enrollment-table', [
            'enrollments' => $enrollments,
        ]);
    }
}
