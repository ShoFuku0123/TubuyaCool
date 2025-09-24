<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    // Like追加
    public function store(Post $post)
    {
        $user = Auth::user();
        
        // 既にLike済みかチェック
        $existingLike = Like::where('user_id', $user->id)
                           ->where('post_id', $post->id)
                           ->first();
        
        if ($existingLike) {
            return redirect()->back()->with('info', 'すでにLike済みです。');
        }
        
        Like::create([
            'user_id' => $user->id,
            'post_id' => $post->id
        ]);
        
        return redirect()->back()->with('success', 'スキ！');
    }
    
    // Like削除
    public function destroy(Post $post)
    {
        $user = Auth::user();
        
        $like = Like::where('user_id', $user->id)
                   ->where('post_id', $post->id)
                   ->first();
        
        if ($like) {
            $like->delete();
            return redirect()->back()->with('success', 'Likeを取り消しました。');
        }
        
        return redirect()->back()->with('error', 'Likeが見つかりません。');
    }
}