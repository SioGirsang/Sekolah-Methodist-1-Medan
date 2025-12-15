@extends('layout.satgas.app')

@section('title', 'Daftar Pengaduan')

@section('content')

<h2 style="margin-bottom:20px; color:#0D3B66;">Daftar Pengaduan Masuk</h2>

<table style="width:100%; background:white; border-collapse:collapse; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
    <thead style="background:#0D3B66; color:white;">
        <tr>
            <th style="padding:12px;">ID</th>
            <th style="padding:12px;">Pelapor</th>
            <th style="padding:12px;">Jenis Kekerasan</th>
            <th style="padding:12px;">Status Satgas</th>
            <th style="padding:12px;">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($aduan as $item)
        <tr>

            <td style="padding:12px;">{{ $item->id_pengaduan }}</td>
            <td style="padding:12px;">{{ $item->nama_pelapor }}</td>
            <td style="padding:12px;">{{ $item->jenis_kekerasan }}</td>

            <td style="padding:12px;">
                {{ $item->status_satgas }}
            </td>

            <td style="padding:12px;">

                @if ($item->status_satgas == 'Pending')
                    <a href="{{ route('satgas.terima', $item->id_pengaduan) }}"
                       style="background:green; padding:6px 12px; color:white; border-radius:4px; text-decoration:none;">
                       Terima
                    </a>

                    <a href="{{ route('satgas.tolak', $item->id_pengaduan) }}"
                       style="background:red; padding:6px 12px; color:white; border-radius:4px; text-decoration:none;">
                       Tolak
                    </a>
                @elseif ($item->status_satgas == 'Diproses')
                    <a href="{{ route('satgas.jadwal', $item->id_pengaduan) }}"
                       style="background:blue; padding:6px 12px; color:white; border-radius:4px; text-decoration:none;">
                       Jadwalkan Pertemuan
                    </a>
                @else
                    <span style="color:gray;">Tidak ada aksi</span>
                @endif

            </td>

        </tr>
        @endforeach
    </tbody>

</table>

@endsection
