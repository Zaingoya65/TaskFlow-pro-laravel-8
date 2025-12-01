<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;


Route::get('/', function () {
    return view('welcome');
});



Route::middleware(['auth','verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

Route::get('/view-tasks', [TaskController::class, 'viewTasks'])->name('view-tasks');
Route::get('/search-tasks', [TaskController::class, 'search'])->name('search-tasks');
Route::get('/create-tasks', [TaskController::class, 'showCreateTask'])->name('create-task'); //show the data
Route::post('/create-tasks', [TaskController::class, 'store'])->name('store-task'); //form submit

Route::get('/update-task/{id}', [TaskController::class, 'update'])->name('update-task');
Route::put('/update-task/{id}', [TaskController::class, 'storeUpdate'])->name('store-update');


Route::delete('/task/delete/{id}', [TaskController::class, 'delete'])->name('taskDelete');
Route::get('/trash-tasks',  [TaskController::class, 'viewTrash'])->name('trash-task');
Route::delete('/task/permanent-delete/{id}', [TaskController::class,'trashDestroy'])->name('trashDestroy');
Route::post('/task/restore/{id}', [TaskController::class, 'restore'])->name('taskRestore');

});



// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// routes/web.php
Route::get('/lang/{locale}', function ($locale) {
    $available = ['en', 'ar', 'ur']; // allowed locales
    if (in_array($locale, $available)) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');




require __DIR__.'/auth.php';
