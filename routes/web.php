<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TasksController;

// トップページを「タスク一覧」に設定
Route::get('/', [TasksController::class, 'index'])->name('tasks.index');

// Laravel のリソースルート（7つのCRUD操作をまとめて登録）
Route::resource('tasks', TasksController::class);
