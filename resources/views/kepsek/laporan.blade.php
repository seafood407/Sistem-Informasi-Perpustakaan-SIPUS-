@extends('layouts.admin')

@section('content')
<div class="card-header">
        <h1 class="">Laporan Perpustakaan</h1>
    </div>
    <div class="card-body">
        <div class="row">
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Total Buku</h5>
                    <h2>{{ $totalBuku }}</h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h5>Buku Dipinjam</h5>
                    <h2>{{ $totalBukuDipinjam }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Buku Tersedia</h5>
                    <h2>{{ $totalBukuTersedia }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total Anggota</h5>
                    <h2>{{ $totalAnggota }}</h2>
                </div>
            </div>
        </div>
    </div>
        <div class="card card-success">
            <div class="card-header">
              <h3 class="card-title">Peminjaman</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                  <i class="fas fa-minus"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="chart">
                <p>Hari ini: <strong>{{ $peminjamanHariIni }}</strong></p>
                <p>Bulan ini: <strong>{{ $peminjamanBulanIni }}</strong></p>
                <p>Total: <strong>{{ $totalPeminjaman }}</strong></p>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
      <div class="card card-success">
              <div class="card-header">
                <h3 class="card-title">Buku Populer</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="chart">
                  <ul>
        @foreach($bukuPopuler as $bp)
            <li>{{ $bp->book->judul }} - {{ $bp->jumlah }} kali dipinjam</li>
        @endforeach
      </ul>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
            
          <div class="card card-success">
            <div class="card-header">
              <h3 class="card-title">Grafik Peminjaman per bulan</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                  <i class="fas fa-minus"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="chart">
              <canvas id="barChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
      </div>
      
@endsection
@section('scripts')
<script>
    // Data dari Controller
    let rawLabels = @json(array_keys($peminjamanPerBulan));
    let values = @json(array_values($peminjamanPerBulan));

    // Ubah angka bulan ke nama bulan Indonesia
    let bulanNames = [
        '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    let labels = rawLabels.map(b => bulanNames[b]);

    // Chart.js setup
    var barChartCanvas = $('#barChart').get(0).getContext('2d');

    var barChartData = {
        labels  : labels,
        datasets: [
            {
                label               : 'Jumlah Peminjaman',
                backgroundColor     : 'rgba(60,141,188,0.9)',
                borderColor         : 'rgba(60,141,188,0.8)',
                pointRadius         : false,
                data                : values
            }
        ]
    };

    var barChartOptions = {
        responsive              : true,
        maintainAspectRatio     : false,
        datasetFill             : false
    };

    new Chart(barChartCanvas, {
        type: 'bar',
        data: barChartData,
        options: barChartOptions
    });
</script>
@endsection