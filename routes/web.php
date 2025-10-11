<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TasksController;
use Illuminate\Support\Facades\Route;

// トップページ → タスク一覧へリダイレクト（ログイン必須にする）
Route::get('/', function () {
    return redirect()->route('tasks.index');
});

// ダッシュボード（不要なら削除してOK。残す場合はログイン必須のまま）
Route::get('/dashboard', function () {
    return redirect()->route('tasks.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// 認証が必要なルートグループ
Route::middleware('auth')->group(function () {
    // プロフィール関連
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // タスク関連（index, create, store, show, edit, update, destroy）
    Route::resource('tasks', TasksController::class);
});

// Breeze が生成した認証ルート
require __DIR__ . '/auth.php';
