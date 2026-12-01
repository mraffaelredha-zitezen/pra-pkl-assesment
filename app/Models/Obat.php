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
        'nama',
        'jenis',
        'stok',
        'unit',
        'tanggal_expired',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_expired' => 'date',
        ];
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Kunjungan::class);
    }
}
