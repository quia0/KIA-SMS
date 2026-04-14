<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileApiController extends Controller
{
    public function show(Request $request)
    {
        return response()->json(['success' => true, 'data' => $request->user()]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'sometimes|string|max:255',
            'school'         => 'sometimes|string|max:255',
            'course'         => 'sometimes|string|max:255',
            'contact_number' => 'sometimes|string|max:20',
            'address'        => 'sometimes|string|max:255',
            'year_level'     => 'sometimes|string|max:50',
            'gpa'            => 'sometimes|numeric|min:1|max:4',
        ]);

        $request->user()->update($validated);

        return response()->json(['success' => true, 'message' => 'Profile updated!', 'data' => $request->user()]);
    }
}
