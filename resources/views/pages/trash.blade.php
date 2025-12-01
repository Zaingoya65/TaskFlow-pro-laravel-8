@extends('layouts.dashboard.main')
@section('dashboard-content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    
        <form action="#" method="GET" class="py-4 items-center space-x-4">
            <input 
                type="text" 
                name="search" 
                placeholder="Search..." 
                value=""
                class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
            >
            
            <button 
                type="submit" 
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600" >
                Search
            </button>
            <a href="#" 
                class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Reset
            </a>
        </form>

        <div class="bg-white shadow-md py-12 rounded-lg overflow-x-auto ">
            <table class="min-w-full divide-y divide-gray-200 ">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Task Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Priority</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <!-- Example static row -->
                    @foreach ($task as $t)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $t->tasks_id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $t->title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $t->description }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 text-sm font-medium rounded-full bg-yellow-100 text-yellow-800">
                                    {{ $t->priority }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap flex gap-2">
                               <form action="{{ route('taskRestore', $t->tasks_id) }}" method="post" class="inline">
    @csrf
    <button type="submit" class="py-1 px-3 bg-green-600 text-white text-sm rounded hover:bg-green-700 transition">
        Restore
    </button>
</form>

                                <form action="{{ route('trashDestroy', $t->tasks_id) }}" method="post">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="py-1 px-3 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                  
                </tbody>
            </table>
        </div>
        <br>
      
    </div>
</div>
@endsection
