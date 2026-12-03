@extends('layouts.main')

@section('title', 'Daftar Kategori')

@section('content')
    <h1>Daftar Kategori</h1>

    @if(session('success'))
        <div style="color:green">{{ session('success') }}</div>
    @endif

    <a href="{{ route('categories.create') }}">+ Tambah Kategori</a>

    <table border="1">
        <thead>
            <tr><th>No</th><th>Nama</th><th>Slug</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($categories as $i => $category)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->slug }}</td>
                    <td>
                        <a href="{{ route('categories.edit', $category) }}">Edit</a>
                        <form method="POST"
                              action="{{ route('categories.destroy', $category) }}"
                              style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection