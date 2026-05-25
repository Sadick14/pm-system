<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'projects' => Project::latest()->take(5)->get(),

            'projectCount' => Project::count(),

            'taskCount' => Task::count(),

            'completedTasks' => Task::where('status', 'done')->count(),
        ]);
    }
}
