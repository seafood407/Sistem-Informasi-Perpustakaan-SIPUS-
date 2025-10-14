<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['member', 'book'])->get();
        return view('admin.loans.index', compact('loans'));
    }

    public function create()
    {
        $members = User::where('role', 'anggota')->get();
        $books = Book::all();
        return view('admin.loans.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required',
            'book_id' => 'required',
        ]);

        Loan::create([
            'member_id' => $request->member_id,
            'book_id' => $request->book_id,
            'tanggal_pinjam' => now(),
            'tanggal_jatuh_tempo' => now()->addDays(7),
            'status' => 'dipinjam',
        ]);

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dicatat');
    }

    public function returnBook($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->update([
            'tanggal_kembali' => now(),
            'status' => 'kembali',
        ]);

        return redirect()->route('loans.index')->with('success', 'Buku berhasil dikembalikan');
    }
}
