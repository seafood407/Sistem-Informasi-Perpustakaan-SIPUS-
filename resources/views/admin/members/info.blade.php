@extends('layouts.public') 

@section('content')
<div class="container-fluid">

    {{-- Header Anggota --}}
    <div class="card card-primary card-outline">
        <div class="card-body box-profile text-center">
            <h3 class="profile-username text-center">{{ $user->name }}</h3>
            <p class="text-muted text-center">NIP/NIS: {{ $user->nip_nis }}</p>

            @if($user->qr_code)
                <div class="mt-3">
                    <img src="{{ asset('qrcodes/'.$user->qr_code) }}" width="150" alt="QR Code">
                </div>
            @endif
        </div>
    </div>

    {{-- Info Peminjaman --}}
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title"><i class="fas fa-book"></i> Buku yang Sedang Dipinjam</h3>
        </div>
        <div class="card-body">
            @if($peminjaman->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Sisa Hari</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjaman as $index => $pinjam)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pinjam->book->judul ?? '-' }}</td>
                            <td>{{ $pinjam->tanggal_pinjam }}</td>
                            <td>{{ $pinjam->tanggal_jatuh_tempo ?? '-' }}</td>
                            <td>
                                @if($pinjam->sisa_hari !== null)
                                    @if($pinjam->sisa_hari >= 0)
                                        <span class="badge badge-success">{{ $pinjam->sisa_hari }} hari lagi</span>
                                    @else
                                        <span class="badge badge-danger">Terlambat {{ abs($pinjam->sisa_hari) }} hari</span>
                                    @endif
                                @else
                                    <span class="badge badge-secondary">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-warning">{{ ucfirst($pinjam->status) }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Belum ada buku yang dipinjam.
                </div>
            @endif
        </div>
    </div>

    {{-- Tombol Kembali --}}
    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>
@endsection
