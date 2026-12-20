<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }}</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            color: #111111;
            background: #ffffff;
            margin: 24px;
            font-size: 12pt;
        }
        .header {
            border-bottom: 2px solid #111111;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .header h1 {
            margin: 0 0 4px 0;
            font-size: 16pt;
        }
        .header p {
            margin: 2px 0;
            font-size: 11pt;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #333333;
            padding: 7px 9px;
            text-align: left;
            font-size: 10.5pt;
        }
        th {
            background-color: #f0f0f0;
        }
        .summary {
            margin-top: 16px;
            font-weight: bold;
        }
        .no-print {
            margin-bottom: 16px;
        }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button type="button" onclick="window.print()" style="padding: 8px 16px; cursor: pointer;">Cetak Halaman</button>
    </div>

    <div class="header">
        <h1>{{ $judul }}</h1>
        <p>Pizza Hut Delivery (Kelompok 6 - Sistem Informasi, Universitas Bina Sarana Informatika)</p>
        <p>Periode: {{ \Carbon\Carbon::parse($tanggalAwal)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d M Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Item Dipesan</th>
                <th>Metode</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th>Grand Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cetak as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>#{{ $row->order_id }}</td>
                    <td>{{ optional($row->order_date)->format('d-m-Y H:i') }}</td>
                    <td>{{ $row->customer_name }}<br><small>{{ $row->email }}</small></td>
                    <td>
                        @foreach ($row->items as $it)
                            {{ $it->itemName }} ({{ $it->quantity }})@if (! $loop->last), @endif
                        @endforeach
                    </td>
                    <td>{{ $row->pmode }}</td>
                    <td>{{ $row->payment_status }}</td>
                    <td>{{ $row->order_status }}</td>
                    <td>Rp {{ number_format($row->grand_total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center;">Tidak ada data pesanan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary">
        Total Transaksi: {{ $cetak->count() }} pesanan | Total Pendapatan (Pembayaran Successful): Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
    </p>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</body>
</html>
