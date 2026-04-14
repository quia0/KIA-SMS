<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class UploadApiController extends Controller
{
    public function upload(Request $request, $application_id)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $application = Application::where('id', $application_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $path = $request->file('file')->store('requirements/' . $application_id, 'public');

        $application->update(['requirements_file' => $path]);

        return response()->json([
            'success' => true,
            'message' => 'File uploaded successfully!',
            'path' => $path
        ]);
    }
}