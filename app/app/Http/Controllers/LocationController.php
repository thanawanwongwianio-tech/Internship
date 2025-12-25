<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $sortColumn = $request->get('sort', 'location_id');
        $sortDirection = $request->get('direction', 'desc');
        $search = $request->get('search');
        $filter = $request->get('filter', 'all');

        $allowedColumns = ['location_id', 'location_type', 'room_name', 'floor', 'is_active', 'created_at'];
        if (!in_array($sortColumn, $allowedColumns)) {
            $sortColumn = 'location_id';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        // 2. เริ่มต้น Query Builder
        $query = Location::where('deleted_at', null);

        // 3. เงื่อนไข Search (ถ้ามีคำค้นหา)
        if ($search) {
            // ใช้ where() และ orWhere() เพื่อค้นหาใน 2 คอลัมน์พร้อมกัน
            $query->where(function ($q) use ($search) {
                $searchTerm = '%' . $search . '%';
                $q->where('location_type', 'LIKE', $searchTerm)
                ->orWhere('room_name', 'LIKE', $searchTerm);
            });
        }

        // *** 4. เงื่อนไข Filter สถานะ ***
        if ($filter === 'open') {
            $query->where('is_active', 1);
        } elseif ($filter === 'close') {
            $query->where('is_active', 0);
        }


        $locations = $query->orderBy($sortColumn, $sortDirection)->paginate(10)->withQueryString();

        return view('pages.Location.location', compact('locations', 'sortColumn', 'sortDirection', 'filter', 'search'));
    }
        // ✅ Store
    public function store(Request $request)
    {
        $validated = $request->validate([
            'location_type' => 'required|string|max:50',
            'room_name'     => 'required|string|max:255',
            'floor'         => 'nullable|string|max:50',
            'is_active'     => 'nullable|boolean'
        ]);

        // Checkbox (ไม่มี = inactive)
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;
        $validated['created_at'] = now();

        Location::create($validated);

        return redirect()->back()->with('success', 'เพิ่มสถานที่เรียบร้อย');
    }

    // ✅ Update
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'location_type' => 'required|string|max:50',
            'room_name'     => 'required|string|max:255',
            'floor'         => 'nullable|string|max:50',
            'is_active'     => 'nullable|boolean'
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $loc = Location::findOrFail($id);
        $loc->update($validated);

        return redirect()->back()->with('success', 'อัปเดตข้อมูลเรียบร้อย');
    }
public function toggle(Request $request, $id)
{
    $loc = Location::findOrFail($id);

    // toggle active/inactive
    $loc->is_active = $loc->is_active ? 0 : 1;
    $loc->save();

    return response()->json([
        'success' => true,
        'status' => $loc->is_active
    ]);
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $location = Location::findOrFail((int)$id);
        $location->deleted_at = now();
        $location->save();
        return redirect()->route('location')->with('success', 'ลบสถานที่เรียบร้อย');
    }
}
