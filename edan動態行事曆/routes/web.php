<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudyLogController;
use App\Http\Controllers\AIController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Landing Page
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

Route::get('/home', function () {
    return redirect()->route('dashboard');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    // Page Routes (Rooms)
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/students', [PageController::class, 'studentIndex'])->name('students.index');
    Route::get('/students/{slug}', [PageController::class, 'studentShow'])->name('students.show');
    Route::get('/study-vision', [PageController::class, 'studyVision'])->name('study.vision');

    // Data Routes (Ajax/Axios)
    Route::prefix('data')->group(function () {
        Route::get('/todoist-tasks', [PageController::class, 'getTodoistTasks']);
        Route::post('/todoist-tasks', [PageController::class, 'storeTodoistTask']);
        Route::patch('/todoist-tasks/{id}', [PageController::class, 'updateTodoistTask']);
        Route::delete('/todoist-tasks/{id}', [PageController::class, 'deleteTodoistTask']);
        Route::get('/tasks', [TaskController::class, 'index']);
        Route::get('/students', [StudentController::class, 'ajaxIndex']);
        Route::post('/study-logs', [StudyLogController::class, 'store'])->name('study-logs.store');
        Route::post('/ai/chat', [AIController::class, 'chat'])->name('ai.chat');
    });
});

// Voyager Admin Routes
Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
