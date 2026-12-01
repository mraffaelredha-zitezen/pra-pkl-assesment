<?php

namespace App\Models;

use Database\Factories\MedicineFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    /** @use HasFactory<MedicineFactory> */
    use HasFactory;

    protected $fillable = [
        'nama_obat',
        'kategori',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kadaluarsa' => 'date',
        ];
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }

    public function getNameAttribute(): ?string
    {
        return $this->nama_obat;
    }

    public function getTypeAttribute(): ?string
    {
        return $this->kategori;
    }

    public function getStockAttribute(): int
    {
        return $this->jumlah_stok;
    }

    public function getUnitAttribute(): ?string
    {
        return $this->satuan;
    }

    public function getExpiredAtAttribute(): mixed
    {
        return $this->tanggal_kadaluarsa;
    }
}
