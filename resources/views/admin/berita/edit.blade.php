@extends('layout.admin.app')

@section('title', 'Edit Berita')

@section('content')

<h2>Edit Berita</h2>

<form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Judul</label>
    <input type="text" name="judul" value="{{ $berita->judul }}" required>

    <label>Kategori</label>
    <select name="kategori" required>
        <option value="umum" {{ $berita->kategori == 'umum' ? 'selected' : '' }}>Umum</option>
        <option value="satgas" {{ $berita->kategori == 'satgas' ? 'selected' : '' }}>Satgas PPKPT</option>
    </select>

    <label>Isi Berita</label>
    <textarea name="isi" rows="5" required>{{ $berita->isi }}</textarea>

    <label>Thumbnail</label><br>
    @if($berita->thumbnail)
        <img src="{{ asset('storage/'.$berita->thumbnail) }}" width="120"><br>
    @endif
    <input type="file" name="thumbnail">

    <br><br>
    <button type="submit">Update</button>
</form>

@endsection
