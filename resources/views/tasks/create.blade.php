@extends('layouts.app')

@section('title', '新規タスク作成')

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">📝 新規タスク作成</h1>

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

    <form action="{{ route('tasks.store') }}" method="POST" class="space-y-6 bg-white p-6 rounded shadow">
        @csrf

        {{-- 内容 --}}
        <div>
            <label for="content" class="block font-semibold text-gray-700 mb-2">タスク内容</label>
            <input type="text" name="content" id="content"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                value="{{ old('content') }}" required>
        </div>

        {{-- ステータス --}}
        <div>
            <label for="status" class="block font-semibold text-gray-700 mb-2">ステータス</label>
            <input type="text" name="status" id="status"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                value="{{ old('status') }}" required>
        </div>

        {{-- ボタン --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('tasks.index') }}" class="text-gray-600 hover:underline">← 戻る</a>

            <button type="submit"
                class="px-5 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition">
                登録する
            </button>
        </div>
    </form>
</div>
@endsection
