<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Mahasiswa</title>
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
        .form-group {
            margin-bottom: 14px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: bold;
            color: #334155;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px 14px;
            background: #1d4ed8;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #1e40af;
        }
        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 14px;
            font-size: 13px;
        }
        .link {
            display: inline-block;
            margin-top: 12px;
            font-size: 13px;
            color: #1d4ed8;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Form Input Mahasiswa</h1>

        @if ($errors->any())
            <div class="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="/simpan" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $nama ?? session('nama')) }}" placeholder="Masukkan nama">
            </div>

            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" value="{{ old('nim', $nim ?? session('nim')) }}" placeholder="Masukkan NIM">
            </div>

            <button type="submit">Simpan ke Session</button>
        </form>

        <a class="link" href="/tampil">Lihat Halaman Tampilan</a>
    </div>
</body>
</html>