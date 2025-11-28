<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'list_id' => 'required',
            'title' => 'required'
        ]);

        Task::create([
            'list_id' => $request->list_id,
            'title' => $request->title
        ]);

        return redirect()->back();
    }

    public function update(Request $request, Task $task)
{
    $request->validate([
        'title' => 'required'
    ]);

    $task->update([
        'title' => $request->title
    ]);

    return redirect()->back();
}

    public function toggle(Task $task)
    {
        $task->is_done = !$task->is_done;
        $task->save();

        return redirect()->back();
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back();
    }
}
