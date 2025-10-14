<?php

namespace App\Http\Controllers;
use App\Models\Book;

use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $books = Book::all();
        return view('admin.books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.books.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         $request->validate([
            'kode_buku' => 'required|unique:books,kode_buku',
            'judul' => 'required',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // validasi file
    ]);

    $data = $request->all();
    

    // Upload cover jika ada
    if ($request->hasFile('cover')) {
        $file = $request->file('cover');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('covers'), $filename);
        $data['cover'] = $filename;
    }

    Book::create($data);

    return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
        'kode_buku' => 'required|unique:books,kode_buku,'.$book->id,
        'judul' => 'required',
        'pengarang' => 'required',
        'penerbit' => 'required',
        'tahun_terbit' => 'required|digits:4',
        'cover' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    $data = $request->all();

    // cek apakah ada cover baru
    if ($request->hasFile('cover')) {
        // hapus cover lama kalau ada
        if ($book->cover && file_exists(public_path('covers/'.$book->cover))) {
            unlink(public_path('covers/'.$book->cover));
        }

        $file = $request->file('cover');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('covers'), $filename);
        $data['cover'] = $filename;
    } else {
        $data['cover'] = $book->cover; // kalau tidak ada cover baru, pakai yang lama
    }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        // hapus file cover kalau ada
        if ($book->cover && file_exists(public_path('covers/' . $book->cover))) {
            unlink(public_path('covers/' . $book->cover));
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}
