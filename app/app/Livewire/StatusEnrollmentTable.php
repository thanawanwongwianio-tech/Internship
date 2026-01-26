<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class StatusEnrollmentTable extends Component
{
    use WithPagination;

    public $search = '';
    public $filter = 'all';
    public $sortColumn = 'registration_date';
    public $sortDirection = 'desc';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function sortBy($column)
    {
        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function render()
    {
        $user = Auth::user();

        // 1. เริ่ม Query
        $query = Enrollment::with(['courseSession.course', 'courseSession.locations']);

        // 2. จำกัดการเห็นข้อมูลตาม role
        if (in_array($user->role_id, [3, 2, 1])) {
            $query->where('username', $user->username);
        }

        // 3. Search
        if ($this->search) {
            $query->where(function ($q) {
                $searchTerm = '%' . $this->search . '%';
                $q->where('registration_status', 'LIKE', $searchTerm)
                  ->orWhereHas('courseSession.course', function ($q2) use ($searchTerm) {
                      $q2->where('course_name_th', 'LIKE', $searchTerm)
                         ->orWhere('course_name_en', 'LIKE', $searchTerm);
                  });
            });
        }

        // 4. Filter
        if ($this->filter === 'completed') {
            $query->where('completion_status', 1);
        } elseif ($this->filter === 'incomplete') {
            $query->where('completion_status', 0);
        } elseif ($this->filter === 'success') {
            $query->where('registration_status', 1);
        } elseif ($this->filter === 'pending') {
            $query->where('registration_status', 2);
        } elseif ($this->filter === 'cancelled') {
            $query->where('registration_status', 3);
        }

        // 5. Sorting with joins for complex columns
        if ($this->sortColumn === 'seats_total') {
            $query->leftJoin('CourseSession', 'Enrollment.course_session_id', '=', 'CourseSession.course_session_id')
                  ->select('Enrollment.*')
                  ->orderBy('CourseSession.seats_total', $this->sortDirection);
        } else {
            $query->orderBy('Enrollment.' . $this->sortColumn, $this->sortDirection);
        }

        // 6. Pagination
        $enrollments = $query->paginate(10);

        return view('livewire.status-enrollment-table', [
            'enrollments' => $enrollments,
            'sortColumn' => $this->sortColumn,
            'sortDirection' => $this->sortDirection,
        ]);
    }
}
