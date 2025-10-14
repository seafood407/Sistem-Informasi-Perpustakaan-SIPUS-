@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
     <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
<div class="row">
  <div class="col-lg-6 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3>{{ $jumlahBuku }}</h3>
        <p>Total Buku</p>
      </div>
      <div class="icon">
        <i class="fas fa-book"></i>
      </div>
    </div>
  </div>
  <div class="col-lg-6 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3>{{ $jumlahAnggota }}</h3>
        <p>Anggota</p>
      </div>
      <div class="icon">
        <i class="fas fa-users"></i>
      </div>
    </div>
  </div>
</div>
</div>

@endsection
