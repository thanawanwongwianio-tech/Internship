<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
   public function Index()
    {
        // ดึงข้อมูลสถานที่ทั้งหมด (เปลี่ยนเป็น paginate() ถ้าต้องการ)
        $locations = Location::orderBy('location_id')->get();

        return view('pages.Location.location', compact('locations'));
    }
}
