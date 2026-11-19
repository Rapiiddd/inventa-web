<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label QR Aset - INVENTA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 24px;
            background: #F2F3FF;
            color: #131B2E;
        }
        .no-print {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #FFFFFF;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        .btn-print {
            padding: 10px 18px;
            background: #00288E;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }
        .btn-print:hover {
            background: #1E40AF;
        }
        .grid-label {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 kolom stiker per baris */
            gap: 16px;
        }
        .card-qr {
            background: #FFFFFF;
            border: 2px solid #00288E;
            border-radius: 8px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 14px;
            page-break-inside: avoid;
        }
        .qr-box {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .info-aset h4 {
            margin: 0 0 4px 0;
            font-size: 14px;
            font-weight: 700;
            color: #131B2E;
        }
        .info-aset p {
            margin: 2px 0;
            font-size: 11px;
            color: #444653;
        }
        .kode-aset {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            background: #E2E7FF;
            color: #00288E;
            padding: 3px 8px;
            border-radius: 4px;
            display: inline-block;
            margin-top: 6px;
            font-size: 11px;
        }

        /* Pengaturan khusus saat dicetak ke printer / PDF */
        @media print {
            body {
                background: #FFFFFF;
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <span style="font-size: 14px; font-weight: 600;">Preview Label QR Inventaris ({{ $daftarAlat->count() }} Aset)</span>
        <button onclick="window.print()" class="btn-print">Cetak / Simpan PDF</button>
    </div>

    <div class="grid-label">
        @foreach ($daftarAlat as $alat)
            <div class="card-qr">
                <div class="qr-box">
                    {!! QrCode::size(85)->generate('AST-' . str_pad($alat->id, 4, '0', STR_PAD_LEFT)) !!}
                </div>

                <div class="info-aset">
                    <h4>{{ $alat->nama_alat }}</h4>
                    <p>{{ $alat->ukm->nama_ukm ?? 'INVENTA UKM' }}</p>
                    <p>Kategori: {{ $alat->kategori->nama ?? 'Umum' }}</p>
                    <span class="kode-aset">AST-{{ str_pad($alat->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>

</body>
</html>