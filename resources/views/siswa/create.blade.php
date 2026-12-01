@extends('layouts.app')
@section('title', 'Tambah Siswa')
@section('content')
<div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
<form action="{{ route('students.store') }}" method="POST" class="grid gap-4">@csrf
<label>NIS<input name="nis" value="{{ old('nis') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
<label>Nama Lengkap<input name="nama" value="{{ old('nama') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
<div class="grid gap-4 sm:grid-cols-2"><label>Kelas<input name="kelas" value="{{ old('kelas') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label><label>Jurusan<input name="jurusan" value="{{ old('jurusan') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label></div>
<div class="grid gap-4 sm:grid-cols-2"><label>Gender<select name="jenis_kelamin" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"><option value="">Pilih gender</option><option {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option><option {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option></select></label><label>No. HP<input name="no_hp" value="{{ old('no_hp') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label></div>
<div class="flex gap-3"><button class="rounded-lg bg-emerald-600 px-5 py-2 text-white">Simpan</button><a href="{{ route('students.index') }}" class="rounded-lg border px-5 py-2">Batal</a></div></form></div>
@endsection
