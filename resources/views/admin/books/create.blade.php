@extends('layouts.admin')

@section('content')
<div class="card-header"> 
    <h3 class="card-title">Tambah Buku</h3>
</div>
<div class="card-body">

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" >
        @csrf
        <div class="form-group">
            <label>Kode Buku</label>
            <input type="text" name="kode_buku" class="form-control" required>
        </div>
        <div class="form-group mt-2">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="form-group mt-2">
            <label>Pengarang</label>
            <input type="text" name="pengarang" class="form-control">
        </div>
        <div class="form-group mt-2">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control">
        </div>
        <div class="form-group mt-2">
            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit" class="form-control">
        </div>
        <div class="form-group mt-2">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="1">
        </div>
        <div class="form-group mt-2">
            <label class="exampleInputFile">Cover Buku</label>
            <div class="input-group">
                <div class="custom-file">
                    <input type="file" name="cover" class="custom-file-input" id="exampleInputFile">
                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                </div>
                <div class="input-group-append">
                    <span class="input-group-text">Upload</span>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </form>
</div>
@endsection
