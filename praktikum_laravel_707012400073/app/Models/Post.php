<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
class Post extends Model
{
    protected $fillable = ['title','content','file_path','file_name'];
    protected $hidden = ['file_path'];
    protected $appends = ['file_url'];
    protected function fileUrl(): Attribute { return Attribute::get(fn () => $this->file_path ? url("/api/posts/{$this->id}/file") : null); }
    public function user() { return $this->belongsTo(User::class); }
}
