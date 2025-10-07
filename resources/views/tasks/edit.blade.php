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

        <div>
            <label for="content" class="block text-sm font-medium mb-2">内容</label>
            <textarea id="content" name="content" rows="4"
                class="textarea textarea-bordered w-full"
                placeholder="タスク内容を入力してください">{{ old('content', $task->content) }}</textarea>
        </div>

        {{-- ステータス入力 --}}
        <div>
            <label for="status" class="block text-sm font-medium mb-2">ステータス</label>
            <input id="status" name="status" type="text" maxlength="10"
                class="input input-bordered w-full"
                placeholder="ステータスを入力してください"
                value="{{ old('status', $task->status) }}">
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('tasks.show', $task) }}" class="btn">キャンセル</a>
            <button type="submit" class="btn btn-primary">更新</button>
        </div>
    </form>
</div>
@endsection
