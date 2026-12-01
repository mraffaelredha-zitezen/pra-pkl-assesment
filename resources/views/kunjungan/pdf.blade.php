<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Kunjungan UKS</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        h1 {
            margin-bottom: 4px;
            text-align: center;
        }

        p {
            margin-top: 0;
            text-align: center;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #475569;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #e2e8f0;
        }
    </style>
</head>
<body>
    <h1>Laporan Kunjungan UKS</h1>
    <p>Dicetak {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Keluhan</th>
                <th>Obat</th>
                <th>Jumlah</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($visits as $visit)
                <tr>
                    <td>{{ $visit->visited_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ $visit->student?->nis ?? '-' }}</td>
                    <td>{{ $visit->student?->name ?? '-' }}</td>
                    <td>{{ $visit->student?->class ?? '-' }}</td>
                    <td>{{ $visit->complaint }}</td>
                    <td>{{ $visit->medicine?->name ?? '-' }}</td>
                    <td>{{ $visit->quantity }}</td>
                    <td>{{ $visit->action ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data kunjungan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
