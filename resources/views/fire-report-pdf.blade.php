<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Insiden Kebakaran</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #2f1f1b; font-size: 11px; }
        h1, h2 { margin: 0 0 8px; }
        p { margin: 0 0 8px; }
        .kop { border-bottom: 2px solid #9f2f10; margin-bottom: 12px; padding-bottom: 8px; }
        .kop h1 { font-size: 16px; margin-bottom: 4px; }
        .kop p { margin: 0; color: #6b4b42; }
        .meta-box { margin: 10px 0 14px; }
        .meta-box td { border: none; padding: 2px 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #d9b8a4; padding: 5px; vertical-align: top; }
        th { background: #f8e1d5; text-align: left; }
        .section { margin-top: 18px; }
        ul { margin: 0; padding-left: 18px; }
        .summary { margin-bottom: 12px; }
        .summary td { text-align: center; font-weight: 700; }
        .sign { margin-top: 20px; width: 100%; }
        .sign td { border: none; width: 50%; text-align: center; vertical-align: top; }
        .watermark {
            position: fixed;
            top: 45%;
            left: 28%;
            font-size: 56px;
            color: rgba(159, 47, 16, 0.10);
            transform: rotate(-25deg);
        }
    </style>
</head>
<body>
    @if($docStatus === 'DRAFT')
        <div class="watermark">DRAFT</div>
    @endif

    <div class="kop">
        <h1>{{ $institution['city'] }}</h1>
        <p><strong>{{ $institution['unit'] }}</strong></p>
        <p>{{ $institution['address'] }}</p>
    </div>

    <h2 style="font-size:14px;">Laporan Rekap Insiden Kebakaran Permukiman</h2>
    <table class="meta-box">
        <tr>
            <td style="width:140px;">Nomor Dokumen</td>
            <td>: {{ $documentNo }}</td>
            <td style="width:120px;">Status Dokumen</td>
            <td>: {{ $docStatus }}</td>
        </tr>
        <tr>
            <td>Periode</td>
            <td>: {{ $periodStart->format('d M Y') }} s/d {{ $periodEnd->format('d M Y') }}</td>
            <td>Tanggal Cetak</td>
            <td>: {{ $generatedAt->format('d M Y H:i') }}</td>
        </tr>
    </table>

    <table class="summary">
        <tr>
            <th>Total Laporan</th>
            <th>Prioritas 1</th>
            <th>Laporan Aktif</th>
            <th>Laporan Selesai</th>
        </tr>
        <tr>
            <td>{{ $summary['total'] }}</td>
            <td>{{ $summary['priority1'] }}</td>
            <td>{{ $summary['active'] }}</td>
            <td>{{ $summary['resolved'] }}</td>
        </tr>
    </table>

    <h2>Ringkasan Insiden</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Lokasi</th>
                <th>Prioritas</th>
                <th>Status</th>
                <th>Pelapor</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incidents as $index => $incident)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $incident->location }}</td>
                    <td>P{{ $incident->priority_level }}</td>
                    <td>{{ $incident->status }}</td>
                    <td>{{ $incident->reporter_name }} ({{ $incident->phone }})</td>
                    <td>{{ $incident->occurred_at?->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section">
        <h2>Timeline Tiap Insiden</h2>
        @foreach($incidents as $incident)
            <p><strong>{{ $incident->location }}</strong> - Prioritas {{ $incident->priority_level }}</p>
            <ul>
                @foreach($incident->timelines as $timeline)
                    <li>{{ $timeline->changed_at?->format('d/m H:i') }} - {{ $timeline->status }} ({{ $timeline->note }})</li>
                @endforeach
            </ul>
        @endforeach
    </div>

    <div class="section">
        <h2>Panel Relawan</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Area Jangkauan</th>
                    <th>Status Tugas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($volunteers as $volunteer)
                    <tr>
                        <td>{{ $volunteer->name }}</td>
                        <td>{{ $volunteer->phone }}</td>
                        <td>{{ $volunteer->coverage_area }}</td>
                        <td>{{ $volunteer->on_duty ? 'On Duty' : 'Standby' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <table class="sign">
        <tr>
            <td>
                Mengetahui,<br>
                Koordinator Posko Siaga<br><br><br><br>
                ______________________
            </td>
            <td>
                Disahkan,<br>
                Lurah / Perangkat Kelurahan<br><br><br><br>
                ______________________
            </td>
        </tr>
    </table>
</body>
</html>
