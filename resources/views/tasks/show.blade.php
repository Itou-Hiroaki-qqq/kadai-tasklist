@extends('layouts.app')

@section('title', 'タスク詳細')

@section('content')
<div class="max-w-2xl mx-auto bg-base-100 shadow-xl rounded-box p-6">
    <h1 class="text-2xl font-bold text-blue-600 mb-4">タスク詳細</h1>

    <div class="mb-4">
        <p class="text-sm text-gray-500 mb-1">ID</p>
        <p class="font-semibold">{{ $task->id }}</p>
    </div>

    <div class="mb-4">
        <p class="text-sm text-gray-500 mb-1">ステータス</p>
        <p class="font-semibold">{{ $task->status }}</p>
    </div>

    <div class="mb-4">
        <p class="text-sm text-gray-500 mb-1">内容</p>
        <div class="p-3 bg-base-200 rounded-lg prose">
            {{ $task->content }}
        </div>
    </div>

    <div class="flex justify-end gap-2 mt-6">
        <a href="{{ route('tasks.index') }}" class="btn">一覧に戻る</a>
        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">編集</a>
        <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('削除してもよろしいですか？');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-error">削除</button>
        </form>
    </div>
</div>
@endsection
