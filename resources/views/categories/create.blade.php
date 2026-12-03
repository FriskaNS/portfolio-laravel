@extends('layouts.main')

@section('title', 'Tambah Kategori')

@section('content')
    <h1>Tambah Kategori</h1>

    <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        <label for="name">Nama kategori</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name')
            <span style="color:red">{{ $message }}</span>
        @enderror

        <button type="submit">Simpan</button>
        <a href="{{ route('categories.index') }}">Batal</a>
    </form>
@endsection