@extends('layout.admin.app')

@section('title', 'Pilih Satgas')

@section('content')

<h2>Pilih Satgas untuk Aduan #{{ $aduan->id_pengaduan }}</h2>

<form action="{{ route('admin.aduan.assignSatgas', $aduan->id_pengaduan) }}" method="POST">
    @csrf

    @foreach($satgas as $s)
        <div style="border:1px solid #ccc; padding:10px; margin:10px 0;">
            <h4>Satgas: {{ $s->nama }}</h4>
            <p>Email: {{ $s->email }}</p>
            <p>No WA: {{ $s->no_wa }}</p>
            <p>Jabatan: {{ $s->jabatan }}</p>
            <p>Bagian Penanganan: {{ $s->penanganan }}</p>
            <button type="submit" name="satgas_id" value="{{ $s->id }}">Pilih</button>
        </div>
    @endforeach
</form>

<a href="{{ route('admin.aduan.detail', $aduan->id_pengaduan) }}">Kembali</a>

@endsection
