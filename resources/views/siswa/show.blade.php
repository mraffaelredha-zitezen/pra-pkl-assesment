@extends('layouts.app')
@section('title', 'Detail Siswa')
@section('content')
<div class="grid gap-6 lg:grid-cols-3">
<section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><p class="text-sm text-slate-500">NIS</p><p class="font-semibold">{{ $student->nis }}</p><p class="mt-4 text-2xl font-bold">{{ $student->nama }}</p><p>{{ $student->kelas }} · {{ $student->jurusan }} · {{ $student->jenis_kelamin }}</p><p class="mt-4 text-sm text-slate-500">{{ $student->no_hp ?: '-' }}</p></section>
<section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2"><h2 class="mb-4 font-bold">Riwayat Kunjungan</h2><div class="grid gap-3">@forelse($student->visits as $visit)<div class="rounded-lg bg-slate-50 p-4"><div class="flex justify-between"><b>{{ $visit->visited_at->format('d/m/Y H:i') }}</b><span>{{ $visit->medicine?->name ?: '-' }}</span></div><p class="mt-2 text-sm">{{ $visit->complaint }}</p></div>@empty<p class="text-sm text-slate-500">Belum pernah berkunjung.</p>@endforelse</div></section>
</div>
@endsection
