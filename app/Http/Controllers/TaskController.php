<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    
    public function viewTasks()
    {
        $task = Task::all();
        return view('pages.view', compact('task'));
    }

    public function showCreateTask()
    {
        return view('pages.create');
    }

  
    public function store(Request $request)
    {
        // validating
    $request->validate([
       'title' => 'required|string|max:255|unique:tasks,title',
       'description' => 'required|string|max:5000',
        
    ]);
    // storing data
    $task = new Task();
    $task->title = $request->title;
    $task->description = $request->description;
    $task->priority = $request->priority;
    $task->save();

    return redirect()->route('view-tasks')->with('success', 'Task created successfully');

    }

    public function update($id){ 
         $task = Task::findOrFail($id);
        return view('pages.update', compact('task'));
    }
    
    public function storeUpdate(Request $request, $id)
    {
         $request->validate([
        'title' => 'required',
        'description' => 'required',  
        ]);
        
        $task = Task::findOrFail($id);
        $task->title = $request->title;
        $task->description = $request->description;
        $task->priority = $request->priority;
        $task->save();

        return redirect()->route('view-tasks')->with('success', 'Task updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function trashDestroy($id)
{
    
    $Task = Task::withTrashed()->findOrFail($id);
    $Task->forceDelete();
    return redirect()->route('trash-task')->with('success', 'TAsk permanently deleted.');
}

 public function viewTrash()
    {
       $task = Task::onlyTrashed()->orderBy('created_at','desc')->paginate(30);
    return view('pages.trash', compact('task'));
    }

    public function restore($id)
{
   
    $task = Task::onlyTrashed()->findOrFail($id);

    $task->restore();

    return redirect()->route('trash-task')->with('success', 'Task restored successfully.');
}


    //search
    public function search(Request $request)
    {
        $query = Task::query();

    if ($request->filled('search')) { // checks if search exists and is not empty
        $search = $request->search;

        $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }
    $task = $query->orderBy('created_at', 'desc')->paginate(30)->withQueryString();
    return view('pages.view', compact('task'));

    }


    // temporary delete
    public function delete($id)
    {
        $task = Task::findOrFail($id);
        if ($task->delete()) {
            return redirect()->route('view-tasks')->with('success', 'Task deleted successfully');
        } else {
            return redirect()->route('view-tasks')->with('error', 'Task not deleted successfully');
        }
    }

    
}
