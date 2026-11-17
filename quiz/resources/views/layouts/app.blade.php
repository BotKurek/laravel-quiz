<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quiz o Grach Wideo')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen py-10 px-4">
    <div class="max-w-2xl mx-auto space-y-6">

        @yield('content')

        <footer class="pt-6 border-t border-slate-800/80 text-center text-xs text-slate-500 space-y-2">
            <div>Własny middleware ograniczający dostęp (CheckAdminAccess):</div>
            <div class="flex justify-center gap-3">
                <a href="{{ route('admin.quiz') }}" target="_blank" class="text-amber-400 hover:underline">
                    🛡️ Test blokady dostępu (403 Forbidden)
                </a>
                <span>•</span>
                <a href="{{ route('admin.quiz', ['admin' => 1]) }}" target="_blank" class="text-emerald-400 hover:underline">
                    🔑 Test dostępu administratora (200 OK)
                </a>
            </div>
        </footer>

    </div>
</body>
</html>
