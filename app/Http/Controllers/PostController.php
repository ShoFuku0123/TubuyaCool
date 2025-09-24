<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // TOPページ（タイムライン表示）
    public function index()
    {
        $user = Auth::user();
        
        if ($user) {
            // サインイン済み：過去2日間の投稿をブロックユーザー除外して表示
            $blockedUserIds = $user->blockedUsers()->pluck('blocked_user_id')->toArray();
            $posts = Post::whereNotIn('user_id', $blockedUserIds)
                        ->where('created_at', '>=', now()->subDays(2))
                        ->with(['user', 'likes'])
                        ->orderBy('created_at', 'desc')
                        ->get();
        } else {
            // 未サインイン：過去1時間の投稿のみ表示
            $posts = Post::where('created_at', '>=', now()->subHour())
                        ->with(['user', 'likes'])
                        ->orderBy('created_at', 'desc')
                        ->get();
        }
        
        return view('posts.index', compact('posts'));
    }
    // 投稿作成画面
    public function create()
    {
        return view('posts.create');
    }

    // 投稿保存
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png|max:2048'
        ]);

        $data = [
            'user_id' => Auth::id(),
            'content' => $request->content
        ];

        // 画像がアップロードされた場合
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $data['image_path'] = $path;
        }

        Post::create($data);

        return redirect()->route('home')->with('success', '投稿！');
    }

    // 投稿削除
    public function destroy(Post $post)
    {
        // 自分の投稿のみ削除可能
        if ($post->user_id !== Auth::id()) {
            return redirect()->back()->with('error', '削除権限がありません。');
        }

        // 画像も削除
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }

        $post->delete();

        return redirect()->back()->with('success', '投稿を削除しました。');
    }
}