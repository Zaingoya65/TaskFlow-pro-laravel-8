<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Resources\TaskResource;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        if (!$tasks) {
            return response()->json([
                'status' => false,
                'message' => 'No tasks found!',
            ], 404);
        }
        else {
            return response()->json([
                'status' => true,
                'message' => 'Tasks fetched successfully!',
                'data' => TaskResource::collection($tasks),
            ], 200);
        }
        
    }

    public function store(Request $request)
    {
        // validate the request
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        // storing the data
        $task = new Task;
        $task->title = $request->title;
        $task->description = $request->description;
        $task->priority = $request->priority;
        $task->save();

        return response()->json([
            'status' => true,
            'message' => 'Task created successfully!',
            'data' => new TaskResource($task),
        ], 200);
    }

    // dsiplay/show the data
    public function show($id){
        $task = Task::find($id);
        if(!$task){
            return response()->json([
                'status' => false,
                'message' => 'Task not found!',
            ],404);
        }
      
            return response()->json([
                'status' => true,
                'message' => 'Task fetched successfully!',
                'data' => new TaskResource($task),
            ],200);
    }

    // update the existing data
    public function update(Request $request, $id){
         $task = Task::find($id);
        if(!$task){
            return response()->json([
                'status' => false,
                'message' => 'Task not found!',
            ], 404);
        }
        $task->update($request->only(['title', 'description', 'priority', 'updated_at']));
        return response()->json([
            'status' => true,
            'message' => 'Task updated successfully!',
            'data' => new TaskResource($task),
        ], 200);
    }

    // delete
    public function destroy($id){
        $task = Task::find($id);
        if ( !$task ) {
            return response()->json([
                'status' => false,
                'message' => 'Task not found!',
            ], 404);
        }
        $task->delete();
        return response()->json([
            'status' => true,
            'message' => 'Task deleted successfully!',
        ], 200);
    }

}
