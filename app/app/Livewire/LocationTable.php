<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Location;

class LocationTable extends Component
{
    use WithPagination;

    // ตัวแปรเหล่านี้จะผูกกับ Input ในหน้าจอ (Two-way binding)
    public $search = '';
    public $filter = 'all';
    public $sortColumn = 'location_id';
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

    public function render()
    {
        // 2. เริ่มต้น Query Builder
        $query = Location::where('deleted_at', null);

        // 3. เงื่อนไข Search (ถ้ามีคำค้นหา)
        if ($this->search) {
            $searchTerm = '%' . $this->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('location_type', 'LIKE', $searchTerm)
                ->orWhere('room_name', 'LIKE', $searchTerm);
            });
        }

        // *** 4. เงื่อนไข Filter สถานะ ***
        if ($this->filter === 'open') {
            $query->where('is_active', 1);
        } elseif ($this->filter === 'close') {
            $query->where('is_active', 0);
        }

        $locations = $query->orderBy($this->sortColumn, $this->sortDirection)->paginate(10);

        return view('livewire.Location.location-table', [
            'locations' => $locations
        ]);
    }
}
