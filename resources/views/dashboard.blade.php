@extends('layouts.dashboard.main')
 @section('dashboard-content')  
{{-- {{
  dd(App::getLocale())
}} --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    
                   
                   

<main class="bg-gray-50">
  <!-- Hero Section -->
  <section class="relative bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20 text-center">

    <!-- Headline -->
      <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-gray-900">
       {{ __('messages.welcome') }} to <span class="text-blue-600">TaskFlow Pro</span>
      </h1>


      <!-- Subheadline -->
      <p class="mt-6 text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto">
        Your ultimate task management solution to stay organized, productive, and in control.
      </p>

      <!-- Call to Action Buttons -->
      <div class="mt-10 flex justify-center gap-4 flex-wrap">
        <a href="/create-tasks" class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg shadow hover:bg-blue-700 transition">
          Create Task
        </a>
        <a href="/view-tasks" class="px-6 py-3 bg-gray-100 text-gray-800 font-medium rounded-lg shadow hover:bg-gray-200 transition">
          View Tasks
        </a>
      </div>

      <!-- Icons Section instead of Image -->
      <div class="mt-12 flex justify-center gap-10 flex-wrap">

        <!-- Icon 1: Task -->
        <div class="flex flex-col items-center text-blue-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <p class="mt-2 text-gray-700 font-medium">Organize Tasks</p>
        </div>

        <!-- Icon 2: Clock -->
        <div class="flex flex-col items-center text-blue-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <p class="mt-2 text-gray-700 font-medium">Track Deadlines</p>
        </div>

        <!-- Icon 3: Users -->
        <div class="flex flex-col items-center text-blue-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20h6v-2a4 4 0 00-3-3.87M12 12a4 4 0 100-8 4 4 0 000 8z" />
          </svg>
          <p class="mt-2 text-gray-700 font-medium">Collaborate Seamlessly</p>
        </div>

      </div>

      <!-- Optional Statistics -->
      <div class="mt-16 flex justify-center gap-10 flex-wrap text-center">
        <div>
          <p class="text-3xl font-bold text-gray-900">500+</p>
          <p class="text-gray-600 text-sm mt-1">Teams Using TaskFlow</p>
        </div>
        <div>
          <p class="text-3xl font-bold text-gray-900">10k+</p>
          <p class="text-gray-600 text-sm mt-1">Tasks Completed Daily</p>
        </div>
        <div>
          <p class="text-3xl font-bold text-gray-900">99.9%</p>
          <p class="text-gray-600 text-sm mt-1">Uptime Guarantee</p>
        </div>
      </div>

    </div>
  </section>
</main>               
       </div>
    </div>

@endsection