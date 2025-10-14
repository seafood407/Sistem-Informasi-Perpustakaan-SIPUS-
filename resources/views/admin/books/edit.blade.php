@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Edit Buku</h2>
    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Buku</label>
            <input type="text" name="kode_buku" class="form-control" value="{{ old('kode_buku', $book->kode_buku) }}">
        </div>

        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $book->judul) }}">
        </div>

        <div class="form-group">
            <label>Pengarang</label>
            <input type="text" name="pengarang" class="form-control" value="{{ old('pengarang', $book->pengarang) }}">
        </div>

        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control" value="{{ old('penerbit', $book->penerbit) }}">
        </div>

        <div class="form-group">
            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit" class="form-control" value="{{ old('tahun_terbit', $book->tahun_terbit) }}">
        </div>

        <!-- batas -->
        <div class="form-group mt-2">
            <label class="exampleInputFile">Cover Buku</label>
            @if($book->cover)
                <div class="mb-2">
                    <img src="{{ asset('covers/' . $book->cover) }}" width="100" alt="Cover Buku">
                </div>
            @endif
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
        <!-- batas -->

        <!-- <div class="form-group">
            <label>Cover</label><br>
            @if($book->cover)
                <img src="{{ asset('covers/' . $book->cover) }}" width="120"><br><br>
            @endif
            <input type="file" name="cover" class="form-control">
        </div> -->

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
