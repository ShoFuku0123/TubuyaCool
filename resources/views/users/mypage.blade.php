@extends('layouts.app')

@section('title', 'マイページ - つぶやcool😎')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- プロフィール編集セクション -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">プロフィール</h2>
        
        <div class="flex items-center mb-4">
            <!-- アバター（クリックで変更可能） -->
            <div class="mr-6">
                <div class="relative">
                    @if($user->avatar_path)
                        <img id="avatar-preview" src="{{ asset('storage/' . $user->avatar_path) }}" 
                             alt="アバター" class="w-24 h-24 rounded-full cursor-pointer hover:opacity-80" 
                             onclick="document.getElementById('avatar-input').click()">
                    @else
                        <div id="avatar-preview" class="w-24 h-24 bg-gray-300 rounded-full flex items-center justify-center cursor-pointer hover:bg-gray-400" 
                             onclick="document.getElementById('avatar-input').click()">
                            <i class="fas fa-user text-gray-600 text-2xl"></i>
                        </div>
                    @endif
                    <div class="absolute bottom-0 right-0 bg-blue-500 rounded-full w-8 h-8 flex items-center justify-center text-white">
                        <i class="fas fa-camera text-sm"></i>
                    </div>
                </div>
                <form id="avatar-form" method="POST" enctype="multipart/form-data" class="hidden">
                    @csrf
                    <input type="file" id="avatar-input" name="avatar" accept="image/jpeg,image/png" onchange="uploadAvatar(this)">
                </form>
                <p class="text-xs text-gray-500 mt-2 text-center">クリックで変更</p>
            </div>
            
            <!-- ユーザー情報 -->
            <div class="flex-1">
                <!-- ユーザーネーム（クリックで編集可能） -->
                <div class="mb-2">
                    <h3 id="username-display" class="text-2xl font-bold text-gray-800 cursor-pointer hover:text-blue-600" 
                        onclick="editUsername()">
                        {{ $user->name }}
                        <i class="fas fa-edit text-sm ml-2"></i>
                    </h3>
                    
                    <div id="username-edit" class="hidden">
                        <input type="text" id="username-input" value="{{ $user->name }}" 
                               class="border border-gray-300 rounded px-2 py-1 mr-2">
                        <button onclick="saveUsername()" class="bg-blue-500 text-white px-3 py-1 rounded text-sm">保存</button>
                        <button onclick="cancelEditUsername()" class="bg-gray-500 text-white px-3 py-1 rounded text-sm ml-1">キャンセル</button>
                    </div>
                </div>
                
                <p class="text-gray-500">@{{ $user->username ?? 'user' . $user->id }}</p>
                <p class="text-sm text-gray-400">{{ $user->created_at->format('Y年m月') }}に参加</p>
            </div>
        </div>
    </div>

    <!-- タブメニュー -->
    <div class="mb-6">
        <div class="flex border-b bg-white rounded-t-lg">
            <button id="my-posts-tab" class="tab-button active px-6 py-3 border-b-2 border-blue-500 text-blue-600 font-semibold">
                マイ投稿 ({{ $myPosts->count() }})
            </button>
            <button id="liked-posts-tab" class="tab-button px-6 py-3 text-gray-500 hover:text-gray-700">
                Likeした投稿 ({{ $likedPosts->count() }})
            </button>
            <button id="favorite-users-tab" class="tab-button px-6 py-3 text-gray-500 hover:text-gray-700">
                お気に入りユーザー ({{ $favoriteUsers->count() }})
            </button>
            <button id="blocked-users-tab" class="tab-button px-6 py-3 text-gray-500 hover:text-gray-700">
                ブロックユーザー ({{ $blockedUsers->count() }})
            </button>
        </div>
    </div>

    <!-- マイ投稿タブ -->
    <div id="my-posts-content" class="tab-content">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">あなたの投稿</h3>
            
            @forelse($myPosts as $post)
                <div class="border-b border-gray-200 pb-4 mb-4 last:border-b-0 last:pb-0 last:mb-0">
                    <div class="flex justify-between items-start mb-2">
                        <div class="text-sm text-gray-500">{{ $post->created_at->format('Y年m月d日 H:i') }}</div>
                        <form action="{{ route('post.destroy', $post) }}" method="POST" 
                              onsubmit="return confirm('この投稿を削除しますか？')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                    
                    <p class="text-gray-800 mb-2">{{ $post->content }}</p>
                    
                    @if($post->image_path)
                        <div class="mt-3">
                            <img src="{{ asset('storage/' . $post->image_path) }}" 
                                alt="投稿画像" class="max-w-full max-h-96 h-auto rounded-lg object-contain">
                        </div>
                    @endif
                    
                    <div class="text-sm text-gray-500">
                        <i class="fas fa-heart text-yellow-500"></i> {{ $post->likes->count() }} Like
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <i class="fas fa-comments text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600 mb-4">まだ投稿がありません</p>
                    <a href="{{ route('post.create') }}" 
                       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                        最初の投稿をする
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Likeした投稿タブ -->
    <div id="liked-posts-content" class="tab-content hidden">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Likeした投稿</h3>
            
            @forelse($likedPosts as $post)
                <div class="border-b border-gray-200 pb-4 mb-4 last:border-b-0 last:pb-0 last:mb-0">
                    <div class="flex items-center mb-2">
                        <a href="{{ route('user.show', $post->user) }}" class="flex items-center">
                            @if($post->user->avatar_path)
                                <img src="{{ asset('storage/' . $post->user->avatar_path) }}" 
                                     alt="アバター" class="w-8 h-8 rounded-full mr-2">
                            @else
                                <div class="w-8 h-8 bg-gray-300 rounded-full mr-2 flex items-center justify-center">
                                    <i class="fas fa-user text-gray-600 text-xs"></i>
                                </div>
                            @endif
                            <span class="font-semibold text-gray-800">{{ $post->user->name }}</span>
                        </a>
                        <div class="ml-auto text-sm text-gray-500">
                            {{ $post->created_at->format('Y/m/d H:i') }}
                        </div>
                    </div>
                    
                    <p class="text-gray-800 mb-2">{{ $post->content }}</p>
                    
                    @if($post->image_path)
                        <div class="mt-3">
                            <img src="{{ asset('storage/' . $post->image_path) }}" 
                                alt="投稿画像" class="max-w-full max-h-96 h-auto rounded-lg object-contain">
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-8">
                    <i class="fas fa-heart text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">まだLikeした投稿がありません</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- お気に入りユーザータブ -->
    <div id="favorite-users-content" class="tab-content hidden">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">お気に入りユーザー</h3>
            
            @forelse($favoriteUsers as $favoriteUser)
                <div class="flex items-center justify-between p-4 border-b border-gray-200 last:border-b-0">
                    <a href="{{ route('user.show', $favoriteUser) }}" class="flex items-center">
                        @if($favoriteUser->avatar_path)
                            <img src="{{ asset('storage/' . $favoriteUser->avatar_path) }}" 
                                 alt="アバター" class="w-12 h-12 rounded-full mr-3">
                        @else
                            <div class="w-12 h-12 bg-gray-300 rounded-full mr-3 flex items-center justify-center">
                                <i class="fas fa-user text-gray-600"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ $favoriteUser->name }}</h4>
                            <p class="text-sm text-gray-500">@{{ $favoriteUser->username ?? 'user' . $favoriteUser->id }}</p>
                        </div>
                    </a>
                    
                    <form action="{{ route('favorite.toggle', $favoriteUser) }}" method="POST">
                        @csrf
                        <div class="flex items-center space-x-2">
                            <span class="text-sm text-gray-600">お気に入り</span>
                            <button type="submit" class="toggle-switch active"></button>
                        </div>
                    </form>
                </div>
            @empty
                <div class="text-center py-8">
                    <i class="fas fa-star text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">まだお気に入りユーザーがいません</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ブロックユーザータブ -->
    <div id="blocked-users-content" class="tab-content hidden">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">ブロックユーザー</h3>
            
            @forelse($blockedUsers as $blockedUser)
                <div class="flex items-center justify-between p-4 border-b border-gray-200 last:border-b-0">
                    <div class="flex items-center">
                        @if($blockedUser->avatar_path)
                            <img src="{{ asset('storage/' . $blockedUser->avatar_path) }}" 
                                 alt="アバター" class="w-12 h-12 rounded-full mr-3 opacity-50">
                        @else
                            <div class="w-12 h-12 bg-gray-300 rounded-full mr-3 flex items-center justify-center opacity-50">
                                <i class="fas fa-user text-gray-600"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="font-semibold text-gray-600">{{ $blockedUser->name }}</h4>
                            <p class="text-sm text-gray-400">@{{ $blockedUser->username ?? 'user' . $blockedUser->id }}</p>
                        </div>
                    </div>
                    
                    <form action="{{ route('block.toggle', $blockedUser) }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm"
                                onclick="return confirm('{{ $blockedUser->name }}のブロックを解除しますか？')">
                            ブロック解除
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center py-8">
                    <i class="fas fa-ban text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">ブロックしているユーザーはいません</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
