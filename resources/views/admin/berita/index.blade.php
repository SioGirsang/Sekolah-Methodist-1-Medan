@extends('layout.admin.app')

@section('title', 'Data Berita')

@section('content')

<h2>Data Berita</h2>

<a href="{{ route('admin.berita.create') }}" class="btn btn-primary mb-3">
    + Tambah Berita
</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($berita as $item)
    <tr>
        <td>{{ $item->judul }}</td>
        <td>{{ strtoupper($item->kategori) }}</td>
        <td>{{ $item->status }}</td>
        <td>
            <a href="{{ route('admin.berita.edit', $item->id) }}">Edit</a>
            |
            <form action="{{ route('admin.berita.destroy', $item->id) }}"
                  method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Hapus berita?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
