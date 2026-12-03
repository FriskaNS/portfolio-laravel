@extends('layouts.main')

@section('title', 'Daftar Proyek')

@section('content')
    <h1>Daftar Proyek</h1>
    <form method="GET" action="{{ route('projects.index') }}">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Cari proyek...">

    <select name="category">
        <option value="">Semua Kategori</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ request('category') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">Cari</button>
</form>

    @if($projects->isEmpty())
        <p>Belum ada proyek tersedia.</p>
    @else
        <table border="1">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Proyek</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projects as $index => $project)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <a href="{{ route('projects.show', $project) }}">
                                {{ $project->title }}
                            </a>
                        </td>
                        <td>{{ $project->description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection