@extends('layouts.admin')

@section('title', 'Daftar Buku')

@section('content')
    <div class="card-header"> 
        <h3 class="card-title">Daftar Buku</h3>
    </div>
    <div class="card-body">
        <a href="{{ route('books.create') }}" class="btn btn-primary mb-3">Tambah Buku</a>
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Kode Buku</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                <tr>
                    <td>
                        @if($book->cover)
                            <img src="{{ asset('covers/' . $book->cover) }}" width="80" alt="Cover Buku">
                        @endif
                    </td>
                    <td>{{ $book->kode_buku }}</td>
                    <td>{{ $book->judul }}</td>
                    <td>{{ $book->pengarang }}</td>
                    <td>{{ $book->penerbit }}</td>
                    <td>{{ $book->tahun_terbit }}</td>
                    <td>{{ $book->stok }}</td>
                    <td>
                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus buku ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
