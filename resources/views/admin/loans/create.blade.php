@extends('layouts.admin')

@section('content')
    <div class="card-header">
        <h1>Tambah Peminjaman</h1>
    </div>
    <div class="card-body">
    <form method="POST" action="{{ route('loans.store') }}">
        @csrf
        <div class="form-group">
            <label for="member_id">Anggota</label>
            <select name="member_id" id="member_id" class="form-control">
                @foreach($members as $member)
                    <option value="{{ $member->id }}" class="form-control">{{ $member->name }} ({{ $member->nip_nis}})</option>
                @endforeach
            </select>
        </div>
        <div class="form-group mt-3">
            <label for="book_id">Buku</label>
            <select name="book_id" id="book_id" class="form-control">
                @foreach($books as $book)
                    <option value="{{ $book->id }}">{{ $book->judul }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </form>
</div>
</div>

@endsection
