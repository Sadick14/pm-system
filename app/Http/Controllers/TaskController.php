<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;

class TaskController extends Controller
{
    public function index()
    {
        return inertia('Tasks/Index', [
            'tasks' => Task::with('project')->get(),
        ]);

    }

    public function move(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:todo,in_progress,done',
        ]);

        $task->update([
            'status' => $request->status,
        ]);

        return back();
    }

    public function store(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string|in:todo,in_progress,done',
        ]);

        $project->tasks()->create(array_merge($request->only('title', 'description'), [
            'status' => $request->input('status', \App\Models\Task::STATUS_TODO),
            'project_id' => $project->id,
        ]));

        return redirect()->route('projects.show', $project->id);
    }
    
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|in:todo,in_progress,done',
        ]);

        $task->update($request->only('title', 'description', 'status'));

        return redirect()->route('projects.show', $task->project_id);
    }

    public function show(Task $task)
    {
        $task->load('project');
        return inertia('Projects/Show', [
            'task' => $task,
        ]);
    }

    public function destroy(Task $task)
    {
        $projectId = $task->project_id;
        $task->delete();

        return redirect()->route('projects.show', $projectId);
    }
}
