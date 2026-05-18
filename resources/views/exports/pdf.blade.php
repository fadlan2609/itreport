<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan IT BPRS</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1e3c72; padding-bottom: 20px; }
        h1 { color: #1e3c72; }
        h2 { color: #2a5298; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #1e3c72; color: white; }
        .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PT. BPRS AMANAH BANGSA</h1>
        <h2>Laporan Pekerjaan & Permasalahan IT</h2>
        <p>Tanggal Export: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
    <table>
        <thead>
            <tr><th>No</th><th>Hari</th><th>Tanggal</th><th>Pekerjaan</th><th>Permasalahan</th><th>Bagian</th><th>Status</th><th>Keterangan</th></tr>
        </thead>
        <tbody>
            @foreach($reports as $r)
            <tr>
                <td>{{ $r->report_no }}</td><td>{{ $r->day }}</td>
                <td>{{ $r->date }}</td><td>{{ $r->work_description }}</td>
                <td>{{ $r->problem }}</td><td>{{ $r->department }}</td>
                <td>{{ $r->status }}</td><td>{{ $r->note ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">Dicetak dari Sistem Informasi IT - BPRS Amanah Bangsa</div>
</body>
</html>