<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TasksController extends Controller
{
    // 一覧表示
    public function index()
    {
        $tasks = Task::orderBy('id', 'desc')->paginate(10);
        return view('tasks.index', ['tasks' => $tasks]);
    }

    // 新規作成フォーム
    public function create()
    {
        return view('tasks.create');
    }

    // 登録処理
    public function store(Request $request)
    {
        // バリデーション
        $request->validate([
            'content' => 'required|string|max:255',
            'status'  => 'required|string|max:10',
        ], [
            'content.required' => 'タスク内容は必須です',
            'content.string'   => 'タスク内容は文字列で入力してください',
            'content.max'      => 'タスク内容は255文字以内で入力してください',

            'status.required'  => 'ステータスは必須です',
            'status.string'    => 'ステータスは文字列で入力してください',
            'status.max'       => 'ステータスは10文字以内で入力してください',
        ]);

        // モデルに値を代入して保存
        $task = new Task;
        $task->content = $request->content;
        $task->status  = $request->status;
        $task->save();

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
        // バリデーション
        $request->validate([
            'content' => 'required|string|max:255',
            'status'  => 'required|string|max:10',
        ], [
            'content.required' => 'タスク内容は必須です',
            'content.string'   => 'タスク内容は文字列で入力してください',
            'content.max'      => 'タスク内容は255文字以内で入力してください',

            'status.required'  => 'ステータスは必須です',
            'status.string'    => 'ステータスは文字列で入力してください',
            'status.max'       => 'ステータスは10文字以内で入力してください',
        ]);

        // モデルに値を上書きして保存
        $task->content = $request->content;
        $task->status  = $request->status;
        $task->save();

        return redirect()->route('tasks.show', $task)->with('success', 'タスクを更新しました！');
    }

    // 削除処理
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'タスクを削除しました！');
    }
}
