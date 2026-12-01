@extends('layouts.app')
@section('title', 'Detail Kunjungan')
@section('content')
<div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><div class="grid gap-6 sm:grid-cols-2"><div><p class="text-sm text-slate-500">Siswa</p><p class="text-lg font-bold">{{ $visit->student?->name ?? '-' }}</p><p class="text-sm text-slate-500">{{ $visit->student?->nis }} · {{ $visit->student?->class }}</p></div><div><p class="text-sm text-slate-500">Waktu</p><p class="font-semibold">{{ $visit->visited_at?->format('d/m/Y H:i') ?? '-' }}</p></div><div><p class="text-sm text-slate-500">Keluhan</p><p>{{ $visit->complaint }}</p></div><div><p class="text-sm text-slate-500">Obat Diberikan</p><p class="font-semibold">{{ $visit->medicine?->name ?: '-' }} @if($visit->medicine)· {{ $visit->quantity }} {{ $visit->medicine->unit }}@endif</p></div><div class="sm:col-span-2"><p class="text-sm text-slate-500">Tindakan</p><p>{{ $visit->action ?: '-' }}</p></div></div></div>
@endsection
