@extends('admin.layout')

@section('title', 'Tambah Proyek — Admin')
@section('header-title', 'Tambah proyek')
@section('header-subtitle', 'Proyek baru tampil di beranda, UMKM, atau Bisnis sesuai kategori')
@section('header-actions')
<a class="btn" href="{{ route('admin.projects.index') }}">Batal</a>
<button class="btn btn-primary" type="submit" form="project-form">Simpan</button>
@endsection

@section('content')
@include('admin.partials.errors')
<form id="project-form" class="project-form" method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
    @csrf

    @include('admin.projects._fields', ['project' => null])
</form>

@include('admin.projects._hero-upload')
@endsection
