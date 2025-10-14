@extends('layouts.admin')

@section('title', 'Tambah Anggota')

@section('content')
<div class="card-header"> 
    <h3 class="card-title">Tambah Anggota Perpustakaan</h3>
</div>
<div class="card-body">
<form action="{{ route('members.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label>NIP/NIS</label>
        <input type="text" name="nip_nis" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif
    <button type="submit" class="btn btn-success mt-3">Simpan</button>
    <a href="{{ route('members.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</form>
@endsection
