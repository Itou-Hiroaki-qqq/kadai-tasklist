<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TasksController extends Controller
{
    // 一覧表示
    public function index()
    {
        // 現在ログインしているユーザーを取得
        $user = Auth::user();

        // 自分のタスクだけを取得
        $tasks = $user->tasks()
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('tasks.index', compact('tasks'));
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

        // 認証ユーザーと紐付けてタスクを作成
        $request->user()->tasks()->create([
            'content' => $request->content,
            'status'  => $request->status,
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'タスクを追加しました！');
    }

    // 詳細表示
    public function show(Task $task)
    {
        // 他人のタスクならアクセス禁止
        if ($task->user_id !== Auth::id()) {
            return redirect()->route('tasks.index')->with('error', '他人のタスクにはアクセスできません');
        }

        return view('tasks.show', compact('task'));
    }

    // 編集フォーム
    public function edit(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            return redirect()->route('tasks.index')->with('error', '他人のタスクは編集できません');
        }

        return view('tasks.edit', compact('task'));
    }

    // 更新処理
    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            return redirect()->route('tasks.index')->with('error', '他人のタスクは更新できません');
        }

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

        // 更新
        $task->update([
            'content' => $request->content,
            'status'  => $request->status,
        ]);

        return redirect()->route('tasks.show', $task)->with('success', 'タスクを更新しました！');
    }

    // 削除処理
    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            return redirect()->route('tasks.index')->with('error', '他人のタスクは削除できません');
        }

        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'タスクを削除しました！');
    }
}
