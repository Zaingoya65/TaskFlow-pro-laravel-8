@extends('layouts.dashboard.main')
@section('dashboard-content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <form action="{{ route('update-task', $task->tasks_id) }}" method="POST" class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md">
                @csrf
                @method('PUT') 
                
                <h2 class="text-2xl font-semibold text-gray-900 mb-6">Edit Task</h2>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 mb-4 rounded" role="alert">
                        <strong class="font-bold">Success!</strong>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Task Name -->
                <div class="mb-4">
                    <label for="title" class="block mb-2 text-sm font-medium text-gray-700">Task Name</label>
                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', $task->title) }}"
                        placeholder="Enter task title"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 shadow-sm"
                        required>
                    @error('title')
                        <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Task Description -->
                <div class="mb-4">
                    <label for="description" class="block mb-2 text-sm font-medium text-gray-700">Task Description</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        rows="4" 
                        placeholder="Write task details..."
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 shadow-sm placeholder-gray-400"
                        required>{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Task Priority -->
                <div class="mb-4">
                    <label for="priority" class="block mb-2 text-sm font-medium text-gray-700">Priority</label>
                    <select id="priority" name="priority"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 shadow-sm">
                      <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>Low</option>
                      <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                      <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>

                <!-- Update Task Button -->
                <button type="submit"
                    class="w-full py-3 px-4 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 transition">
                    Update Task
                </button>
            </form>
        </div>
@endsection
