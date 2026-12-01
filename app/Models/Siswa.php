<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'jurusan',
        'jenis_kelamin',
        'no_hp',
    ];

    public function visits(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'siswa_id');
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'siswa_id');
    }

    public function getNameAttribute(): ?string
    {
        return $this->nama;
    }

    public function getClassAttribute(): ?string
    {
        return $this->kelas;
    }

    public function getGenderAttribute(): ?string
    {
        return $this->jenis_kelamin;
    }

    public function getAddressAttribute(): ?string
    {
        return $this->alamat;
    }
}
