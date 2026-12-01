@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Jumlah Siswa</p><p class="mt-2 text-3xl font-bold">{{ $studentCount ?? '-' }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Jumlah Obat</p><p class="mt-2 text-3xl font-bold">{{ $medicineCount ?? '-' }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Total Kunjungan</p><p class="mt-2 text-3xl font-bold">{{ $visitCount ?? '-' }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Kunjungan Hari Ini</p><p class="mt-2 text-3xl font-bold">{{ $todayVisitCount ?? '-' }}</p></div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-2">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-900">Kunjungan Terbaru</h2>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse($recentVisits ?? [] as $visit)
                <div class="flex items-center justify-between py-3 text-sm">
                    <div><p class="font-semibold">{{ $visit->student?->name ?? '-' }}</p><p class="text-slate-500">{{ $visit->complaint }}</p></div>
                    <span class="text-slate-500">{{ $visit->visited_at->format('d/m/Y') }}</span>
                </div>
            @empty
                <p class="py-4 text-sm text-slate-500">Belum ada kunjungan.</p>
            @endforelse
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-900">Obat Stok Rendah</h2>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse($lowStockMedicines ?? [] as $medicine)
                <div class="flex items-center justify-between py-3 text-sm">
                    <span class="font-semibold">{{ $medicine->name }}</span>
                    <span class="rounded-full bg-red-50 px-3 py-1 font-semibold text-red-700">{{ $medicine->stock }} {{ $medicine->unit }}</span>
                </div>
            @empty
                <p class="py-4 text-sm text-slate-500">Tidak ada stok rendah.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
