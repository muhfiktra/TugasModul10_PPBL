<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
class Loan extends Model
{
    protected $fillable = ['book_id','tanggal_pinjam','tanggal_kembali','status'];
    
    public function book() { return $this->belongsTo(Book::class); }
    public function user() { return $this->belongsTo(User::class); }
}
