<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Penjualan - Selfco</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            padding: 20px;
            background-color: #fff;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 1px;
        }
        .header p {
            font-size: 14px;
            color: #666;
            margin: 5px 0 0 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px;
            font-size: 13px;
        }
        th {
            background-color: #f8f9fa;
            text-align: left;
            font-weight: bold;
            text-transform: uppercase;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .font-bold {
            font-weight: bold;
        }
        .footer-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-top: 50px;
            font-size: 13px;
        }
        .footer-left {
            line-height: 1.6;
        }
        .footer-right {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #000;
            width: 100%;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Penjualan Selfco</h1>
        <p>
            Periode: 
            @if($startDate && $endDate)
                {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
            @else
                Seluruh Waktu Transaksi
            @endif
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 25%;">Tanggal & Waktu</th>
                <th style="width: 25%;">Nomor Invoice</th>
                <th style="width: 25%;">Nama Pelanggan</th>
                <th class="text-right" style="width: 20%;">Nominal Transaksi (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $idx => $order)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $order->invoice_number }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td class="text-right">{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data transaksi selesai pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if(count($orders) > 0)
            <tfoot>
                <tr class="font-bold">
                    <td colspan="4" class="text-right">TOTAL OMSET BERSIH:</td>
                    <td class="text-right" style="color: #0d9488;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer-section">
        <div class="footer-left">
            Dicetak pada: {{ now()->format('d F Y, H:i') }}<br>
            Sistem E-Commerce Selfco terverifikasi.
        </div>
        <div class="footer-right">
            Mengetahui,<br>
            <div class="signature-line"></div>
            Owner / Manager
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>