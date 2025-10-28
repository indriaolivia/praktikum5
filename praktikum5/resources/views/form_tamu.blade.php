<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Daftar Tamu</title>
</head>
<body>

    <h2>Form Daftar Tamu</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="/tamu/simpan" method="POST">
        @csrf

        <label>Nomor Tamu:</label><br>
        <input type="text" name="nomor_tamu" required><br><br>

        <label>Nomor Kamar:</label><br>
        <input type="text" name="nomor_kamar" required><br><br>

        <label>Tanggal Check-in:</label><br>
        <input type="date" name="tanggal_checkin" required><br><br>

        <label>Tanggal Check-out:</label><br>
        <input type="date" name="tanggal_checkout" required><br><br>

        <label>Status Pembayaran:</label><br>
        <select name="status_pembayaran" required>
            <option disabled selected>-- Pilih Status --</option>
            <option value="Lunas">Lunas</option>
            <option value="Belum Lunas">Belum Lunas</option>
        </select>
        <br><br>

        <button type="submit">Simpan</button>
    </form>

</body>
</html>
