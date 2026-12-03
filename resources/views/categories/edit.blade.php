@extends('layouts.main')

@section('title', 'Edit Kategori')

@section('content')
    <h1>Edit Kategori</h1>

    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')
        <label for="name">Nama kategori</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $category->name) }}">
        @error('name')
            <span style="color:red">{{ $message }}</span>
        @enderror

        <button type="submit">Update</button>
        <a href="{{ route('categories.index') }}">Batal</a>
    </form>
@endsection