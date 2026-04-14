<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ScholarNotification;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with(["user", "scholarship"])->latest();
        if ($request->status) {
            $query->where("status", $request->status);
        }
        if ($request->search) {
            $query->whereHas("user", function ($q) use ($request) {
                $q->where("name", "like", "%{$request->search}%")
                  ->orWhere("email", "like", "%{$request->search}%");
            });
        }
        $applications = $query->paginate(20);
        return view("admin.applications.index", compact("applications"));
    }

    public function show(Application $application)
    {
        $application->load("user", "scholarship", "scholarship");
        return view("admin.applications.show", compact("application"));
    }

    public function approve(Request $request, Application $application)
    {
        $application->update(["status" => "approved", "remarks" => $request->remarks]);
        ScholarNotification::create([
            "user_id" => $application->user_id,
            "title"   => "Application Approved!",
            "message" => "Your application for " . $application->scholarship->name . " has been APPROVED!",
        ]);
        return back()->with("success", "Application approved!");
    }

    public function reject(Request $request, Application $application)
    {
        $application->update(["status" => "rejected", "remarks" => $request->remarks]);
        ScholarNotification::create([
            "user_id" => $application->user_id,
            "title"   => "Application Update",
            "message" => "Your application for " . $application->scholarship->name . " was not approved.",
        ]);
        return back()->with("success", "Application rejected!");
    }
}
