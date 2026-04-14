<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Scholarship::query();

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        if ($request->course) {
            $query->where('course_requirement', $request->course);
        }

        if ($request->min_gpa) {
            $query->where('min_gpa', '<=', $request->min_gpa);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $scholarships = $query->latest()->get();

        return response()->json(['success' => true, 'data' => $scholarships]);
    }

    public function show($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        return response()->json(['success' => true, 'data' => $scholarship]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'description'        => 'nullable|string',
            'provider'           => 'nullable|string|max:255',
            'amount'             => 'nullable|numeric',
            'min_gpa'            => 'nullable|numeric|min:1|max:4',
            'course_requirement' => 'nullable|string|max:255',
            'slots'              => 'nullable|integer',
            'deadline'           => 'nullable|date',
            'status'             => 'nullable|string|in:open,closed',
            'requirements_notes' => 'nullable|string',
        ]);

        $scholarship = Scholarship::create($validated);

        return response()->json(['success' => true, 'message' => 'Scholarship created!', 'data' => $scholarship], 201);
    }

    public function update(Request $request, $id)
    {
        $scholarship = Scholarship::findOrFail($id);

        $validated = $request->validate([
            'name'               => 'sometimes|string|max:255',
            'description'        => 'sometimes|string',
            'provider'           => 'sometimes|string|max:255',
            'amount'             => 'sometimes|numeric',
            'min_gpa'            => 'sometimes|numeric|min:1|max:4',
            'course_requirement' => 'sometimes|string|max:255',
            'slots'              => 'sometimes|integer',
            'deadline'           => 'sometimes|date',
            'status'             => 'sometimes|string|in:open,closed',
            'requirements_notes' => 'sometimes|string',
        ]);

        $scholarship->update($validated);

        return response()->json(['success' => true, 'message' => 'Scholarship updated!', 'data' => $scholarship]);
    }

    public function destroy($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->delete();

        return response()->json(['success' => true, 'message' => 'Scholarship deleted!']);
    }
}
