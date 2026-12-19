<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\Loan;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
class LoanController extends Controller
{
    public function index(Request $request) { return response()->json($request->user()->loans()->with('book')->latest()->get()); }
    public function show(Request $request,$id) { return response()->json($this->owned($request,$id)->load('book')); }
    public function store(StoreLoanRequest $request) { return response()->json($request->user()->loans()->create($request->validated()),201); }
    public function update(UpdateLoanRequest $request,$id) {
        $loan=$this->owned($request,$id); $loan->update($request->validated()); return response()->json($loan);
    }
    public function destroy(Request $request,$id) { $this->owned($request,$id)->delete(); return response()->json(['message'=>'Peminjaman berhasil dihapus']); }
    private function owned(Request $request, $id) {
        $loan=Loan::findOrFail($id);
        if ($loan->user_id != $request->user()->id) abort(403,'Anda tidak memiliki izin untuk mengubah peminjaman ini');
        return $loan;
    }
}
