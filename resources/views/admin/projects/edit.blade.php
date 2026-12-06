@extends('admin.layout')

@section('title', 'Edit Proyek — Admin')
@section('header-title', 'Edit proyek')
@section('header-subtitle', 'Perbarui studi kasus yang tampil di website')
@section('header-actions')
<a class="btn" href="{{ route('admin.projects.index') }}">Batal</a>
<button class="btn btn-primary" type="submit" form="project-form">Simpan</button>
@endsection

@section('content')
@include('admin.partials.errors')
<form id="project-form" class="project-form" method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.projects._fields', ['project' => $project])
</form>

@include('admin.projects._hero-upload')
@endsection
