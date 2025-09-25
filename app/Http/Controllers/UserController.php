<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Favorite;
use App\Models\Block;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // ユーザープロフィール画面
    public function show(User $user)
    {
        $currentUser = Auth::user();
        
        // ブロック関係をチェック
        if ($currentUser) {
            $isBlocked = Block::where('user_id', $currentUser->id)
                             ->where('blocked_user_id', $user->id)
                             ->exists();
            
            $isBlockedBy = Block::where('user_id', $user->id)
                               ->where('blocked_user_id', $currentUser->id)
                               ->exists();
            
            if ($isBlocked || $isBlockedBy) {
                return redirect()->route('home')->with('error', 'このユーザーは表示できません。');
            }
        }
        
        $posts = $user->posts()->orderBy('created_at', 'desc')->get();
        return view('users.show', compact('user', 'posts'));
    }
    
    // マイページ
    public function mypage()
    {
        $user = Auth::user();
        $myPosts = $user->posts()->orderBy('created_at', 'desc')->get();
        $likedPosts = $user->likes()->with('post')->get()->pluck('post');
        $favoriteUsers = $user->favoriteUsers()->get();
        $blockedUsers = $user->blockedUsers()->get();
        
        return view('users.mypage', compact('user', 'myPosts', 'likedPosts', 'favoriteUsers', 'blockedUsers'));
    }
    
    // お気に入りユーザートグル
    public function toggleFavorite(User $user)
    {
        $currentUser = Auth::user();
        
        // 自分をお気に入りできない
        if ($currentUser->id === $user->id) {
            return redirect()->back()->with('error', '自分をお気に入りにできません。');
        }
        
        $favorite = Favorite::where('user_id', $currentUser->id)
                           ->where('favorite_user_id', $user->id)
                           ->first();
        
        if ($favorite) {
            // お気に入り削除
            $favorite->delete();
            $message = 'サヨナラお気に入りだった人…';
        } else {
            // お気に入り追加
            Favorite::create([
                'user_id' => $currentUser->id,
                'favorite_user_id' => $user->id
            ]);
            $message = 'お気に入りに追加しました！';
        }
        
        return redirect()->back()->with('success', $message);
    }
    
    // ブロックユーザートグル
    public function toggleBlock(User $user)
    {
        $currentUser = Auth::user();
        
        // 自分をブロックできない
        if ($currentUser->id === $user->id) {
            return redirect()->back()->with('error', 'もっと自分に自信持って！ブロックはできないよ。。。');
        }
        
        $block = Block::where('user_id', $currentUser->id)
                    ->where('blocked_user_id', $user->id)
                    ->first();
        
        if ($block) {
            // ブロック削除
            $block->delete();
            $message = 'ブロックを解除しました。';
        } else {
            // ブロック追加時：関連データを削除
            Block::create([
                'user_id' => $currentUser->id,
                'blocked_user_id' => $user->id
            ]);
            
            // お気に入りから削除
            Favorite::where('user_id', $currentUser->id)
                    ->where('favorite_user_id', $user->id)
                    ->delete();
            
            // ブロックユーザーの投稿にしたLikeを削除
            Like::where('user_id', $currentUser->id)
                ->whereHas('post', function($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->delete();
            
            $message = 'ブロック！見たくない物に蓋をします。';
        }
        
        return redirect()->back()->with('success', $message);
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png|max:2048'
        ]);

        $user = Auth::user();
        
        // 古いアバターを削除
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }
        
        // 新しいアバターを保存
        $path = $request->file('avatar')->store('avatars', 'public');
        
        // データベースを更新
        $user->update([
            'avatar_path' => $path
        ]);
        
        return redirect()->back()->with('success', 'アバターを更新しました！');
    }
}