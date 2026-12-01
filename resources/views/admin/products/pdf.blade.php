<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Lineup Mobil Geely Jiwo Tangerang</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 4px; }
        p.subtitle { text-align: center; color: #555; margin-top: 0; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #222; color: #fff; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA LINEUP MOBIL</h2>
    <p class="subtitle">PT Geely Jiwo Tangerang — Dicetak pada {{ date('d-m-Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mobil</th>
                <th>Tipe</th>
                <th>Transmisi</th>
                <th>Jarak Tempuh</th>
                <th>Harga OTR</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->model_type }}</td>
                    <td>{{ $item->transmission }}</td>
                    <td>{{ $item->battery_range ? $item->battery_range . ' km' : '-' }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Belum ada data unit mobil.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>