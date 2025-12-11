<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;

class BorrowController extends Controller
{
    public function index()
    {
        $borrows = Borrow::with(['book', 'member'])->latest()->paginate(10);
        return view('borrows.index', compact('borrows'));
    }

    public function create()
    {
        $books = Book::where('stock', '>', 0)->get();
        $members = Member::all();
        return view('borrows.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after:borrow_date'
        ]);

        $book = Book::find($request->book_id);

        if ($book->stock < 1) {
            return back()->with('error', 'Stok buku tidak tersedia!');
        }

        Borrow::create($request->all());

        $book->decrement('stock');

        return redirect()->route('borrows.index')->with('success', 'Peminjaman berhasil ditambahkan!');
    }

    public function show(Borrow $borrow)
    {
        return view('borrows.show', compact('borrow'));
    }

    public function return(Request $request, Borrow $borrow)
    {
        $borrow->update([
            'return_date' => now(),
            'status' => 'returned'
        ]);

        $borrow->book->increment('stock');

        return redirect()->route('borrows.index')->with('success', 'Buku berhasil dikembalikan!');
    }

    public function destroy(Borrow $borrow)
    {
        if ($borrow->status == 'borrowed') {
            $borrow->book->increment('stock');
        }

        $borrow->delete();
        return redirect()->route('borrows.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
