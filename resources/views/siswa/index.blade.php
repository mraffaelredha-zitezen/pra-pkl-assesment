@extends('layouts.app')
@section('title', 'Data Siswa')
@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form class="flex gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Cari NIS, nama, atau kelas" class="w-72 max-w-full rounded-lg border border-slate-300 px-3 py-2">
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm text-white">Cari</button>
        @if(request()->filled('search'))
            <a href="{{ route('students.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700">Reset</a>
        @endif
    </form>
    <a href="{{ route('students.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">+ Tambah Siswa</a>
</div>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
<table class="w-full text-left text-sm"><thead class="bg-slate-50 text-slate-500"><tr><th class="px-5 py-4">NIS</th><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Kelas</th><th class="px-5 py-4">Gender</th><th class="px-5 py-4 text-right">Aksi</th></tr></thead>
<tbody class="divide-y divide-slate-100">@forelse($students as $student)<tr><td class="px-5 py-4">{{ $student->nis }}</td><td class="px-5 py-4 font-semibold">{{ $student->name }}</td><td class="px-5 py-4">{{ $student->class }}</td><td class="px-5 py-4">{{ $student->gender }}</td><td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('students.show', $student) }}" class="text-blue-600">Lihat</a><a href="{{ route('students.edit', $student) }}" class="text-amber-600">Edit</a><form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Hapus data siswa ini?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form></div></td></tr>@empty<tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada data siswa.</td></tr>@endforelse</tbody></table>
</div>
<div class="mt-5">{{ $students->links() }}</div>
@endsection
