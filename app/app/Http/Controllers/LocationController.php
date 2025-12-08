<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
   public function Index()
    {
        $Data['Table'] = Users::all();
        $Data['Roles'] = Role::all();
        return view('Members.Index',compact('Data'));
    }
}
