<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    public function index(Request $request)
    {
        $recommendations = $request->user()->student->recommendations()
            ->with(['results.school.level', 'results.school.location'])
            ->latest()
            ->get();

        return response()->json($recommendations);
    }

    public function show(Request $request, $id)
    {
        $recommendation = $request->user()->student->recommendations()
            ->with(['results.school'])
            ->findOrFail($id);

        return response()->json($recommendation);
    }

    public function store(Request $request)
    {
        $student = $request->user()->student;
        if (!$student) {
            return response()->json(['message' => 'Please create a student profile first'], 400);
        }

        $validated = $request->validate([
            'preferred_level' => 'required|string|exists:school_levels,name',
            'preferred_location_id' => 'nullable|exists:locations,id',
            'min_budget' => 'nullable|numeric',
            'max_budget' => 'nullable|numeric',
            'interest' => 'nullable|string',
        ]);

        $recommendation = $student->recommendations()->create($validated);

        // Logic
        $level = \App\Models\SchoolLevel::where('name', $validated['preferred_level'])->first();

        $query = \App\Models\School::query()
            ->where('is_active', true)
            ->where('level_id', $level->id);

        if (!empty($validated['preferred_location_id'])) {
            // We don't filter strictly by location, but we score it. 
            // Or maybe strict filter? "Rekomendasi" usually implies strict filters on hard constraints.
            // Let's filter if provided, or maybe just boost score.
            // For now, let's keep it broad and score higher.
            $query->where('location_id', $validated['preferred_location_id']);
        }

        if (!empty($validated['max_budget'])) {
            $query->where('tuition_fee_min', '<=', $validated['max_budget']);
        }

        $schools = $query->with(['accreditation', 'location'])->get();
        $results = [];

        foreach ($schools as $school) {
            $score = 0;

            // Location Score (already filtered, but if we removed filter, we'd score here)
            // if ($school->location_id == $validated['preferred_location_id']) $score += 30;

            // Budget Score
            if (!empty($validated['min_budget']) && !empty($validated['max_budget'])) {
                if ($school->tuition_fee_min >= $validated['min_budget'] && $school->tuition_fee_max <= $validated['max_budget']) {
                    $score += 30;
                }
                elseif ($school->tuition_fee_min <= $validated['max_budget']) {
                    $score += 20;
                }
            }
            else {
                $score += 20; // Default score if no budget constraint to avoid 0
            }

            // Accreditation Score
            if ($school->accreditation) {
                if ($school->accreditation->grade == 'A' || $school->accreditation->grade == 'Unggul')
                    $score += 20;
                elseif ($school->accreditation->grade == 'B')
                    $score += 10;
            }

            // Rating Score
            $score += ($school->rating ?? 0) * 4; // Max 20

            $results[] = [
                'recommendation_id' => $recommendation->id,
                'school_id' => $school->id,
                'score' => $score,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Sort by score desc
        usort($results, fn($a, $b) => $b['score'] <=> $a['score']);

        // Add Rank order and save
        foreach ($results as $index => $result) {
            $result['rank_order'] = $index + 1;
            \App\Models\RecommendationResult::create($result);
        }

        return response()->json($recommendation->load('results.school'));
    }
}