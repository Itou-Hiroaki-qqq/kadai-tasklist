@extends('layouts.app')

@section('title', 'タスク編集')

@section('content')
<div class="max-w-2xl mx-auto bg-base-100 shadow-xl rounded-box p-6">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">タスク編集</h1>

    {{-- エラー表示 --}}
    @if ($errors->any())
    <div class="alert alert-error mb-6">
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- 編集フォーム --}}
    <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- 内容 --}}
        <div>
            <label for="content" class="label">
                <span class="label-text">内容:</span>
            </label>
            <input type="text" id="content" name="content"
                class="input input-bordered w-full"
                value="{{ old('content', $task->content) }}"
                placeholder="タスク内容を入力してください">
        </div>

        {{-- ステータス --}}
        <div>
            <label for="status" class="label">
                <span class="label-text">ステータス:</span>
            </label>
            <input type="text" id="status" name="status"
                class="input input-bordered w-full"
                value="{{ old('status', $task->status) }}"
                placeholder="ステータスを入力してください（例：未着手、進行中、完了など）"
                maxlength="10">
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('tasks.show', $task) }}" class="btn">キャンセル</a>
            <button type="submit" class="btn btn-primary">更新</button>
        </div>
    </form>
</div>
@endsection