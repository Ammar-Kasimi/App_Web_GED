<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    // Protected by the 'admin' middleware on the route group in web.php.

    public function index()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(30);

        return view('activity-logs.index', compact('logs'));
    }
}
