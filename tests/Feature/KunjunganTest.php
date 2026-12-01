<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class KunjunganTest extends TestCase
{
    use RefreshDatabase;

    public function test_storing_a_visit_deducts_the_medicine_stock(): void
    {
        $student = $this->createStudent();
        $medicine = $this->createMedicine(8);

        $response = $this->actingAs(User::factory()->create())->post(route('visits.store'), [
            'student_id' => $student->id,
            'medicine_id' => $medicine->id,
            'complaint' => 'Sakit kepala',
            'quantity' => 3,
            'visited_at' => now()->format('Y-m-d\TH:i'),
        ]);

        $response->assertRedirect(route('visits.index'));
        $this->assertDatabaseHas('kunjugans', [
            'siswa_id' => $student->id,
            'obat_id' => $medicine->id,
            'jumlah' => 3,
        ]);
        $this->assertDatabaseHas('obats', [
            'id' => $medicine->id,
            'jumlah_stok' => 5,
        ]);
    }

    public function test_a_visit_can_be_stored_without_medicine(): void
    {
        $student = $this->createStudent();

        $response = $this->actingAs(User::factory()->create())->post(route('visits.store'), [
            'student_id' => $student->id,
            'complaint' => 'Pemeriksaan rutin',
            'quantity' => 1,
            'visited_at' => now()->format('Y-m-d\TH:i'),
        ]);

        $response->assertRedirect(route('visits.index'));
        $this->assertDatabaseHas('kunjugans', [
            'siswa_id' => $student->id,
            'obat_id' => null,
        ]);
    }

    public function test_insufficient_stock_does_not_create_a_visit_or_change_stock(): void
    {
        $student = $this->createStudent();
        $medicine = $this->createMedicine(2);

        $response = $this->actingAs(User::factory()->create())->post(route('visits.store'), [
            'student_id' => $student->id,
            'medicine_id' => $medicine->id,
            'complaint' => 'Sakit kepala',
            'quantity' => 3,
            'visited_at' => now()->format('Y-m-d\TH:i'),
        ]);

        $response->assertSessionHasErrors('quantity');
        $this->assertDatabaseCount('kunjugans', 0);
        $this->assertDatabaseHas('obats', [
            'id' => $medicine->id,
            'jumlah_stok' => 2,
        ]);
    }

    public function test_updating_and_deleting_a_visit_restore_and_deduct_stock_atomically(): void
    {
        $student = $this->createStudent();
        $originalMedicine = $this->createMedicine(8);
        $replacementMedicine = $this->createMedicine(10);
        $visit = Kunjungan::create([
            'siswa_id' => $student->id,
            'obat_id' => $originalMedicine->id,
            'keluhan' => 'Sakit kepala',
            'jumlah' => 2,
            'tanggal_kunjungan' => now(),
        ]);

        $originalMedicine->decrement('jumlah_stok', 2);

        $response = $this->actingAs(User::factory()->create())->put(route('visits.update', $visit), [
            'student_id' => $student->id,
            'medicine_id' => $replacementMedicine->id,
            'complaint' => 'Demam',
            'quantity' => 3,
            'visited_at' => now()->format('Y-m-d\TH:i'),
        ]);

        $response->assertRedirect(route('visits.index'));
        $this->assertDatabaseHas('obats', ['id' => $originalMedicine->id, 'jumlah_stok' => 8]);
        $this->assertDatabaseHas('obats', ['id' => $replacementMedicine->id, 'jumlah_stok' => 7]);

        $this->delete(route('visits.destroy', $visit))
            ->assertRedirect(route('visits.index'));

        $this->assertDatabaseMissing('kunjugans', ['id' => $visit->id]);
        $this->assertDatabaseHas('obats', ['id' => $replacementMedicine->id, 'jumlah_stok' => 10]);
    }

    private function createStudent(): Siswa
    {
        return Siswa::create([
            'nis' => substr(str_replace('-', '', (string) Str::uuid()), 0, 20),
            'nama' => 'Siswa Uji',
            'kelas' => 'X',
            'jurusan' => 'IPA',
            'jenis_kelamin' => 'Laki-laki',
        ]);
    }

    private function createMedicine(int $stock): Obat
    {
        return Obat::create([
            'nama_obat' => 'Obat Uji',
            'kategori' => 'Tablet',
            'jumlah_stok' => $stock,
            'satuan' => 'pcs',
        ]);
    }
}
