<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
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
