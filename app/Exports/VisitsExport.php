<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class VisitsExport extends DefaultValueBinder implements FromQuery, WithCustomValueBinder, WithHeadings, WithMapping
{
    public function query(): Builder
    {
        return Kunjungan::query()
            ->with(['student', 'medicine'])
            ->latest('tanggal_kunjungan')
            ->orderBy('id');
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return ['Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Keluhan', 'Obat', 'Jumlah', 'Tindakan'];
    }

    /**
     * @return array<int, mixed>
     */
    public function map(mixed $row): array
    {
        if (! $row instanceof Kunjungan) {
            throw new InvalidArgumentException('Visit export rows must be Kunjungan models.');
        }

        return [
            $row->tanggal_kunjungan->format('d-m-Y H:i'),
            $row->student?->nis,
            $row->student?->name,
            $row->student?->class,
            $row->complaint,
            $row->medicine?->name ?? '-',
            $row->quantity,
            $row->action,
        ];
    }

    public function bindValue(Cell $cell, mixed $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }
}
