@extends('layouts.main')

@section('content')
<h1 class="text-2xl font-bold mb-4 text-blue-800">Dashboard Satgas</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded shadow">
        <h3 class="text-gray-600">Total Pengaduan</h3>
        <p class="text-3xl font-bold text-blue-700">{{ $total ?? 0 }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="text-gray-600">Sedang Diproses</h3>
        <p class="text-3xl font-bold text-yellow-600">{{ $diproses ?? 0 }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="text-gray-600">Selesai</h3>
        <p class="text-3xl font-bold text-green-600">{{ $selesai ?? 0 }}</p>
    </div>

</div>

<div class="mt-10">
    <a href="{{ route('satgas.daftar') }}"
       class="px-4 py-2 bg-blue-700 text-white rounded shadow hover:bg-blue-800">
        Kelola Pengaduan
    </a>
</div>

@endsection
