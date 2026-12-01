@extends('layouts.app')
@section('title', 'Edit Obat')
@section('content')
<div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><form action="{{ route('medicines.update', $medicine) }}" method="POST" enctype="multipart/form-data" class="grid gap-4">@csrf @method('PUT')
<label>Nama Obat<input name="nama_obat" value="{{ old('nama_obat', $medicine->nama_obat) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
<div class="grid gap-4 sm:grid-cols-3"><label>Jenis<input name="kategori" value="{{ old('kategori', $medicine->kategori) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label><label>Stok<input type="number" min="0" name="jumlah_stok" value="{{ old('jumlah_stok', $medicine->jumlah_stok) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label><label>Satuan<input name="satuan" value="{{ old('satuan', $medicine->satuan) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label></div>
<label>Tanggal Kedaluwarsa<input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', $medicine->tanggal_kadaluarsa?->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">@error('tanggal_kadaluarsa')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</label>
<div>
    <label for="image" class="block">Gambar Obat</label>
    @if($medicine->image)
        <img id="current-image" src="{{ asset('storage/'.$medicine->image) }}" class="mt-3 h-32 w-32 rounded-xl border border-slate-200 object-cover" alt="{{ $medicine->name }}">
    @endif
    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-3 w-full rounded-lg border border-slate-300 px-3 py-2">
    @error('image')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    <img id="image-preview" class="mt-3 hidden h-32 w-32 rounded-xl border border-slate-200 object-cover" alt="Pratinjau gambar obat baru">
</div>
<div class="flex gap-3"><button class="rounded-lg bg-emerald-600 px-5 py-2 text-white">Perbarui</button><a href="{{ route('medicines.index') }}" class="rounded-lg border px-5 py-2">Batal</a></div></form></div>
@push('scripts')
<script>
document.getElementById('image')?.addEventListener('change', function (event) {
    const preview = document.getElementById('image-preview');
    const file = event.target.files[0];
    if (!file) {
        preview.classList.add('hidden');
        preview.removeAttribute('src');
        return;
    }
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('hidden');
});
</script>
@endpush
@endsection
