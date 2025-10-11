@extends('layouts.app')

@section('title', 'タスク一覧')

@section('content')
<div class="max-w-5xl mx-auto px-4">

    {{-- ページタイトル --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-blue-600">📋 タスク一覧</h1>
    </div>

    {{-- 新規作成ボタン --}}
    <div class="mb-6 text-right">
        <a href="{{ route('tasks.create') }}"
            class="inline-block px-4 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition">
            新規作成
        </a>
    </div>

    {{-- タスク一覧 --}}
    @if ($tasks->count())
    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="table w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="text-left px-4 py-2">ID</th>
                    <th class="text-left px-4 py-2">内容</th>
                    <th class="text-left px-4 py-2">ステータス</th>
                    <th class="text-left px-4 py-2">操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">
                        <a href="{{ route('tasks.show', $task) }}" class="text-blue-600 hover:underline">
                            {{ $task->id }}
                        </a>
                    </td>
                    <td class="px-4 py-2">{{ $task->content }}</td>
                    <td class="px-4 py-2">{{ $task->status }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('tasks.edit', $task) }}"
                            class="inline-block px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                            編集
                        </a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline-block"
                            onsubmit="return confirm('削除してもよろしいですか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-block px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                削除
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ページネーション --}}
    <div class="mt-6">
        {{ $tasks->links() }}
    </div>
    @else
    <p class="text-gray-500 mt-8">まだタスクがありません。右上の「新規作成」から追加してください。</p>
    @endif
</div>
@endsection