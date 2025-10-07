@extends('layouts.app')

@section('title', 'タスク詳細')

@section('content')

<div class="prose mb-6">
    <h1 class="text-2xl font-bold text-blue-600">タスク詳細ページ</h1>
</div>

<table class="table w-full bg-base-100 shadow rounded-box mb-6">
    <tr>
        <th class="w-32">ID</th>
        <td>{{ $task->id }}</td>
    </tr>
    <tr>
        <th>ステータス</th>
        <td>{{ $task->status }}</td>
    </tr>
    <tr>
        <th>内容</th>
        <td>{{ $task->content }}</td>
    </tr>
</table>

<div class="flex justify-end gap-2">
    <a href="{{ route('tasks.index') }}" class="btn">一覧に戻る</a>
    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">編集</a>
    <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('削除してもよろしいですか？');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-error">削除</button>
    </form>
</div>

@endsection
