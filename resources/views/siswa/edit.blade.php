@extends('layouts.app')
@section('title', 'Edit Siswa')
@section('content')
<div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
<form action="{{ route('students.update', $student) }}" method="POST" class="grid gap-4">@csrf @method('PUT')
<label>NIS<input name="nis" value="{{ old('nis', $student->nis) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
<label>Nama Lengkap<input name="nama" value="{{ old('nama', $student->nama) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
<div class="grid gap-4 sm:grid-cols-2"><label>Kelas<input name="kelas" value="{{ old('kelas', $student->kelas) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label><label>Jurusan<input name="jurusan" value="{{ old('jurusan', $student->jurusan) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label></div>
<div class="grid gap-4 sm:grid-cols-2"><label>Gender<select name="jenis_kelamin" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"><option {{ old('jenis_kelamin', $student->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option><option {{ old('jenis_kelamin', $student->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option></select></label><label>No. HP<input name="no_hp" value="{{ old('no_hp', $student->no_hp) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label></div>
<div class="flex gap-3"><button class="rounded-lg bg-emerald-600 px-5 py-2 text-white">Perbarui</button><a href="{{ route('students.index') }}" class="rounded-lg border px-5 py-2">Batal</a></div></form></div>
@endsection
