@extends('layout.admin.app')

@section('title', 'Data Aduan')

@section('content')

<h2 style="margin-bottom: 25px; color:#0D3B66;">Data Aduan Masuk</h2>

<table style="width:100%; border-collapse: collapse; background:white; box-shadow:0 4px 10px rgba(0,0,0,0.1);">

    <thead style="background:#0D3B66; color:white;">
        <tr>
            <th style="padding:12px;">ID</th>
            <th style="padding:12px;">Pelapor</th>
            <th style="padding:12px;">Jenis Kekerasan</th>
            <th style="padding:12px;">Tanggal Lapor</th>
            <th style="padding:12px;">Status Admin</th>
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
            <td style="padding:12px;">{{ $item->tanggal_lapor }}</td>

            <!-- Status Admin -->
            <td style="padding:12px;">
                @if($item->status_admin == 'Pending')
                    <span style="background:orange; padding:6px 10px; color:white; border-radius:4px;">Pending</span>
                @elseif($item->status_admin == 'Disetujui')
                    <span style="background:green; padding:6px 10px; color:white; border-radius:4px;">Disetujui</span>
                @else
                    <span style="background:red; padding:6px 10px; color:white; border-radius:4px;">Ditolak</span>
                @endif
            </td>

            <!-- Status Satgas -->
            <td style="padding:12px;">
                @if($item->status_satgas == 'Pending')
                    <span style="background:gray; padding:6px 10px; color:white; border-radius:4px;">Pending</span>
                @elseif($item->status_satgas == 'Diproses')
                    <span style="background:blue; padding:6px 10px; color:white; border-radius:4px;">Diproses</span>
                @elseif($item->status_satgas == 'Selesai')
                    <span style="background:green; padding:6px 10px; color:white; border-radius:4px;">Selesai</span>
                @else
                    <span style="background:red; padding:6px 10px; color:white; border-radius:4px;">Ditolak</span>
                @endif
            </td>

            <td style="padding:12px;">
                <a href="{{ route('admin.aduan.detail', $item->id_pengaduan) }}"
                   style="padding:8px 12px; background:#0D3B66; color:white; border-radius:4px; text-decoration:none;">
                   Detail
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>

</table>

@endsection
