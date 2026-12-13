<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 40px 16px;
        }
        .container {
            max-width: 420px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        h1 {
            margin: 0 0 18px;
            font-size: 20px;
            color: #1e293b;
        }
        .data-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 14px;
            margin-bottom: 18px;
        }
        .data-item {
            margin-bottom: 8px;
            font-size: 14px;
            color: #0f172a;
        }
        .data-item:last-child {
            margin-bottom: 0;
        }
        .empty {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 18px;
        }
        .btn-back {
            display: inline-block;
            padding: 10px 14px;
            background: #1d4ed8;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
        }
        .btn-back:hover {
            background: #1e40af;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Mahasiswa (Session)</h1>

        @if ($nama || $nim)
            <div class="data-box">
                <div class="data-item"><strong>Nama:</strong> {{ $nama }}</div>
                <div class="data-item"><strong>NIM:</strong> {{ $nim }}</div>
            </div>
        @else
            <p class="empty">Belum ada data di session. Silakan isi form terlebih dahulu.</p>
        @endif

        <a class="btn-back" href="/">Kembali ke Form</a>
    </div>
</body>
</html>