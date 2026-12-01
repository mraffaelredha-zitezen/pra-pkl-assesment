@extends('layouts.app')
@section('title', 'Tambah Kunjungan')
@section('content')
<div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><form action="{{ route('visits.store') }}" method="POST" class="grid gap-4">@csrf
<label>Siswa<select name="student_id" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"><option value="">Pilih siswa</option>@foreach($students as $student)<option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>{{ $student->name }} - {{ $student->class }}</option>@endforeach</select></label>
<label>Keluhan<textarea name="complaint" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('complaint') }}</textarea></label>
<div class="grid gap-4 sm:grid-cols-2"><label>Obat<select name="medicine_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"><option value="">Tanpa obat</option>@foreach($medicines as $medicine)<option value="{{ $medicine->id }}" {{ old('medicine_id') == $medicine->id ? 'selected' : '' }}>{{ $medicine->name }} (stok {{ $medicine->stock }})</option>@endforeach</select></label><label>Jumlah<input type="number" min="1" name="quantity" value="{{ old('quantity', 1) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label></div>
<label>Tindakan<textarea name="action" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('action') }}</textarea></label><label>Tanggal & Waktu<input type="datetime-local" name="visited_at" value="{{ old('visited_at', now()->format('Y-m-d\TH:i')) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
<div class="flex gap-3"><button class="rounded-lg bg-emerald-600 px-5 py-2 text-white">Simpan</button><a href="{{ route('visits.index') }}" class="rounded-lg border px-5 py-2">Batal</a></div></form></div>
@endsection
