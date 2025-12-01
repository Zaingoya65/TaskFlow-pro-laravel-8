<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard - TaskFlow Pro</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    

 <!-- resources/views/components/header.blade.php -->
<header class="bg-white shadow-md">
    <div class="container mx-auto flex items-center justify-between h-16 px-4">

        <!-- LEFT SIDE: Logo -->
        <div class="flex items-center">
            <a href="{{ url('/dashboard') }}" style="text-decoration: none">
            <div class="logo">
                <h1>TaskFlow Pro</h1>
            </div>
        </a>
        </div>

        <!-- MIDDLE: Page Links with spacing -->
        <nav class="flex items-center space-x-8">
            <a href="{{ route('view-tasks') }}" class="text-gray-700 hover:text-blue-600 font-medium">View Tasks</a>
            <a href="{{ route('store-task') }}" class="text-gray-700 hover:text-blue-600 font-medium">Create Task</a>
            <a href="{{ route('trash-task') }}" class="text-gray-700 hover:text-blue-600 font-medium">Trash Task</a>
        </nav>

        <!-- RIGHT SIDE: Dropdowns -->
        <div class="flex items-center space-x-8">

            <!-- User Dropdown -->
            <div class="relative">
                <button id="userDropdownBtn" class="px-4 py-2  rounded-md flex items-center gap-2 hover:bg-gray-200">
                    👤 {{ Auth::user()->name }}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
               <div id="userDropdownMenu" class="absolute right-0 mt-2 w-40 bg-white border rounded-md shadow-lg hidden">
    <a href="{{ route('logout') }}" 
       class="block px-4 py-2 hover:bg-gray-100"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        Logout
    </a>

    <!-- Hidden form for logout -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>
</div>

            </div> 

            <!-- Language Dropdown -->
           @include('partials.lang-dropdown')

        </div>
    </div>

    <!-- JS for Dropdowns -->
    <script>
        const userBtn = document.getElementById('userDropdownBtn');
        const userMenu = document.getElementById('userDropdownMenu');
        const langBtn = document.getElementById('langDropdownBtn');
        const langMenu = document.getElementById('langDropdownMenu');

        userBtn.addEventListener('click', () => {
            userMenu.classList.toggle('hidden');
        });

        langBtn.addEventListener('click', () => {
            langMenu.classList.toggle('hidden');
        });

        window.addEventListener('click', (e) => {
            if (!userBtn.contains(e.target) && !userMenu.contains(e.target)) {
                userMenu.classList.add('hidden');
            }
            if (!langBtn.contains(e.target) && !langMenu.contains(e.target)) {
                langMenu.classList.add('hidden');
            }
        });
    </script>
</header>

