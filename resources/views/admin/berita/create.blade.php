@extends('layout.admin.app')

@section('title', 'Tambah Berita')

@section('content')

<h2>Tambah Berita</h2>

<form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Judul</label>
    <input type="text" name="judul" required>

    <label>Kategori</label>
    <select name="kategori" required>
        <option value="">-- Pilih --</option>
        <option value="umum">Umum</option>
        <option value="satgas">Satgas PPKPT</option>
    </select>

    <label>Isi Berita</label>
    <textarea name="isi" rows="5" required></textarea>

    <label>Thumbnail</label>
    <input type="file" name="thumbnail">

    <br><br>
    <button type="submit">Simpan</button>
</form>

@endsection
