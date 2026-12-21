<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Arminareka Perdana Cirebon</title>
    <link rel="icon" type="image/png" href="{{ asset('uploads/site/logo-armi.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen islamic-pattern flex items-center justify-center p-4 font-sans antialiased">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 border border-slate-200">
        <div class="text-center mb-6">
            <img src="{{ asset('uploads/site/logo-armi.png') }}" alt="Arminareka Perdana" class="h-12 mx-auto mb-3">
            <h1 class="text-xl font-bold text-navy-900">Admin Panel Website</h1>
            <p class="text-xs text-slate-500 mt-1">Tour & Travel Arminareka Perdana Cirebon</p>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-3.5 py-2.5 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 px-3.5 py-2.5 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Email Admin</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="admin@arminarekacirebon.id"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-navy-800">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required
                       placeholder="••••••••"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-navy-800">
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-navy-800">
                <span>Ingat sesi login saya</span>
            </label>

            <button type="submit"
                    class="w-full rounded-xl bg-navy-800 hover:bg-navy-900 text-white font-bold py-3 text-sm transition shadow-md cursor-pointer">
                Masuk ke Admin Panel
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-center">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-navy-800 hover:text-gold-600">
                ← Kembali ke Halaman Utama Website
            </a>
        </div>
    </div>
</body>
</html>
