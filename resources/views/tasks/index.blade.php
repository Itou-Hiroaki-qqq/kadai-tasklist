@extends('layouts.app')

@section('title', 'タスク一覧')

@section('content')

<div class="prose mb-6">
    <h1 class="text-2xl font-bold text-blue-600">タスク一覧</h1>
</div>

@if ($tasks->count())
    <div class="overflow-x-auto bg-base-100 rounded-box shadow">
        <table class="table w-full">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>内容</th>
                    <th>ステータス</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                <tr>
                    <td>
                        <a href="{{ route('tasks.show', $task) }}" class="link link-hover link-info">
                            {{ $task->id }}
                        </a>
                    </td>
                    <td>{{ $task->content }}</td>
                    <td>{{ $task->status }}</td>
                    <td class="flex gap-2">
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm">編集</a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('削除してもよろしいですか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-error">削除</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $tasks->links() }}
    </div>
@else
    <p>まだタスクがありません。右上の「新規作成」から追加してください。</p>
@endif

{{-- タスク新規作成リンク --}}
<div class="mt-6">
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">新規作成</a>
</div>

@endsection
