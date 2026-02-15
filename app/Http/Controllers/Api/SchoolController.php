<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\School::query()->where('is_active', true);

        if ($request->has('level_id')) {
            $query->where('level_id', $request->level_id);
        }

        if ($request->has('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->has('major_id')) {
            $query->whereHas('majors', function ($q) use ($request) {
                $q->where('majors.id', $request->major_id);
            });
        }

        if ($request->has('price_min')) {
            $query->where('tuition_fee_min', '>=', $request->price_min);
        }

        if ($request->has('price_max')) {
            $query->where('tuition_fee_max', '<=', $request->price_max);
        }

        return response()->json($query->with(['level', 'location', 'accreditation'])->paginate(10));
    }

    public function show($id)
    {
        $school = \App\Models\School::with(['level', 'location', 'accreditation', 'majors', 'facilities'])
            ->findOrFail($id);

        return response()->json($school);
    }
}