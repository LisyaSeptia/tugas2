<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Umur</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #2563eb, #60a5fa);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 16px;
            padding: 30px 28px;
            box-shadow: 0 20px 40px rgba(0,0,0,.15);
        }

        .card h2 {
            text-align: center;
            margin-bottom: 24px;
            color: #1e293b;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
        }

        input[type="date"] {
            width: 100%;
            padding: 11px 12px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            transition: 0.2s;
        }

        input[type="date"]:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.15);
        }

        button {
            width: 100%;
            margin-top: 10px;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #1d4ed8;
        }

        .hasil {
            margin-top: 22px;
            padding: 16px;
            border-radius: 12px;
            background: #eff6ff;
            border-left: 5px solid #2563eb;
            color: #1e293b;
        }

        .hasil strong {
            display: block;
            margin-bottom: 6px;
        }

        .footer-text {
            text-align: center;
            margin-top: 18px;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Hitung Umur</h2>

    <form method="POST" action="/hitung-umur">
        @csrf

        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="{{ $tanggal_lahir }}" required>
        </div>

        <div class="form-group">
            <label>Tanggal Acuan</label>
            <input type="date" name="tanggal_acuan" value="{{ $tanggal_acuan }}" required>
        </div>

        <button type="submit">Hitung Umur</button>
    </form>

    @if ($umur)
        <div class="hasil">
            <strong>Hasil Perhitungan</strong>
            Umur Anda adalah <b>{{ $umur->y }}</b> tahun,
            <b>{{ $umur->m }}</b> bulan,
            dan <b>{{ $umur->d }}</b> hari.
        </div>
    @endif

</body>
</html>
