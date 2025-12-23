<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Service - UD AGUNG MAKMUR</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            background-color: #f1f1f1;
            padding: 20px;
        }

        .invoice-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 30px;
            background-color: #fff;
            border: 1px solid #ccc;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f59e0b;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
            color: #1a1a2e;
        }

        .header p {
            font-size: 12px;
            color: #666;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }

        .status-finish {
            background-color: #10b981;
            color: white;
        }

        .status-waiting {
            background-color: #f59e0b;
            color: white;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .info-left,
        .info-right {
            width: 48%;
        }

        .info-label {
            font-weight: bold;
            font-size: 14px;
            color: #666;
        }

        .info-value {
            font-size: 14px;
            margin-bottom: 5px;
            color: #1a1a2e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #1a1a2e;
            color: white;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .total-row {
            font-weight: bold;
            background-color: #f59e0b;
            color: white;
        }

        .footer {
            text-align: right;
            margin-top: 30px;
        }

        .signature {
            display: inline-block;
            text-align: center;
        }

        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #333;
            padding-top: 5px;
        }

        .thank-you {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px dashed #ccc;
        }

        .thank-you p {
            color: #666;
            font-size: 14px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
        }

        .btn {
            padding: 12px 30px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-print {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }

        .btn-back {
            background: #1a1a2e;
            color: white;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .invoice-container {
                box-shadow: none;
                border: none;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <h1>🔧 UD AGUNG MAKMUR</h1>
            <p><strong>AUTO SERVICE</strong></p>
            <p>COMPUTER ANALIZER SYSTEM, TUNEUP, GANTI OLI</p>
            <p>REPARASI SERVICE AC MOBIL, DLL</p>
            <p>JL. KEDOYA RAYA NO.11A JAKARTA-BARAT</p>
            <p>HP. 08118503792</p>
            <span class="status-badge {{ $antrian->status_service === 'finish' ? 'status-finish' : 'status-waiting' }}">
                {{ strtoupper($antrian->status_service) }}
            </span>
        </div>

        <!-- Info -->
        <div class="info-row">
            <div class="info-left">
                <p class="info-label">BON/NOTA</p>
                <p class="info-value">No. {{ str_pad($antrian->id_urut, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="info-right" style="text-align: right;">
                <p class="info-label">Tanggal</p>
                <p class="info-value">
                    {{ $antrian->tanggal_selesai ? $antrian->tanggal_selesai->format('d/m/Y') : $antrian->waktu_service->format('d/m/Y') }}
                </p>
            </div>
        </div>

        <div class="info-row">
            <div class="info-left">
                <p class="info-label">Customer</p>
                <p class="info-value">{{ $antrian->kendaraan->customer->nama_customer ?? '-' }}</p>
            </div>
            <div class="info-right" style="text-align: right;">
                <p class="info-label">No. Polisi</p>
                <p class="info-value">{{ $antrian->no_police }}</p>
            </div>
        </div>

        <div class="info-row">
            <div class="info-left">
                <p class="info-label">Tipe Kendaraan</p>
                <p class="info-value">{{ $antrian->kendaraan->nama_kendaraan ?? '-' }}
                    ({{ ucfirst($antrian->kendaraan->jenis_kendaraan ?? '-') }})</p>
            </div>
            <div class="info-right" style="text-align: right;">
                <p class="info-label">Pembayaran</p>
                <p class="info-value">{{ ucfirst($antrian->jenis_pembayaran ?? 'Belum dipilih') }}</p>
            </div>
        </div>

        <!-- Service Table -->
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th class="text-left">Jenis Service</th>
                    <th class="text-right">Harga</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($antrian->services as $index => $service)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-left">{{ $service->jenis_service }}</td>
                        <td class="text-right">Rp {{ number_format($service->harga, 0, ',', '.') }}</td>
                    </tr>
                    @php $total += $service->harga; @endphp
                @endforeach
                @if(count($antrian->services) === 0)
                    <tr>
                        <td colspan="3" style="color: #999;">Belum ada service yang ditentukan</td>
                    </tr>
                @endif
            </tbody>
            @if($total > 0)
                <tfoot>
                    <tr class="total-row">
                        <td colspan="2" class="text-right">TOTAL</td>
                        <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>

        <!-- Thank You -->
        <div class="thank-you">
            <p>Terima kasih atas kepercayaan Anda!</p>
            <p>Kendaraan Anda adalah prioritas kami.</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="signature">
                <p>Hormat Kami,</p>
                <div class="signature-line">
                    <p>UD AGUNG MAKMUR</p>
                </div>
            </div>
        </div>
    </div>

    <div class="no-print btn-group">
        <button onclick="window.print()" class="btn btn-print">
            🖨️ Cetak Nota
        </button>
        <a href="{{ route('customer.kendaraan.index') }}" class="btn btn-back">
            ← Kembali
        </a>
    </div>
</body>

</html>