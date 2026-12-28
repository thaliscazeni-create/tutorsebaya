<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; text-align: center; color: #1e293b; }
        .frame { border: 6px double #0f766e; padding: 30px; }
        h1 { color: #0f766e; letter-spacing: 4px; margin-bottom: 0; }
        h2 { margin: 8px 0; }
        table { margin: 20px auto; border-collapse: collapse; }
        th, td { border: 1px solid #94a3b8; padding: 6px 14px; }
    </style>
</head>
<body>
    <div class="frame">
        <h1>SERTIFIKAT</h1>
        <p>Diberikan kepada</p>
        <h2>{{ $user->name }}</h2>
        <p>NIM {{ $user->nim }} &middot; {{ $user->study_program }}</p>
        <p>atas kontribusinya sebagai tutor di Tutor Sebaya.</p>
        <table>
            <tr><th>Mata kuliah</th><th>Sesi</th><th>Jam mengajar</th></tr>
            @foreach ($rows as $course => $row)
                <tr><td>{{ $course }}</td><td>{{ $row['sessions'] }}</td><td>{{ $row['hours'] }}</td></tr>
            @endforeach
            <tr><th>Total</th><th>{{ $rows->sum('sessions') }}</th><th>{{ $rows->sum('hours') }}</th></tr>
        </table>
        <p>Dicetak {{ now()->translatedFormat('d F Y') }}</p>
    </div>
</body>
</html>
