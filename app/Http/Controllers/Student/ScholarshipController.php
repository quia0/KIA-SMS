<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\Application;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    public function index()
    {
        $scholarships = Scholarship::latest()->get();
        $appliedIds = Application::where('user_id', auth()->id())
            ->pluck('scholarship_id')
            ->toArray();

        return view('student.scholarships.index', compact('scholarships', 'appliedIds'));
    }

    public function show(Scholarship $scholarship)
    {
        return view('student.scholarships.show', compact('scholarship'));
    }
}