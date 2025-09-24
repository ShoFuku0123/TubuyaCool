<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    // Like追加・削除（トグル機能）
    public function store(Post $post)
    {
        $user = Auth::user();
        
        // 既にLike済みかチェック
        $existingLike = Like::where('user_id', $user->id)
                           ->where('post_id', $post->id)
                           ->first();
        
        if ($existingLike) {
            // 既にLikeしている場合は削除（トグル機能）
            $existingLike->delete();
            return redirect()->back()->with('success', 'Likeを取り消しました。');
        } else {
            // Likeしていない場合は追加
            Like::create([
                'user_id' => $user->id,
                'post_id' => $post->id
            ]);
            return redirect()->back()->with('success', 'スキ！');
        }
    }
}