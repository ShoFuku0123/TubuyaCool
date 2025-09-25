@extends('layouts.app')

@section('title', 'つぶやcool😎 - ホーム')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- タブメニュー（サインイン時のみ） -->
    @auth
    <div class="mb-6">
        <div class="flex border-b">
            <button id="main-tab" class="tab-button active px-4 py-2 border-b-2 border-blue-500 text-blue-600 font-semibold">
                メイン
            </button>
            <button id="favorite-tab" class="tab-button px-4 py-2 text-gray-500 hover:text-gray-700">
                お気に入り
            </button>
        </div>
    </div>
    @endauth

    <!-- 更新ボタン（10秒後に表示） -->
    <div id="update-button" class="mb-4" style="display: none;">
        <button onclick="window.location.reload()" 
                class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg">
            最新の投稿を取得する
        </button>
    </div>

    <!-- 投稿一覧 -->
    <div id="main-posts" class="posts-container">
        @forelse($posts as $post)
            <div class="bg-white rounded-lg shadow-md p-6 mb-4">
                <!-- ユーザー情報 -->
                <div class="flex items-center mb-3">
                    <a href="{{ route('user.show', $post->user) }}" class="flex items-center">
                        @if($post->user->avatar_path)
                            <img src="{{ asset('storage/' . $post->user->avatar_path) }}" 
                                 alt="アバター" class="w-10 h-10 rounded-full mr-3">
                        @else
                            <div class="w-10 h-10 bg-gray-300 rounded-full mr-3 flex items-center justify-center">
                                <i class="fas fa-user text-gray-600"></i>
                            </div>
                        @endif
                        
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $post->user->name }}</h3>
                            <p class="text-sm text-gray-500">@{{ $post->user->username ?? 'user' . $post->user->id }}</p>
                        </div>
                    </a>
                    
                    <div class="ml-auto text-sm text-gray-500">
                        {{ $post->created_at->format('Y/m/d H:i') }}
                    </div>
                </div>

                <!-- 投稿内容 -->
                <div class="mb-4">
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
                <div class="flex items-center justify-between pt-3 border-t border-gray-200">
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

                        <!-- お気に入りユーザートグル -->
                        @if($post->user->id !== auth()->id())
                            <form action="{{ route('favorite.toggle', $post->user) }}" method="POST" class="inline">
                                @csrf
                                @php
                                    $isFavorited = auth()->user()->favoriteUsers->contains($post->user->id);
                                @endphp
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm text-gray-600">お気に入り</span>
                                    <button type="submit" class="toggle-switch {{ $isFavorited ? 'active' : '' }}"></button>
                                </div>
                            </form>
                        @endif
                    </div>

                    <!-- 自分の投稿の場合は削除ボタン -->
                    @if($post->user->id === auth()->id())
                        <form action="{{ route('post.destroy', $post) }}" method="POST" 
                              onsubmit="return confirm('この投稿を削除しますか？')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                削除
                            </button>
                        </form>
                    @endif

                    <!-- 他人の投稿の場合はブロックボタン -->
                    @if($post->user->id !== auth()->id())
                        <form action="{{ route('block.toggle', $post->user) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-500 hover:text-gray-700 text-sm"
                                    onclick="return confirm('このユーザーをブロックしますか？')">
                                ブロック
                            </button>
                        </form>
                    @endif
                </div>
                @endauth
            </div>
        @empty
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <i class="fas fa-comments text-4xl text-gray-400 mb-4"></i>
                <p class="text-gray-600">まだ投稿がありません</p>
                @auth
                    <a href="{{ route('post.create') }}" 
                       class="inline-block mt-4 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                        最初の投稿をする
                    </a>
                @else
                    <a href="{{ route('register') }}" 
                       class="inline-block mt-4 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                        サインアップして投稿する
                    </a>
                @endauth
            </div>
        @endforelse
    </div>

    <!-- お気に入りユーザーの投稿（サインイン時のみ、JavaScriptで切り替え） -->
    @auth
    <div id="favorite-posts" class="posts-container" style="display: none;">
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <i class="fas fa-star text-4xl text-yellow-400 mb-4"></i>
            <p class="text-gray-600">お気に入りユーザーの投稿がここに表示されます</p>
            <p class="text-sm text-gray-500 mt-2">※この機能は今後実装予定です</p>
        </div>
    </div>
    @endauth
</div>

<!-- タブ切り替えのJavaScript -->
@auth
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mainTab = document.getElementById('main-tab');
    const favoriteTab = document.getElementById('favorite-tab');
    const mainPosts = document.getElementById('main-posts');
    const favoritePosts = document.getElementById('favorite-posts');

    mainTab.addEventListener('click', function() {
        // タブの見た目を切り替え
        mainTab.classList.add('active', 'border-blue-500', 'text-blue-600', 'font-semibold');
        mainTab.classList.remove('text-gray-500');
        favoriteTab.classList.remove('active', 'border-blue-500', 'text-blue-600', 'font-semibold');
        favoriteTab.classList.add('text-gray-500');
        
        // コンテンツを切り替え
        mainPosts.style.display = 'block';
        favoritePosts.style.display = 'none';
    });

    favoriteTab.addEventListener('click', function() {
        // タブの見た目を切り替え
        favoriteTab.classList.add('active', 'border-blue-500', 'text-blue-600', 'font-semibold');
        favoriteTab.classList.remove('text-gray-500');
        mainTab.classList.remove('active', 'border-blue-500', 'text-blue-600', 'font-semibold');
        mainTab.classList.add('text-gray-500');
        
        // コンテンツを切り替え
        mainPosts.style.display = 'none';
        favoritePosts.style.display = 'block';
    });

    // 10秒後に更新ボタンを表示
    setTimeout(function() {
        document.getElementById('update-button').style.display = 'block';
    }, 10000);
});
</script>
@endauth
@endsection