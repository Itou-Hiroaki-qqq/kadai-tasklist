@extends('layouts.app')

@section('title', 'プロフィール編集')

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">👤 プロフィール編集</h1>

    {{-- 成功メッセージ --}}
    @if (session('status'))
    <div class="mb-6 p-4 bg-green-100 text-green-800 rounded">
        {{ session('status') }}
    </div>
    @endif

    {{-- バリデーションエラー --}}
    @if ($errors->any())
    <div class="mb-6 p-4 bg-red-100 text-red-800 rounded">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- プロフィール更新フォーム --}}
    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6 bg-white p-6 rounded shadow">
        @csrf
        @method('PATCH')

        {{-- 名前 --}}
        <div>
            <label for="name" class="block font-semibold text-gray-700 mb-2">名前</label>
            <input type="text" name="name" id="name"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                value="{{ old('name', auth()->user()->name) }}" required>
        </div>

        {{-- メールアドレス --}}
        <div>
            <label for="email" class="block font-semibold text-gray-700 mb-2">メールアドレス</label>
            <input type="email" name="email" id="email"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                value="{{ old('email', auth()->user()->email) }}" required>
        </div>

        {{-- パスワード（任意変更） --}}
        <div>
            <label for="password" class="block font-semibold text-gray-700 mb-2">新しいパスワード（変更する場合のみ）</label>
            <input type="password" name="password" id="password"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="8文字以上で入力してください">
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('tasks.index') }}" class="text-gray-600 hover:underline">← タスク一覧に戻る</a>

            <button type="submit"
                class="px-5 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition">
                更新する
            </button>
        </div>
    </form>

    {{-- アカウント削除フォーム（任意） --}}
    <div class="mt-10 border-t pt-6">
        <h2 class="text-xl font-semibold text-red-600 mb-4">⚠️ アカウント削除</h2>
        <p class="text-gray-600 mb-4">この操作は元に戻せません。本当に削除してもよろしいですか？</p>

        <form method="POST" action="{{ route('profile.destroy') }}"
            onsubmit="return confirm('本当にアカウントを削除しますか？');">
            @csrf
            @method('DELETE')

            <button type="submit"
                class="px-5 py-2 bg-red-600 text-white font-semibold rounded hover:bg-red-700 transition">
                アカウントを削除する
            </button>
        </form>
    </div>
</div>
@endsection