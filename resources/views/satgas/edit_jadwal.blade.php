@extends('layouts.main')

@section('content')
<h1 class="text-2xl font-bold text-blue-800 mb-6">Edit Jadwal Pertemuan</h1>

<form action="{{ route('satgas.jadwal.update', $data->id_pengaduan) }}" method="POST">
    @csrf
    @method('POST')  <!-- Laravel akan handle sebagai PUT via method spoofing -->

    <div class="mb-4">
        <label for="tanggal_pertemuan" class="block text-sm font-medium text-gray-700">Tanggal dan Jam Pertemuan</label>
        <input type="datetime-local" name="tanggal_pertemuan" id="tanggal_pertemuan" required
               value="{{ $data->tanggal_pertemuan ? \Carbon\Carbon::parse($data->tanggal_pertemuan)->format('Y-m-d\TH:i') : '' }}"
               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
               placeholder="Pilih tanggal dan jam pertemuan">
        @error('tanggal_pertemuan')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-4">
        <label for="lokasi_pertemuan" class="block text-sm font-medium text-gray-700">Lokasi Pertemuan</label>
        <input type="text" name="lokasi_pertemuan" id="lokasi_pertemuan" required
               value="{{ old('lokasi_pertemuan', $data->lokasi_pertemuan) }}"
               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
               placeholder="Masukkan lokasi pertemuan">
        @error('lokasi_pertemuan')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-4">
        <label for="catatan_pertemuan" class="block text-sm font-medium text-gray-700">Catatan Pertemuan</label>
        <textarea name="catatan_pertemuan" id="catatan_pertemuan" rows="3"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                  placeholder="Tambahkan catatan jika diperlukan">{{ old('catatan_pertemuan', $data->catatan_pertemuan) }}</textarea>
        @error('catatan_pertemuan')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Jadwal</button>
    <a href="{{ route('satgas.jadwal') }}" class="ml-2 text-gray-600">Kembali</a>
</form>
@endsection
