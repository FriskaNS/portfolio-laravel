@extends('layouts.main')

@section('title', $project->title)

@section('content')
    <h1>{{ $project->title }}</h1>
    <p>{{ $project->description }}</p>

    <a href="{{ route('projects.index') }}">&larr; Kembali ke Daftar Proyek</a>
@endsection