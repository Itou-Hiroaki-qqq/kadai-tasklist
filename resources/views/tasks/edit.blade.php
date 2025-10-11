@extends('layouts.app')

@section('title', 'タスク編集')

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">✏️ タスク編集</h1>

    {{-- バリデーションエラー表示 --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 text-red-800 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 編集フォーム --}}
    <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-6 bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        {{-- 内容 --}}
        <div>
            <label for="content" class="block font-semibold text-gray-700 mb-2">タスク内容</label>
            <input type="text" id="content" name="content"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                value="{{ old('content', $task->content) }}"
                placeholder="タスク内容を入力してください" required>
        </div>

        {{-- ステータス --}}
        <div>
            <label for="status" class="block font-semibold text-gray-700 mb-2">ステータス</label>
            <input type="text" id="status" name="status"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                value="{{ old('status', $task->status) }}"
                placeholder="ステータスを入力してください（例：未着手、進行中、完了など）"
                maxlength="10" required>
        </div>

        {{-- ボタン --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('tasks.show', $task) }}" class="text-gray-600 hover:underline">← 戻る</a>

            <button type="submit"
                class="px-5 py-2 bg-yellow-500 text-white font-semibold rounded hover:bg-yellow-600 transition">
                更新する
            </button>
        </div>
    </form>
</div>
@endsection
