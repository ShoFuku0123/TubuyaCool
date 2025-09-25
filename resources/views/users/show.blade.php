@extends('layouts.app')

@section('title', $user->name . 'のプロフィール - つぶやcool😎')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- プロフィールヘッダー -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-6">
        <!-- カバー背景 -->
        <div class="relative -m-8 mb-6 h-32 bg-gradient-to-r from-blue-400 via-purple-500 to-pink-500 rounded-t-lg">
            <div class="absolute inset-0 bg-black bg-opacity-20 rounded-t-lg"></div>
        </div>
        
        <div class="flex flex-col md:flex-row items-start md:items-center space-y-4 md:space-y-0 md:space-x-6 -mt-16 relative">
            <!-- アバター -->
            <div class="flex-shrink-0 z-10">
                @if($user->avatar_path)
                    <img src="{{ asset('storage/' . $user->avatar_path) }}" 
                         alt="アバター" class="w-32 h-32 rounded-full border-4 border-white shadow-lg">
                @else
                    <div class="w-32 h-32 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center border-4 border-white shadow-lg">
                        <i class="fas fa-user text-white text-4xl"></i>
                    </div>
                @endif
            </div>
            
            <!-- ユーザー情報 -->
            <div class="flex-1 md:mt-16">
                <div class="bg-white rounded-lg p-4 shadow-sm">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $user->name }}</h1>
                    <p class="text-xl text-gray-600 mb-2">@{{ $user->username ?? 'user' . $user->id }}</p>
                    <div class="flex items-center text-gray-500 mb-4">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <span>{{ $user->created_at->format('Y年m月') }}に参加</span>
                    </div>
                    
                    <!-- ユーザー統計 -->
                    <div class="flex space-x-6 text-sm">
                        <div class="text-center">
                            <div class="font-bold text-blue-600 text-xl">{{ $posts->count() }}</div>
                            <div class="text-gray-600">投稿</div>
                        </div>
                        <div class="text-center">
                            <div class="font-bold text-red-600 text-xl">
                                {{ $posts->sum(function($post) { return $post->likes->count(); }) }}
                            </div>
                            <div class="text-gray-600">いいね</div>
                        </div>
                        @auth
                            @if($user->id !== auth()->id())
                                <div class="text-center">
                                    <div class="font-bold text-green-600 text-xl">
                                        {{ auth()->user()->favoriteUsers->contains($user->id) ? '★' : '☆' }}
                                    </div>
                                    <div class="text-gray-600">お気に入り</div>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <!-- アクションボタン（サインイン時のみ、自分以外のユーザー） -->
        @auth
            @if($user->id !== auth()->id())
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between mt-6 pt-6 border-t border-gray-200 space-y-3 sm:space-y-0 sm:space-x-4">
                    <!-- お気に入りトグル -->
                    <form action="{{ route('favorite.toggle', $user) }}" method="POST" class="flex-1">
                        @csrf
                        @php
                            $isFavorited = auth()->user()->favoriteUsers->contains($user->id);
                        @endphp
                        <div class="flex items-center justify-center space-x-3 bg-gray-50 rounded-lg p-3">
                            <i class="fas fa-star {{ $isFavorited ? 'text-yellow-500' : 'text-gray-400' }}"></i>
                            <span class="text-sm text-gray-700 font-medium">お気に入りユーザー</span>
                            <button type="submit" class="toggle-switch {{ $isFavorited ? 'active' : '' }}"></button>
                        </div>
                    </form>

                    <!-- ブロックボタン -->
                    <form action="{{ route('block.toggle', $user) }}" method="POST" class="flex-1">
                        @csrf
                        @php
                            $isBlocked = auth()->user()->blockedUsers->contains($user->id);
                        @endphp
                        <button 
                            type="submit" 
                            class="w-full {{ $isBlocked ? 'bg-green-500 hover:bg-green-600' : 'bg-red-500 hover:bg-red-600' }} text-white px-4 py-3 rounded-lg text-sm font-medium transition-colors flex items-center justify-center"
                            onclick="return confirm('{{ $isBlocked ? 'このユーザーのブロックを解除しますか？' : 'このユーザーをブロックしますか？\n\nブロックすると:\n・このユーザーの投稿が表示されなくなります\n・このユーザーのプロフィールが見れなくなります' }}')">
                            <i class="fas {{ $isBlocked ? 'fa-unlock' : 'fa-ban' }} mr-2"></i>
                            {{ $isBlocked ? 'ブロック解除' : 'ブロック' }}
                        </button>
                    </form>
                </div>
            @else
                <!-- 自分のプロフィールの場合 -->
                <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                    <a href="{{ route('mypage') }}" 
                       class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg inline-flex items-center">
                        <i class="fas fa-edit mr-2"></i>
                        マイページで編集
                    </a>
                </div>
            @endif
        @endauth
    </div>

    <!-- 投稿一覧 -->
    <div class="bg-white rounded-lg shadow-md">
        <!-- ヘッダー -->
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-comments mr-2 text-blue-500"></i>
                    {{ $user->name }}さんの投稿
                </h2>
                <div class="text-sm text-gray-500">
                    {{ $posts->count() }}件の投稿
                </div>
            </div>
        </div>

        <!-- 投稿リスト -->
        <div class="divide-y divide-gray-200">
            @forelse($posts as $post)
                <div class="p-6 hover:bg-gray-50 transition-colors">
                    <!-- 投稿ヘッダー -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-clock mr-1"></i>
                            {{ $post->created_at->format('Y年m月d日 H:i') }}
                        </div>
                        
                        @auth
                            @if($post->user->id === auth()->id())
                                <div class="flex space-x-2">
                                    <button onclick="editPost({{ $post->id }})" 
                                            class="text-blue-500 hover:text-blue-700 text-sm p-1">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('post.destroy', $post) }}" method="POST" 
                                          onsubmit="return confirm('この投稿を削除しますか？')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm p-1">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>

                    <!-- 投稿内容 -->
                    <div class="mb-4">
                        <p class="text-gray-800 leading-relaxed text-lg">{{ $post->content }}</p>
                        
                        @if($post->image_path)
                            <div class="mt-4">
                                <img src="{{ asset('storage/' . $post->image_path) }}" 
                                    alt="投稿画像" 
                                    class="max-w-full max-h-96 h-auto rounded-lg object-contain border border-gray-200 cursor-pointer"
                                    onclick="showImageModal(this.src)">
                            </div>
                        @endif
                    </div>

                    <!-- アクション（サインイン時のみ） -->
                    @auth
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center space-x-6">
                            <!-- Likeボタン -->
                            <form action="{{ route('like.store', $post) }}" method="POST" class="inline">
                                @csrf
                                @php
                                    $isLiked = $post->likes->contains('user_id', auth()->id());
                                @endphp
                                <button type="submit" class="flex items-center space-x-2 hover:bg-red-50 px-3 py-2 rounded-lg transition-colors group">
                                    <i class="fas fa-heart {{ $isLiked ? 'text-red-500' : 'text-gray-400 group-hover:text-red-500' }}"></i>
                                    <span class="text-sm {{ $isLiked ? 'text-red-600 font-medium' : 'text-gray-600' }}">
                                        {{ $post->likes->count() }}
                                    </span>
                                </button>
                            </form>

                            <!-- シェアボタン -->
                            <button onclick="sharePost({{ $post->id }})" 
                                    class="flex items-center space-x-2 hover:bg-blue-50 px-3 py-2 rounded-lg transition-colors text-gray-400 hover:text-blue-500">
                                <i class="fas fa-share"></i>
                                <span class="text-sm">シェア</span>
                            </button>
                        </div>

                        <!-- 投稿時刻の詳細 -->
                        <div class="text-xs text-gray-400">
                            {{ $post->created_at->diffForHumans() }}
                        </div>
                    </div>
                    @endauth
                </div>
            @empty
                <div class="text-center py-16">
                    <i class="fas fa-comments text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">まだ投稿がありません</h3>
                    <p class="text-gray-500 mb-6">{{ $user->name }}さんの最初の投稿を待ちましょう！</p>
                    
                    @if(auth()->check() && $user->id === auth()->id())
                        <a href="{{ route('post.create') }}" 
                           class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg inline-flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            最初の投稿をする
                        </a>
                    @endif
                </div>
            @endforelse
        </div>
    </div>

    <!-- 戻るボタン -->
    <div class="mt-8 text-center">
        <a href="{{ route('home') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg inline-flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>
            タイムラインに戻る
        </a>
    </div>
