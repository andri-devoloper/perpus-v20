<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\BooksModel;
use App\Models\Borrow_DetailModel;
use App\Models\BorrowModel;
use App\Models\CategoryModel;
use App\Models\HistoryModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class BorrowController extends Controller
{
    public function Index_Borrow(Request $req)
    {
        $search = $req->input('search');
        $user = Auth::user();

    // Melakukan pencarian berdasarkan ISBN atau Judul Buku
    $books = BooksModel::where('isbn_books', 'like', "%{$search}%")
                ->orWhere('judul_books', 'like', "%{$search}%")
                ->get();


        return view('dashboard.pages.borrow', compact('books', 'user'));
    }

    public function Create_Borrow(Request $request)
    {
        try {
            // Validasi request
            $request->validate([
                'name_borrow' => 'required|string|max:255',
                'number_id' => 'required|string|max:50',
                'phone' => 'required|string|max:20',
                'class_position' => 'required|string|max:255',
                'book_identity' => 'required|string|max:255',
                'id_books' => 'required|array|min:1',
                'id_books.*' => 'required|string|distinct',
                'counter' => 'required|array|min:1',
                'counter.*' => 'required|integer|min:1',
            ]);

            // Filter data
            $borrow['id_books'] = array_values(array_filter($request->id_books));
            $borrow['counter'] = array_values(array_filter($request->counter));

            // Mulai transaksi
            DB::beginTransaction();

            // Cek user login
            if (!auth()->check()) {
                return back()->withErrors('Pengguna belum login.');
            }

            // Simpan data peminjam ke `borrow` table
            $borrowRecord = BorrowModel::create([
                'name_borrow' => $request->name_borrow,
                'id_card' => $request->number_id,
                'position_borrow' => $request->class_position,
                'phone_borrow' => $request->phone,
                'borrowed_by' => auth()->user()->id,
            ]);

            // Iterasi untuk setiap buku yang dipinjam
            foreach ($borrow['id_books'] as $index => $bookId) {
                $quantityBorrowed = $borrow['counter'][$index];
                $book = BooksModel::find($bookId);

                if (!$book) {
                    throw new \Exception('Buku dengan ID ' . $bookId . ' tidak ditemukan.');
                }

                if ($book->number_books >= $quantityBorrowed) {
                    // Update jumlah buku
                    $book->number_books -= $quantityBorrowed;
                    $book->save();
                } else {
                    throw new \Exception('Jumlah buku tidak mencukupi untuk buku dengan judul ' . $book->judul_books);
                }

                // Simpan detail peminjaman ke `borrow_details` table
                Borrow_DetailModel::create([
                    'borrow_id' => $borrowRecord->id,
                    'book_id' => $bookId,
                    'counter' => $quantityBorrowed,
                    'status' => 'Dipinjam',
                    'book_identity' => $request->book_identity,
                    'borrowed_by' => auth()->user()->id,
                ]);
            }

            // Commit transaksi
            DB::commit();

            // Redirect dengan pesan sukses
            return back()->with('success', 'Peminjaman berhasil dilakukan.');
        } catch (\Exception $e) {
            // Rollback jika ada error
            DB::rollback();
            return back()->withErrors('Terjadi kesalahan: ' . $e->getMessage());
        }
    }





    public function Return_Borrow($borrow_id, $book_id)
    {
        // Ambil detail peminjaman buku berdasarkan borrow_id dan book_id
        $borrowDetail = Borrow_DetailModel::where('borrow_id', $borrow_id)
            ->where('book_id', $book_id)
            ->first();

        // Jika detail peminjaman tidak ditemukan
        if (!$borrowDetail) {
            return redirect()->back()->withErrors('Detail peminjaman tidak ditemukan.');
        }

        DB::beginTransaction();

        try {
            // Perbarui status peminjaman menjadi 'Dikembalikan'
            $borrowDetail->status = 'Dikembalikan';
            $borrowDetail->returned_by = auth()->user()->id;
            $borrowDetail->save();

            // Debugging: Log status untuk memastikan berhasil diperbarui
            Log::info('Status peminjaman diperbarui: ' . $borrowDetail->status);

            // Ambil informasi buku berdasarkan book_id
            $book = BooksModel::find($book_id);

            // Jika buku tidak ditemukan
            if (!$book) {
                return redirect()->back()->withErrors('Buku tidak ditemukan.');
            }

            // Tambahkan kembali jumlah buku yang dipinjam ke stok
            $book->number_books += $borrowDetail->counter;
            $book->save();

            // Debugging: Log jumlah stok buku setelah pengembalian
            Log::info('Stok buku setelah pengembalian: ' . $book->number_books);

            DB::commit();
            return redirect()->back()->with('success', 'Buku berhasil dikembalikan.');
        } catch (\Exception $e) {
            DB::rollback(); // Rollback transaksi jika terjadi error
            Log::error('Error saat mengembalikan buku: ' . $e->getMessage()); // Log error
            return redirect()->back()->withErrors('Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $books = [];
        if ($search) {
            $books = BooksModel::where('isbn_books', 'like', "%{$search}%")
                        ->orWhere('judul_books', 'like', "%{$search}%")
                        ->get();
        }

        if ($request->ajax()) {
            // Hanya kembalikan partial view jika AJAX
            return view('dashboard.books.search-results', compact('books'))->render();
        }

        // Untuk request non-AJAX, kembalikan view utama
        return view('dashboard.books.index', compact('books'));
    }



    public function Table_Borrow()
    {
        $category = CategoryModel::all();
        $user = Auth::user();

        $list_detail = Borrow_DetailModel::with(['rack', 'category', 'borrow', 'books'])
        ->where('status', '<>', 'Dikembalikan')
        ->orderBy('created_at', 'desc')
        ->get();;

        return view('dashboard.pages.borrowing-table', compact('list_detail', 'user'));
    }
    public function Index_Hisrori()
    {
        $category = CategoryModel::all();
        $user = Auth::user();

        $list_detail = Borrow_DetailModel::with(['rack', 'category', 'borrow', 'books'])
        ->where('status', '<>', 'Dipinjam')
        ->orderBy('created_at', 'desc')
        ->get();;

        return view('dashboard.pages.histori', compact('list_detail', 'user'));
    }
}