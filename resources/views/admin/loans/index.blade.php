@extends('layouts.admin')

@section('title', 'Daftar Peminjaman')

@section('content')
    <div class="card-header"> 
        <h3 class="card-title">Daftar Peminjaman Buku</h3>
    </div>
    <div class="card-body">
        <a href="{{ route('loans.create') }}" class="btn btn-primary mb-3">Tambah Peminjaman</a>
    <table id="example1" class="table table-bordered table-striped">
        <thead class="text-center">
            <tr>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody class="text-center">
            @foreach($loans as $loan)
            <tr>
                <td>{{ $loan->member->name }}</td>
                <td>{{ $loan->book->judul }}</td>
                <td>{{ $loan->tanggal_pinjam }}</td>
                <td>{{ $loan->tanggal_jatuh_tempo }}</td>
                <td>{{ $loan->status }}</td>
                <td>
                    @if($loan->status == 'dipinjam')
                        <a href="{{ route('loans.return', $loan->id) }}" class="btn btn-success">Kembalikan</a>
                    @else
                        <span class="text-muted">Sudah Kembali</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>
@endsection
