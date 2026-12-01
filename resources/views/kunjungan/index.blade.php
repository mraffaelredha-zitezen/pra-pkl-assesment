@extends('layouts.app')
@section('title', 'Data Kunjungan')
@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form class="flex flex-wrap gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Cari siswa atau keluhan" class="rounded-lg border border-slate-300 px-3 py-2">
        <input type="date" name="date" value="{{ request('date') }}" class="rounded-lg border border-slate-300 px-3 py-2">
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm text-white">Filter</button>
        @if(request()->filled('search') || request()->filled('date'))
            <a href="{{ route('visits.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700">Reset</a>
        @endif
    </form>
    <div class="flex gap-2">
        @if(Route::has('visits.export.excel'))
            <a href="{{ route('visits.export.excel') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm">Export Excel</a>
        @endif
        @if(Route::has('visits.export.pdf'))
            <a href="{{ route('visits.export.pdf') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm">Export PDF</a>
        @endif
        <a href="{{ route('visits.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">+ Tambah</a>
    </div>
</div>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-slate-500">
            <tr><th class="px-5 py-4">Tanggal</th><th class="px-5 py-4">Siswa</th><th class="px-5 py-4">Keluhan</th><th class="px-5 py-4">Obat</th><th class="px-5 py-4 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($visits as $visit)
                <tr>
                    <td class="px-5 py-4">{{ $visit->visited_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td class="px-5 py-4 font-semibold">{{ $visit->student?->name ?? '-' }}</td>
                    <td class="max-w-xs px-5 py-4">{{ $visit->complaint }}</td>
                    <td class="px-5 py-4">{{ $visit->medicine?->name ?: '-' }} @if($visit->medicine)({{ $visit->quantity }} {{ $visit->medicine->unit }})@endif</td>
                    <td class="px-5 py-4">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('visits.show', $visit) }}" class="text-blue-600">Lihat</a>
                            <a href="{{ route('visits.edit', $visit) }}" class="text-amber-600">Edit</a>
                            <form action="{{ route('visits.destroy', $visit) }}" method="POST" onsubmit="return confirm('Hapus kunjungan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada data kunjungan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $visits->links() }}</div>
@endsection
