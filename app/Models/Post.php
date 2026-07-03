<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    protected $fillable = [
        "title",
        "content",
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class);//一対多(投稿に対して複数のコメント)
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);//多対多(複数の投稿に対して複数のタグ)
    }
}
