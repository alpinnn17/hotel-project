<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Pemesanan</title>
</head>
<body style="font-family: Arial, sans-serif;">
    <h2>Terima kasih telah memesan di Hotel Booking!</h2>
    <p>Berikut adalah detail pemesanan Anda:</p>
    
    <table style="border-collapse: collapse; width: 100%;">
        <tr><td style="padding: 8px; border: 1px solid #ddd;"><strong>Nomor Pemesanan</strong></td><td style="padding: 8px; border: 1px solid #ddd;">{{ $pemesanan->nomor_pemesanan }}</td></tr>
        <tr><td style="padding: 8px; border: 1px solid #ddd;"><strong>Nama Pemesan</strong></td><td style="padding: 8px; border: 1px solid #ddd;">{{ $pemesanan->nama_pemesanan }}</td></tr>
        <tr><td style="padding: 8px; border: 1px solid #ddd;"><strong>Check-in</strong></td><td style="padding: 8px; border: 1px solid #ddd;">{{ $pemesanan->tgl_check_in }}</td></tr>
        <tr><td style="padding: 8px; border: 1px solid #ddd;"><strong>Check-out</strong></td><td style="padding: 8px; border: 1px solid #ddd;">{{ $pemesanan->tgl_check_out }}</td></tr>
        <tr><td style="padding: 8px; border: 1px solid #ddd;"><strong>Total Harga</strong></td><td style="padding: 8px; border: 1px solid #ddd;">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</td></tr>
    </table>
    
    <p style="margin-top: 20px;">Simpan nomor pemesanan ini untuk check-in.</p>
    <p>Terima kasih!</p>
</body>
</html>