<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $students = Siswa::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('siswa.index', compact('students'));
    }

    public function create(): View
    {
        return view('siswa.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Siswa::create($request->validate($this->rules()));

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $student): View
    {
        $student->load('visits.medicine');

        return view('siswa.show', compact('student'));
    }

    public function edit(Siswa $student): View
    {
        return view('siswa.edit', compact('student'));
    }

    public function update(Request $request, Siswa $student): RedirectResponse
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    private function rules(?Siswa $student = null): array
    {
        $nisUnique = Rule::unique('siswas', 'nis');
        if ($student !== null) {
            $nisUnique->ignore($student->getKey());
        }

        return [
            'nis' => ['required', 'string', 'max:20', $nisUnique],
            'nama' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'string', 'max:50'],
            'jurusan' => ['required', 'string', 'max:50'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ];
    }
}
