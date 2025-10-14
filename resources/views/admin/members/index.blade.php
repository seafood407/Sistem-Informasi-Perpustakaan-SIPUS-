@extends('layouts.admin')

@section('title', 'Daftar Anggota')

@section('content')
    <div class="card-header"> 
        <h3 class="card-title">Daftar Anggota Perpustakaan</h3>
    </div>

    <div class="card-body">
    <a href="{{ route('members.create') }}" class="btn btn-primary mb-3">Tambah Anggota</a>
    <table id="example1" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>NIP/NIS</th>
            <th>Nama</th>
            <th>QR Code</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($members as $member)
        <tr>
            <td>{{ $member->nip_nis }}</td>
            <td>{{ $member->name }}</td>
            <td>
                @if($member->qr_code)
                <img src="{{ asset('qrcodes/' . $member->qr_code) }}" width="80"><br><br>
                <a href="{{ route('members.downloadCard', $member->id) }}" class="btn btn-sm btn-success">Download Kartu</a>
                @endif
            </td>
            <td>
                <a href="{{ route('members.edit', $member->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('members.destroy', $member->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin ingin dihapus?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
</div>
@endsection