// タブ切り替え機能
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.tab-button');
    const contents = document.querySelectorAll('.tab-content');

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // 全てのタブを非アクティブにする
            tabs.forEach(t => {
                t.classList.remove('active', 'border-blue-500', 'text-blue-600', 'font-semibold');
                t.classList.add('text-gray-500');
            });

            // クリックされたタブをアクティブにする
            this.classList.add('active', 'border-blue-500', 'text-blue-600', 'font-semibold');
            this.classList.remove('text-gray-500');

            // 全てのコンテンツを非表示にする
            contents.forEach(content => content.classList.add('hidden'));

            // 対応するコンテンツを表示する
            const tabId = this.id.replace('-tab', '-content');
            document.getElementById(tabId).classList.remove('hidden');
        });
    });
});

// ユーザーネーム編集機能
function editUsername() {
    document.getElementById('username-display').classList.add('hidden');
    document.getElementById('username-edit').classList.remove('hidden');
    document.getElementById('username-input').focus();
}

function cancelEditUsername() {
    document.getElementById('username-display').classList.remove('hidden');
    document.getElementById('username-edit').classList.add('hidden');
    document.getElementById('username-input').value = '{{ $user->name }}';
}

function saveUsername() {
    const newUsername = document.getElementById('username-input').value;
    if (newUsername.trim() === '') {
        alert('ユーザーネームを入力してください');
        return;
    }
    
    // 簡易実装（実際はAjaxでサーバーに送信）
    alert('ユーザーネーム更新機能は今後実装予定です');
    cancelEditUsername();
}

// アバター変更機能
function uploadAvatar(input) {
    if (input.files && input.files[0]) {
        alert('アバター変更機能は今後実装予定です');
    }
}
</script>