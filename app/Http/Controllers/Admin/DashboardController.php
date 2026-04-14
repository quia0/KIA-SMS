<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Scholarship;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_students'     => User::where('role', 'student')->count(),
            'total_scholarships' => Scholarship::count(),
            'open_scholarships'  => Scholarship::where('status', 'open')->count(),
            'total_applications' => Application::count(),
            'pending'            => Application::where('status', 'pending')->count(),
            'approved'           => Application::where('status', 'approved')->count(),
            'rejected'           => Application::where('status', 'rejected')->count(),
        ];

        $recent = Application::with(['user', 'scholarship'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
