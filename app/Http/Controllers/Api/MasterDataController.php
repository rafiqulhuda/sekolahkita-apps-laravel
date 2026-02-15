<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function levels()
    {
        return response()->json(\App\Models\SchoolLevel::all());
    }

    public function locations()
    {
        return response()->json(\App\Models\Location::all());
    }

    public function majors()
    {
        return response()->json(\App\Models\Major::all());
    }

    public function facilities()
    {
        return response()->json(\App\Models\Facility::all());
    }

    public function accreditations()
    {
        return response()->json(\App\Models\Accreditation::all());
    }
}