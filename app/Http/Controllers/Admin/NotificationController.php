<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ScholarNotification;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = ScholarNotification::with("user")->latest()->paginate(20);
        return view("admin.notifications.index", compact("notifications"));
    }

    public function create()
    {
        $students = User::where("role", "student")->orderBy("name")->get();
        return view("admin.notifications.create", compact("students"));
    }

    public function store(Request $request)
    {
        $request->validate([
            "title"   => "required|string|max:255",
            "message" => "required|string",
        ]);

        if ($request->boolean("is_broadcast")) {
            ScholarNotification::create([
                "user_id"      => null,
                "title"        => $request->title,
                "message"      => $request->message,
                "is_broadcast" => true,
            ]);
        } else {
            foreach ($request->user_ids ?? [] as $userId) {
                ScholarNotification::create([
                    "user_id"      => $userId,
                    "title"        => $request->title,
                    "message"      => $request->message,
                    "is_broadcast" => false,
                ]);
            }
        }

        return redirect()->route("admin.notifications.index")->with("success", "Notification sent!");
    }
}
