<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function show(Request $request)
    {
        $student = $request->user()->student;
        if (!$student) {
            return response()->json(['message' => 'Student profile not found'], 404);
        }
        return response()->json($student->load('preferredLocation'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'full_name' => 'required|string',
            'gender' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'current_level' => 'nullable|string',
            'average_score' => 'nullable|numeric',
            'interest' => 'nullable|string',
            'preferred_level' => 'nullable|string',
            'preferred_location_id' => 'nullable|exists:locations,id',
            'budget_min' => 'nullable|numeric',
            'budget_max' => 'nullable|numeric',
        ]);

        $student = $user->student()->updateOrCreate(
        ['user_id' => $user->id],
            $validated
        );

        return response()->json($student);
    }

    public function addFavorite(Request $request)
    {
        $validated = $request->validate(['school_id' => 'required|exists:schools,id']);

        $favorite = $request->user()->favorites()->firstOrCreate([
            'school_id' => $validated['school_id']
        ]);

        return response()->json(['message' => 'Added to favorites', 'data' => $favorite]);
    }

    public function removeFavorite(Request $request, $school_id)
    {
        $request->user()->favorites()->where('school_id', $school_id)->delete();
        return response()->json(['message' => 'Removed from favorites']);
    }

    public function listFavorites(Request $request)
    {
        return response()->json($request->user()->favorites()->with('school')->get());
    }
}