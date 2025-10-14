<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;
use App\Models\Loan;

class ReportController extends Controller
{
    public function index()
    {
        $totalBuku = Book::sum('stok');
        $totalBukuDipinjam = Loan::where('status', 'dipinjam')->count();
        $totalBukuTersedia = $totalBuku - $totalBukuDipinjam;

        $totalAnggota = User::where('role', 'anggota')->count();
        $totalPeminjaman = Loan::count();
        $peminjamanHariIni = Loan::whereDate('created_at', today())->count();
        $peminjamanBulanIni = Loan::whereMonth('created_at', now()->month)->count();
        //untuk grafik
        $peminjamanPerBulan = Loan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        $bukuPopuler = Loan::selectRaw('book_id, count(*) as jumlah')
            ->groupBy('book_id')
            ->orderByDesc('jumlah')
            ->with('book')
            ->take(5)
            ->get();

        return view('kepsek.laporan', compact(
            'totalBuku',
            'totalBukuDipinjam',
            'totalBukuTersedia',
            'totalAnggota',
            'totalPeminjaman',
            'peminjamanHariIni',
            'peminjamanBulanIni',
            'bukuPopuler',
            'peminjamanPerBulan'
        ));
    }
}
