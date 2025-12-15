@extends('layouts.main')

@section('content')
    <h1 class="text-2xl font-bold text-blue-800 mb-6">Daftar Pengaduan Masuk</h1>

    <table class="w-full bg-white rounded shadow">
        <thead class="bg-blue-100">
            <tr>
                <th class="p-3">Nama Pelapor</th>
                <th class="p-3">Jenis Kekerasan</th>
                <th class="p-3">Status Admin</th>
                <th class="p-3">Status Satgas</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($aduan as $item)
                <tr class="border-b">
                    <td class="p-3">{{ $item->nama_pelapor }}</td>
                    <td class="p-3">{{ $item->jenis_kekerasan }}</td>
                    <td class="p-3">
                        <span class="text-green-700 font-bold">{{ $item->status_admin }}</span>
                    </td>
                    <td class="p-3">
                        @if($item->status_satgas == 'Diterima')
                            <span class="text-green-600 font-bold">Disetujui</span>
                        @elseif($item->status_satgas == 'Ditolak')
                            <span class="text-red-600 font-bold">Ditolak</span>
                        @else
                            <span class="text-blue-600 font-bold">Diproses</span>
                        @endif
                    </td>
                    <td class="p-3">
                        @if($item->status_satgas == 'Diterima')
                            <span class="text-green-600 font-bold">Diterima</span>
                        @elseif($item->status_satgas == 'Ditolak')
                            <span class="text-red-600 font-bold">Ditolak</span>
                        @else
                            <div class="flex gap-2">
                                <a href="{{ route('satgas.jadwal.form', $item->id_pengaduan) }}"
                                    class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                                    Terima
                                </a>
                                <a href="{{ route('satgas.tolak', $item->id_pengaduan) }}"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                    Tolak
                                </a>
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center p-4 text-gray-600">
                        Belum ada pengaduan yang disetujui admin.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
