<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('Administrator'), 403);

        $activities = Activity::query()
            ->with('causer')
            ->when($request->filled('log_name'), fn ($query) => $query->where('log_name', $request->string('log_name')))
            ->when($request->filled('causer_id'), fn ($query) => $query->where('causer_id', $request->integer('causer_id')))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $logNames = Activity::query()->distinct()->pluck('log_name');
        $users = User::orderBy('name')->get();

        return view('activity-log.index', compact('activities', 'logNames', 'users'));
    }
}
