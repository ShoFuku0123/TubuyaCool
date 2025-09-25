@extends('layouts.app')

@section('title', $user->name . 'のプロフィール - つぶやcool😎')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- プロフィールヘッダー -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center mb-4">
            <!-- アバター -->
            <div class="mr-4">
                @if($user->avatar_path)
                    <img src="{{ asset('storage/' . $user->avatar_path) }}" 
                         alt="アバター" class="w-20 h-20 rounded-full">
                @else
                    <div class="w-20 h-20 bg-gray-300 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-gray-600 text-2xl"></i>
                    </div>
                @endif
            </div>
            
            <!-- ユーザー情報 -->
            <div class="flex-1">
                <h1 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h1>
                <p class="text-gray-500">@{{ $user->username ?? 'user' . $user->id }}</p>
                <p class="text-sm text-gray-400 mt-1">
                    {{ $user->created_at->format('Y年m月') }}に参加
                </p>
            </div>
        </div>

        <!-- アクションボタン（サインイン時のみ、自分以外のユーザー） -->
        @auth
            @if($user->id !== auth()->id())
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <!-- お気に入りトグル -->
                    <form action="{{ route('favorite.toggle', $user) }}" method="POST" class="inline">
                        @csrf
                        @php
                            $isFavorited = auth()->user()->favoriteUsers->contains($user->id);
                        @endphp
                        <div class="flex items-center space-x-3">
                            <span class="text-sm text-gray-700 font-medium">お気に入りユーザー</span>
                            <button type="submit" class="toggle-switch {{ $isFavorited ? 'active' : '' }}"></button>
                        </div>
                    </form>

                    <!-- ブロックボタン -->
                    <form action="{{ route('block.toggle', $user) }}" method="POST" class="inline">
                        @csrf
                        <button 
                            type="submit" 
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm"
                            onclick="return confirm('このユーザーをブロックしますか？\n\nブロックすると:\n・このユーザーの投稿が表示されなくなります\n・このユーザーのプロフィールが見れなくなります')">
                            <i class="fas fa-ban mr-1"></i>
                            ブロック
                        </button>
                    </form>
                </div>
            @endif
        @endauth
    </div>

    <!-- 投稿統計 -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-3">統計</h2>
        <div class="grid grid-cols-2 gap-4 text-center">
            <div class="bg-blue-50 rounded-lg p-4">
                <div class="text-2xl font-bold text-blue-600">{{ $posts->count() }}</div>
                <div class="text-sm text-gray-600">投稿数</div>
            </div>
            <div class="bg-yellow-50 rounded-lg p-4">
                <div class="text-2xl font-bold text-yellow-600">
                    {{ $posts->sum(function($post) { return $post->likes->count(); }) }}
                </div>
                <div class="text-sm text-gray-600">受けたLike数</div>
            </div>
        </div>
    </div>

    <!-- 投稿一覧 -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">
            {{ $user->name }}さんの投稿
        </h2>

        @forelse($posts as $post)
            <div class="border-b border-gray-200 pb-4 mb-4 last:border-b-0 last:pb-0 last:mb-0">
                <!-- 投稿日時 -->
                <div class="text-sm text-gray-500 mb-2">
                    {{ $post->created_at->format('Y年m月d日 H:i') }}
                </div>

                <!-- 投稿内容 -->
                <div class="mb-3">
                    <p class="text-gray-800 leading-relaxed">{{ $post->content }}</p>
                    
                    @if($post->image_path)
                        <div class="mt-3">
                            <img src="{{ asset('storage/' . $post->image_path) }}" 
                                alt="投稿画像" class="max-w-full max-h-96 h-auto rounded-lg object-contain">
                        </div>
                    @endif
                </div>

                <!-- アクション（サインイン時のみ） -->
                @auth
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <!-- Likeボタン -->
                        <form action="{{ route('like.store', $post) }}" method="POST" class="inline">
                            @csrf
                            @php
                                $isLiked = $post->likes->contains('user_id', auth()->id());
                            @endphp
                            <button type="submit" class="flex items-center space-x-1 hover:bg-gray-100 px-2 py-1 rounded">
                                <i class="fas fa-heart {{ $isLiked ? 'heart-liked' : 'heart-unliked' }}"></i>
                                <span class="text-sm text-gray-600">{{ $post->likes->count() }}</span>
                            </button>
                        </form>
                    </div>

                    <!-- 自分の投稿の場合は削除ボタン -->
                    @if($post->user->id === auth()->id())
                        <form action="{{ route('post.destroy', $post) }}" method="POST" 
                              onsubmit="return confirm('この投稿を削除しますか？')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                <i class="fas fa-trash mr-1"></i>
                                削除
                            </button>
                        </form>
                    @endif
                </div>
                @endauth
            </div>
        @empty
            <div class="text-center py-8">
                <i class="fas fa-comments text-4xl text-gray-400 mb-4"></i>
                <p class="text-gray-600">まだ投稿がありません</p>
                @if(auth()->check() && $user->id === auth()->id())
                    <a href="{{ route('post.create') }}" 
                       class="inline-block mt-4 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                        最初の投稿をする
                    </a>
                @endif
            </div>
        @endforelse
    </div>

    <!-- 戻るボタン -->
    <div class="mt-6 text-center">
        <a href="{{ route('home') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg">
            タイムラインに戻る
        </a>
    </div>
</div>