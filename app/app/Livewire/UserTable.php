<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;

class UserTable extends Component
{
    use WithPagination;

    public $search = '';
    public $sortColumn = 'created_at';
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
    }

    public function render()
    {
        $query = User::with('information.title');

        if ($this->search) {
            $searchTerm = $this->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('User.username', 'like', "%{$searchTerm}%")
                  ->orWhere('User.email', 'like', "%{$searchTerm}%")
                  ->orWhereHas('information', function($subQ) use ($searchTerm) {
                      $subQ->where('firstname', 'like', "%{$searchTerm}%")
                           ->orWhere('lastname', 'like', "%{$searchTerm}%");
                  });
            });
        }

        if ($this->sortColumn === 'name') {
            $query->leftJoin('UserInformation', 'User.username', '=', 'UserInformation.username')
                  ->orderBy('UserInformation.firstname', $this->sortDirection)
                  ->select('User.*'); 
        } elseif ($this->sortColumn === 'faculty') {
            $query->leftJoin('UserInformation', 'User.username', '=', 'UserInformation.username')
                  ->orderBy('UserInformation.faculty_id', $this->sortDirection)
                  ->select('User.*');
        } else {
            $validColumns = ['username', 'email', 'status', 'role_id', 'created_at'];
            
            if (in_array($this->sortColumn, $validColumns)) {
                $query->orderBy('User.' . $this->sortColumn, $this->sortDirection);
            } else {
                $query->orderBy('User.created_at', 'desc');
            }
        }

        $users = $query->paginate(10);
        
        return view('livewire.User.user-table', [
            'users' => $users,
        ]);
    }
}
