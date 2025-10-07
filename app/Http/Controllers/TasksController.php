<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TasksController extends Controller
{
    // 一覧表示
    public function index()
    {
        // Task モデルから全件取得（新しい順）
        $tasks = Task::orderBy('id', 'desc')->paginate(10);

        // ビューにデータを渡して表示
        return view('tasks.index', [
            'tasks' => $tasks,
        ]);
    }

    // 新規作成フォーム
    public function create()
    {
        return view('tasks.create');
    }

    // 登録処理
    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:255',
            'status'  => 'required|string|max:10',
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'タスクを追加しました！');
    }

    // 詳細表示
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    // 編集フォーム
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    // 更新処理
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:255',
            'status'  => 'required|string|max:10',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.show', $task)->with('success', 'タスクを更新しました！');
    }

    // 削除処理
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'タスクを削除しました！');
    }
}
