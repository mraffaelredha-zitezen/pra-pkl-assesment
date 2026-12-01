<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $medicines = Obat::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('nama_obat', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('obat.index', compact('medicines'));
    }

    public function create(): View
    {
        return view('obat.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('obats', 'public');
        }
        Obat::create($data);

        return redirect()->route('medicines.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function show(Obat $medicine): View
    {
        $medicine->load('visits.student');

        return view('obat.show', compact('medicine'));
    }

    public function edit(Obat $medicine): View
    {
        return view('obat.edit', compact('medicine'));
    }

    public function update(Request $request, Obat $medicine): RedirectResponse
    {
        $data = $request->validate($this->rules());
        if ($request->hasFile('image')) {
            if ($medicine->image) {
                Storage::disk('public')->delete($medicine->image);
            }
            $data['image'] = $request->file('image')->store('obats', 'public');
        } else {
            unset($data['image']);
        }
        $medicine->update($data);

        return redirect()->route('medicines.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $medicine): RedirectResponse
    {
        if ($medicine->image) {
            Storage::disk('public')->delete($medicine->image);
        }
        $medicine->delete();

        return redirect()->route('medicines.index')->with('success', 'Data obat berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama_obat' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:100'],
            'jumlah_stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:50'],
            'tanggal_kadaluarsa' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
