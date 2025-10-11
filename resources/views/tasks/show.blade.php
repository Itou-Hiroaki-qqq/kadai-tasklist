@extends('layouts.app')

@section('title', 'タスク詳細')

@section('content')
<div class="max-w-3xl mx-auto px-4">
    {{-- 見出し --}}
    <h1 class="text-2xl font-bold text-blue-600 mb-6">📌 タスク詳細</h1>

    {{-- タスク情報カード --}}
    <div class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden">
        <div class="p-6 space-y-4">
            <div class="flex items-center">
                <span class="w-32 font-semibold text-gray-700">🆔 ID</span>
                <span class="text-gray-900">{{ $task->id }}</span>
            </div>

            <div class="flex items-center">
                <span class="w-32 font-semibold text-gray-700">📊 ステータス</span>
                <span class="px-3 py-1 inline-block bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                    {{ $task->status }}
                </span>
            </div>

            <div class="flex items-start">
                <span class="w-32 font-semibold text-gray-700 mt-1">📝 内容</span>
                <p class="text-gray-900 leading-relaxed whitespace-pre-line">
                    {{ $task->content }}
                </p>
            </div>
        </div>
    </div>

    {{-- 操作ボタン --}}
    <div class="flex justify-end gap-3 mt-8">
        <a href="{{ route('tasks.index') }}"
            class="px-4 py-2 bg-gray-200 text-gray-800 font-semibold rounded hover:bg-gray-300 transition">
            ← 一覧に戻る
        </a>

        <a href="{{ route('tasks.edit', $task) }}"
            class="px-4 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition">
            ✏️ 編集
        </a>

        <form action="{{ route('tasks.destroy', $task) }}" method="POST"
            onsubmit="return confirm('本当に削除してもよろしいですか？');">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="px-4 py-2 bg-red-600 text-white font-semibold rounded hover:bg-red-700 transition">
                🗑️ 削除
            </button>
        </form>
    </div>
</div>
@endsection