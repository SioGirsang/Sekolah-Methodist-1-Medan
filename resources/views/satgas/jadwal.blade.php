@extends('layouts.main')

@section('content')
<h1 class="text-2xl font-bold text-blue-800 mb-6">Jadwal Pertemuan</h1>

@if(session('success'))
    <div class="mb-4 text-green-700 font-semibold">
        {{ session('success') }}
    </div>
@endif

<table class="w-full bg-white rounded shadow">
    <thead class="bg-blue-100">
        <tr>
            <th class="p-3">No Aduan</th>
            <th class="p-3">Nama Pelapor</th>
            <th class="p-3">Jenis Kekerasan</th>
            <th class="p-3">Tanggal Pertemuan</th>
            <th class="p-3">Lokasi</th>
            <th class="p-3">Catatan</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($jadwal as $item)
        <tr class="border-b">
            <td class="p-3">{{ $item->id_pengaduan }}</td>
            <td class="p-3">{{ $item->nama_pelapor }}</td>
            <td class="p-3">{{ $item->jenis_kekerasan }}</td>
            <td class="p-3">{{ $item->tanggal_pertemuan }}</td>
            <td class="p-3">{{ $item->lokasi_pertemuan }}</td>
            <td class="p-3">{{ $item->catatan_pertemuan }}</td>
            <td class="p-3">
                <a href="{{ route('satgas.jadwal.edit', $item->id_pengaduan) }}"
                   class="px-3 py-1 bg-yellow-500 text-white rounded">
                   Edit
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="p-4 text-center text-gray-600">
                Belum ada jadwal pertemuan.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
