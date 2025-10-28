<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tamu</title>
</head>
<body>
    <h2>Daftar Tamu</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nomor Tamu</th>
            <th>Nomor Kamar</th>
            <th>Tanggal Check-in</th>
            <th>Tanggal Check-out</th>
            <th>Status Pembayaran</th>
        </tr>

        @foreach($daftartamu as $tamu)
        <tr>
            <td>{{ $tamu->nomor_tamu }}</td>
            <td>{{ $tamu->nomor_kamar }}</td>
            <td>{{ $tamu->tanggal_checkin }}</td>
            <td>{{ $tamu->tanggal_checkout }}</td>
            <td>{{ $tamu->status_pembayaran }}</td>
        </tr>
        @endforeach

    </table>
</body>
</html>
