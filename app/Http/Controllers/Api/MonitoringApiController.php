<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;

class MonitoringApiController extends Controller
{
    public function activeScholars()
    {
        $scholars = Application::with(['user', 'scholarship'])
            ->where('status', 'approved')
            ->get();

        return response()->json(['success' => true, 'data' => $scholars]);
    }

    public function performance()
    {
        $scholars = Application::with(['user', 'scholarship'])
            ->where('status', 'approved')
            ->get()
            ->map(function ($app) {
                return [
                    'name'       => $app->user->name,
                    'email'      => $app->user->email,
                    'gpa'        => $app->gpa_at_application,
                    'scholarship'=> $app->scholarship->name,
                    'status'     => $app->status,
                ];
            });

        return response()->json(['success' => true, 'data' => $scholars]);
    }
}