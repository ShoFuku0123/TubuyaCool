<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'favorite_user_id'
    ];

    // お気に入り登録したユーザー
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // お気に入り登録されたユーザー
    public function favoriteUser()
    {
        return $this->belongsTo(User::class, 'favorite_user_id');
    }
}