</div>

<!-- 画像モーダル -->
<div id="image-modal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center" onclick="hideImageModal()">
    <div class="max-w-4xl max-h-full p-4">
        <img id="modal-image" src="" alt="拡大画像" class="max-w-full max-h-full object-contain rounded-lg">
        <button onclick="hideImageModal()" class="absolute top-4 right-4 text-white text-2xl hover:text-gray-300">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<script>
// 投稿編集（実装予定）
function editPost(postId) {
    alert('投稿編集機能は今後実装予定です\n投稿ID: ' + postId);
}

// 投稿シェア（実装予定）
function sharePost(postId) {
    // 簡易的なURLコピー機能
    const url = window.location.href + '#post-' + postId;
    
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url).then(() => {
            alert('投稿のURLをクリップボードにコピーしました！');
        }).catch(() => {
            alert('投稿共有機能は今後実装予定です\n投稿ID: ' + postId);
        });
    } else {
        alert('投稿共有機能は今後実装予定です\n投稿ID: ' + postId);
    }
}

// 画像モーダル表示
function showImageModal(src) {
    document.getElementById('modal-image').src = src;
    document.getElementById('image-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

// 画像モーダル非表示
function hideImageModal() {
    document.getElementById('image-modal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// ESCキーでモーダルを閉じる
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideImageModal();
    }
});

// モーダル内の画像クリックで閉じることを防ぐ
document.getElementById('modal-image').addEventListener('click', function(e) {
    e.stopPropagation();
});
</script>
@endsection