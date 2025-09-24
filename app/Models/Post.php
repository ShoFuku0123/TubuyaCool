<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content', 
        'image_path'
    ];

    // この投稿の作成者
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // この投稿のLike一覧
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // この投稿をLikeしたユーザー一覧
    public function likedUsers()
    {
        return $this->belongsToMany(User::class, 'likes');
    }
}