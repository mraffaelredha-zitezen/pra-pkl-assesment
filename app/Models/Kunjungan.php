<?php

namespace App\Models;

use Database\Factories\VisitFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    /** @use HasFactory<VisitFactory> */
    use HasFactory;

    protected $table = 'kunjugans';

    protected $fillable = [
        'siswa_id',
        'obat_id',
        'keluhan',
        'tindakan',
        'jumlah',
        'tanggal_kunjungan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'datetime',
            'jumlah' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    public function getStudentIdAttribute(): ?int
    {
        return $this->siswa_id;
    }

    public function getMedicineIdAttribute(): ?int
    {
        return $this->obat_id;
    }

    public function getComplaintAttribute(): ?string
    {
        return $this->keluhan;
    }

    public function getActionAttribute(): ?string
    {
        return $this->tindakan;
    }

    public function getQuantityAttribute(): int
    {
        return $this->jumlah;
    }

    public function getVisitedAtAttribute(): mixed
    {
        return $this->tanggal_kunjungan;
    }
}
