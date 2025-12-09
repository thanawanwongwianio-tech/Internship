<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
//    public function Index()
//     {
//         // ดึงข้อมูลสถานที่ทั้งหมด (เปลี่ยนเป็น paginate() ถ้าต้องการ)
//         $locations = Location::orderBy('location_id')->get();

//         return view('pages.Location.location', compact('locations'));
//     }

    public function index(Request $request)
    {
        $sortColumn = $request->get('sort', 'location_id');
        $sortDirection = $request->get('direction', 'asc');

        $allowedColumns = ['location_id', 'location_type', 'room_name', 'floor', 'is_active'];
        if (!in_array($sortColumn, $allowedColumns)) {
            $sortColumn = 'location_id';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        $locations = Location::where('deleted_at', null)->orderBy($sortColumn, $sortDirection)->paginate(10);

        return view('pages.Location.location', compact('locations', 'sortColumn', 'sortDirection'));
    }
}
