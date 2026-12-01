<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - UKS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <div class="min-h-screen lg:grid lg:grid-cols-[240px_1fr]">
        <aside class="border-b border-slate-200 bg-white px-5 py-4 lg:min-h-screen lg:border-r lg:border-b-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-600 font-bold text-white">UKS</span>
                <span class="font-bold text-slate-900">Sistem UKS</span>
            </a>
            <nav class="mt-5 flex gap-2 overflow-x-auto lg:mt-8 lg:flex-col">
                <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50' }}">Dashboard</a>
                @if (Route::has('students.index'))
                    <a href="{{ route('students.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('students.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50' }}">Siswa</a>
                @endif
                @if (Route::has('medicines.index'))
                    <a href="{{ route('medicines.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('medicines.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50' }}">Obat</a>
                @endif
                @if (Route::has('visits.index'))
                    <a href="{{ route('visits.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('visits.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50' }}">Kunjungan</a>
                @endif
            </nav>
        </aside>

        <div class="min-w-0">
            <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-5 lg:px-8">
                <h1 class="font-bold text-slate-900">
                    @hasSection('title')
                        @yield('title')
                    @else
                        @isset($header)
                            {{ $header }}
                        @else
                            Dashboard
                        @endisset
                    @endif
                </h1>
                <div class="flex items-center gap-3">
                    @if (Route::has('profile.edit'))
                        <a href="{{ route('profile.edit') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Profil</a>
                    @endif
                    <span class="text-sm text-slate-600">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Keluar</button>
                    </form>
                </div>
            </header>
            <main class="p-5 lg:p-8">
                @if (session('success'))
                    <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <ul class="list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
                @isset($slot)
                    {{ $slot }}
                @endisset
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
