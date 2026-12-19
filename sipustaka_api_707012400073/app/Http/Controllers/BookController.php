<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
class BookController extends Controller
{
    public function index() { return response()->json(Book::latest()->get()); }
    public function show($id) { return response()->json(Book::findOrFail($id)); }
    public function store(StoreBookRequest $request) {
        $data = $request->safe()->only(['judul','penulis','penerbit','tahun_terbit','stok']);
        if ($request->hasFile('cover')) $data['cover'] = $request->file('cover')->store('covers','local');
        return response()->json(Book::create($data),201);
    }
    public function update(UpdateBookRequest $request, $id) {
        $book = Book::findOrFail($id);
        $data = $request->safe()->only(['judul','penulis','penerbit','tahun_terbit','stok']);
        if ($request->hasFile('cover')) { $old = $book->cover; $data['cover'] = $request->file('cover')->store('covers','local'); if ($old) Storage::disk('local')->delete($old); }
        $book->update($data); return response()->json($book);
    }
    public function destroy($id) {
        $book = Book::findOrFail($id);
        $old = $book->cover;
        $book->delete();
        if ($old) Storage::disk('local')->delete($old);
        return response()->json(['message'=>'Buku berhasil dihapus']);
    }
    public function cover($id): StreamedResponse {
        $book = Book::findOrFail($id);
        if (!$book->cover || !Storage::disk('local')->exists($book->cover)) abort(404,'Sampul tidak ditemukan');
        return Storage::disk('local')->response($book->cover, basename($book->cover), [], 'inline');
    }

}
