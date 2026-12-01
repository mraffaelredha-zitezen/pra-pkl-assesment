<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KunjunganController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $search = trim($filters['search'] ?? '');

        $visits = Kunjungan::query()
            ->with(['student', 'medicine'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('student', fn ($student) => $student
                        ->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%"))
                        ->orWhere('keluhan', 'like', "%{$search}%");
                });
            })
            ->when($filters['date'] ?? null, fn ($query, $date) => $query->whereDate('tanggal_kunjungan', $date))
            ->latest('tanggal_kunjungan')
            ->paginate(10)
            ->withQueryString();

        return view('kunjungan.index', compact('visits'));
    }

    public function create(): View
    {
        return view('kunjungan.create', [
            'students' => Siswa::query()->orderBy('nama')->get(),
            'medicines' => Obat::query()
                ->where('jumlah_stok', '>', 0)
                ->orderBy('nama_obat')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateVisit($request);

        DB::transaction(function () use ($data) {
            if (($data['medicine_id'] ?? null) !== null) {
                $this->deductMedicineStock($data['medicine_id'], $data['quantity']);
            }

            Kunjungan::create($this->visitAttributes($data));
        });

        return redirect()->route('visits.index')->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    public function show(Kunjungan $visit): View
    {
        $visit->load(['student', 'medicine']);

        return view('kunjungan.show', compact('visit'));
    }

    public function edit(Kunjungan $visit): View
    {
        $visit->load(['student', 'medicine']);

        return view('kunjungan.edit', [
            'visit' => $visit,
            'students' => Siswa::query()->orderBy('nama')->get(),
            'medicines' => Obat::query()->orderBy('nama_obat')->get(),
        ]);
    }

    public function update(Request $request, Kunjungan $visit): RedirectResponse
    {
        $data = $this->validateVisit($request);

        DB::transaction(function () use ($data, $visit) {
            $visit = Kunjungan::query()->lockForUpdate()->findOrFail($visit->getKey());
            $this->restoreMedicineStock($visit->obat_id, $visit->jumlah);

            if (($data['medicine_id'] ?? null) !== null) {
                $this->deductMedicineStock($data['medicine_id'], $data['quantity']);
            }

            $visit->update($this->visitAttributes($data));
        });

        return redirect()->route('visits.index')->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $visit): RedirectResponse
    {
        DB::transaction(function () use ($visit) {
            $visit = Kunjungan::query()->lockForUpdate()->findOrFail($visit->getKey());
            $this->restoreMedicineStock($visit->obat_id, $visit->jumlah);
            $visit->delete();
        });

        return redirect()->route('visits.index')->with('success', 'Data kunjungan berhasil dihapus.');
    }

    /**
     * @return array{student_id: int, complaint: string, quantity: int, visited_at: string, medicine_id?: ?int, action?: ?string}
     */
    private function validateVisit(Request $request): array
    {
        return $request->validate([
            'student_id' => ['required', 'integer', 'exists:siswas,id'],
            'medicine_id' => ['nullable', 'integer', 'exists:obats,id'],
            'complaint' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
            'action' => ['nullable', 'string'],
            'visited_at' => ['required', 'date'],
        ]);
    }

    /**
     * @param  array{student_id: int, complaint: string, quantity: int, visited_at: string, medicine_id?: ?int, action?: ?string}  $data
     * @return array{siswa_id: int, obat_id: ?int, keluhan: string, jumlah: int, tindakan: ?string, tanggal_kunjungan: string}
     */
    private function visitAttributes(array $data): array
    {
        return [
            'siswa_id' => $data['student_id'],
            'obat_id' => $data['medicine_id'] ?? null,
            'keluhan' => $data['complaint'],
            'jumlah' => $data['quantity'],
            'tindakan' => $data['action'] ?? null,
            'tanggal_kunjungan' => $data['visited_at'],
        ];
    }

    private function deductMedicineStock(int $medicineId, int $quantity): void
    {
        $medicine = Obat::query()->lockForUpdate()->findOrFail($medicineId);

        if ($medicine->jumlah_stok < $quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'Stok obat tidak mencukupi. Stok tersedia: '.$medicine->jumlah_stok,
            ]);
        }

        $medicine->decrement('jumlah_stok', $quantity);
    }

    private function restoreMedicineStock(?int $medicineId, int $quantity): void
    {
        if ($medicineId === null) {
            return;
        }

        Obat::query()
            ->lockForUpdate()
            ->findOrFail($medicineId)
            ->increment('jumlah_stok', $quantity);
    }
}
