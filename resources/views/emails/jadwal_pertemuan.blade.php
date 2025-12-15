<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Jadwal Pertemuan</title>
</head>
<body style="font-family: Arial, sans-serif; line-height:1.6;">

    <h2 style="color:#0D3B66;">Pengaduan Anda Telah Disetujui</h2>

    <p>Yth. <strong>{{ $aduan->nama_pelapor }}</strong>,</p>

    <p>
        Pengaduan dengan nomor:
        <strong>#{{ $aduan->id_pengaduan }}</strong>
        telah <strong>disetujui</strong> dan akan ditindaklanjuti oleh Tim Satgas PPKPT.
    </p>

    <h3>Detail Jadwal Pertemuan</h3>

    <ul>
        <li><strong>Tanggal:</strong>
            {{ \Carbon\Carbon::parse($aduan->tanggal_pertemuan)->format('d M Y') }}
        </li>
        <li><strong>Lokasi:</strong>
            {{ $aduan->lokasi_pertemuan ?? '-' }}
        </li>
        <li><strong>Catatan:</strong>
            {{ $aduan->catatan_pertemuan ?? '-' }}
        </li>
    </ul>

    <p>
        Mohon hadir sesuai jadwal yang telah ditentukan.
        Jika ada kendala, silakan menghubungi pihak Satgas.
    </p>

    <br>
    <p>Hormat kami,</p>
    <p><strong>Tim Satgas PPKPT</strong></p>

</body>
</html>
