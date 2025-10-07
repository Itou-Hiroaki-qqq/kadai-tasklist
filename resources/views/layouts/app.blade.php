<!DOCTYPE html>
<html lang="ja">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'Tasklist')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="min-h-screen bg-base-200 text-base-content">
        <header class="navbar bg-base-100 shadow mb-6">
            <div class="container mx-auto px-4 flex justify-between items-center">
                <a href="{{ route('tasks.index') }}" class="text-xl font-bold text-blue-600">Tasklist</a>
                <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">新規作成</a>
            </div>
        </header>

        <main class="container mx-auto px-4 mb-10">
            @if (session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
            @endif

            @yield('content')
        </main>

        <footer class="flex justify-center items-center h-16 bg-base-100 shadow-inner text-sm text-gray-500">
            All Rights Reserved 2025 ©︎ Hiroaki Ito
        </footer>
    </body>

</html>