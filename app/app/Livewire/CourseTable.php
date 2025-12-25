<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Course;

class CourseTable extends Component
{
    use WithPagination;

    // ตัวแปรเหล่านี้จะผูกกับ Input ในหน้าจอ (Two-way binding)
    public $search = '';
    public $filter = 'all';
    public $sortColumn = 'course_id';
    public $sortDirection = 'desc';

    // เมื่อค่า search เปลี่ยน ให้รีเซ็ตหน้า Pagination กลับไปหน้า 1
    public function updatedSearch() { $this->resetPage(); }

    public function sortBy($column)
    {
        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = 'asc';
        }
    }

    // เพิ่มฟังก์ชันนี้เพื่อบังคับให้ Livewire ไปอ่านไฟล์ที่เราแก้ไว้
    public function paginationView()
    {
        return 'vendor.pagination.tailwind'; 
    }

    public function render()
    {
        $query = Course::whereNull('deleted_at');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('course_name_th', 'like', '%' . $this->search . '%')
                  ->orWhere('course_name_en', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filter === 'open') {
            $query->where('status', 1);
        } elseif ($this->filter === 'close') {
            $query->where('status', 0);
        }

        $courses = $query->orderBy($this->sortColumn, $this->sortDirection)->paginate(10);

        return view('livewire.Course.course-table', [
            'courses' => $courses
        ]);
    }
}
