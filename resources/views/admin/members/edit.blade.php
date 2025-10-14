@extends('layouts.admin') <!-- sesuaikan layout -->

@section('content')
<div class="container mt-4">
    <h3>Edit Anggota</h3>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('members.update', $member->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>NIP/NIS</label>
            <input type="text" name="nip_nis" class="form-control" value="{{ $member->nip_nis }}" required>
        </div>

        <div class="form-group mt-2">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ $member->name }}" required>
        </div>

        <button type="submit" class="btn btn-primary mb-3">Update</button>
        <a href="{{ route('members.index') }}" class="btn btn-secondary mb-3">Kembali</a>
    </form>
</div>
@endsection
