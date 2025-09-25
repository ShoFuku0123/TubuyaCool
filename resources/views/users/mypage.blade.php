@extends('layouts.app')

@section('title', 'マイページ - つぶやcool😎')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- プロフィール編集セクション -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">プロフィール</h2>
            <div class="flex space-x-2">
                <button onclick="exportData()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                    <i class="fas fa-download mr-1"></i>データエクスポート
                </button>
                <button onclick="showSettings()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm">
                    <i class="fas fa-cog mr-1"></i>設定
                </button>
            </div>
        </div>
        
        <div class="flex flex-col md:flex-row items-start md:items-center space-y-4 md:space-y-0 md:space-x-8">
            <!-- アバター（クリックで変更可能） -->
            <div class="flex-shrink-0">
                <div class="relative group">
                    @if($user->avatar_path)
                        <img id="avatar-preview" src="{{ asset('storage/' . $user->avatar_path) }}" 
                             alt="アバター" class="w-32 h-32 rounded-full cursor-pointer hover:opacity-80 transition-opacity border-4 border-gray-200" 
                             onclick="document.getElementById('avatar-input').click()">
                    @else
                        <div id="avatar-preview" class="w-32 h-32 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center cursor-pointer hover:from-blue-500 hover:to-purple-600 transition-colors border-4 border-gray-200" 
                             onclick="document.getElementById('avatar-input').click()">
                            <i class="fas fa-user text-white text-4xl"></i>
                        </div>
                    @endif
                    
                    <!-- カメラアイコンオーバーレイ -->
                    <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 rounded-full opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer"
                         onclick="document.getElementById('avatar-input').click()">
                        <i class="fas fa-camera text-white text-2xl"></i>
                    </div>
                    
                    <!-- オンラインステータス -->
                    <div class="absolute bottom-2 right-2 w-6 h-6 bg-green-500 border-2 border-white rounded-full"></div>
                </div>
                
                <form id="avatar-form" action="{{ route('user.updateAvatar') }}" method="POST" enctype="multipart/form-data" class="hidden">
                    @csrf
                    <input type="file" id="avatar-input" name="avatar" accept="image/jpeg,image/png" onchange="uploadAvatar(this)">
                </form>
                <p class="text-xs text-gray-500 mt-3 text-center">クリックで変更</p>
            </div>
            
            <!-- ユーザー情報 -->
            <div class="flex-1">
                <!-- ユーザーネーム（クリックで編集可能） -->
                <div class="mb-4">
                    <div id="username-display" class="flex items-center group cursor-pointer" onclick="editUsername()">
                        <h3 class="text-3xl font-bold text-gray-800 group-hover:text-blue-600 transition-colors">
                            {{ $user->name }}
                        </h3>
                        <i class="fas fa-edit text-gray-400 group-hover:text-blue-600 text-lg ml-3 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </div>
                    
                    <div id="username-edit" class="hidden">
                        <div class="flex items-center space-x-3">
                            <input type="text" id="username-input" value="{{ $user->name }}" 
                                   class="text-2xl font-bold border-2 border-blue-500 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            <button onclick="saveUsername()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm flex items-center">
                                <i class="fas fa-check mr-1"></i>保存
                            </button>
                            <button onclick="cancelEditUsername()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm flex items-center">
                                <i class="fas fa-times mr-1"></i>キャンセル
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-2">
                    <p class="text-xl text-gray-600 flex items-center">
                        <i class="fas fa-at text-gray-400 mr-2"></i>
                        {{ $user->username ?? 'user' . $user->id }}
                    </p>
                    <p class="text-gray-500 flex items-center">
                        <i class="fas fa-calendar text-gray-400 mr-2"></i>
                        {{ $user->created_at->format('Y年m月') }}に参加
                    </p>
                    <p class="text-gray-500 flex items-center">
                        <i class="fas fa-envelope text-gray-400 mr-2"></i>
                        {{ $user->email }}
                    </p>
                </div>

                <!-- 統計情報 -->
                <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-blue-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $myPosts->count() }}</div>
                        <div class="text-sm text-blue-800">投稿</div>
                    </div>
                    <div class="bg-yellow-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-yellow-600">{{ $likedPosts->count() }}</div>
                        <div class="text-sm text-yellow-800">いいね</div>
                    </div>
                    <div class="bg-green-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $favoriteUsers->count() }}</div>
                        <div class="text-sm text-green-800">お気に入り</div>
                    </div>
                    <div class="bg-red-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-red-600">{{ $blockedUsers->count() }}</div>
                        <div class="text-sm text-red-800">ブロック</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- タブメニュー -->
    <div class="mb-6">
        <div class="flex flex-wrap border-b bg-white rounded-t-lg shadow-md overflow-hidden">
            <button id="my-posts-tab" class="tab-button active flex-1 px-6 py-4 border-b-2 border-blue-500 text-blue-600 font-semibold flex items-center justify-center">
                <i class="fas fa-comments mr-2"></i>
                <span class="hidden sm:inline">マイ投稿</span>
                <span class="bg-blue-100 text-blue-800 text-xs rounded-full px-2 py-1 ml-2">{{ $myPosts->count() }}</span>
            </button>
            <button id="liked-posts-tab" class="tab-button flex-1 px-6 py-4 text-gray-500 hover:text-gray-700 flex items-center justify-center">
                <i class="fas fa-heart mr-2"></i>
                <span class="hidden sm:inline">いいね</span>
                <span class="bg-gray-100 text-gray-800 text-xs rounded-full px-2 py-1 ml-2">{{ $likedPosts->count() }}</span>
            </button>
            <button id="favorite-users-tab" class="tab-button flex-1 px-6 py-4 text-gray-500 hover:text-gray-700 flex items-center justify-center">
                <i class="fas fa-star mr-2"></i>
                <span class="hidden sm:inline">お気に入り</span>
                <span class="bg-gray-100 text-gray-800 text-xs rounded-full px-2 py-1 ml-2">{{ $favoriteUsers->count() }}</span>
            </button>
            <button id="blocked-users-tab" class="tab-button flex-1 px-6 py-4 text-gray-500 hover:text-gray-700 flex items-center justify-center">
                <i class="fas fa-ban mr-2"></i>
                <span class="hidden sm:inline">ブロック</span>
                <span class="bg-gray-100 text-gray-800 text-xs rounded-full px-2 py-1 ml-2">{{ $blockedUsers->count() }}</span>
            </button>
        </div>
    </div>

    <!-- マイ投稿タブ -->
    <div id="my-posts-content" class="tab-content">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-800">あなたの投稿</h3>
                <a href="{{ route('post.create') }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-plus mr-2"></i>新しい投稿
                </a>
            </div>
            
            @forelse($myPosts as $post)
                <div class="border border-gray-200 rounded-lg p-6 mb-4 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-3">
                        <div class="text-sm text-gray-500 flex items-center">
                            <i class="fas fa-clock mr-1"></i>
                            {{ $post->created_at->format('Y年m月d日 H:i') }}
                        </div>
                        <div class="flex space-x-2">
                            <button onclick="editPost({{ $post->id }})" class="text-blue-500 hover:text-blue-700 text-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('post.destroy', $post) }}" method="POST" 
                                  onsubmit="return confirm('この投稿を削除しますか？')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <p class="text-gray-800 mb-4 leading-relaxed">{{ $post->content }}</p>
                    
                    @if($post->image_path)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $post->image_path) }}" 
                                alt="投稿画像" class="max-w-full max-h-96 h-auto rounded-lg object-contain border border-gray-200">
                        </div>
                    @endif
                    
                    <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                            <span class="flex items-center">
                                <i class="fas fa-heart text-red-500 mr-1"></i>
                                {{ $post->likes->count() }} いいね
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-eye text-gray-400 mr-1"></i>
                                表示回数: 未実装
                            </span>
                        </div>
                        <button onclick="sharePost({{ $post->id }})" class="text-gray-500 hover:text-blue-500">
                            <i class="fas fa-share"></i>
                        </button>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <i class="fas fa-comments text-6xl text-gray-300 mb-4"></i>
                    <h4 class="text-xl font-semibold text-gray-600 mb-2">まだ投稿がありません</h4>
                    <p class="text-gray-500 mb-6">最初の投稿を作成して、あなたの考えを共有しましょう！</p>
                    <a href="{{ route('post.create') }}" 
                       class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>最初の投稿をする
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Likeした投稿タブ -->
    <div id="liked-posts-content" class="tab-content hidden">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-6">いいねした投稿</h3>
            
            @forelse($likedPosts as $post)
                <div class="border border-gray-200 rounded-lg p-6 mb-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3">
                        <a href="{{ route('user.show', $post->user) }}" class="flex items-center hover:opacity-80">
                            @if($post->user->avatar_path)
                                <img src="{{ asset('storage/' . $post->user->avatar_path) }}" 
                                     alt="アバター" class="w-10 h-10 rounded-full mr-3">
                            @else
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full mr-3 flex items-center justify-center">
                                    <i class="fas fa-user text-white text-sm"></i>
                                </div>
                            @endif
                            <div>
                                <span class="font-semibold text-gray-800">{{ $post->user->name }}</span>
                                <p class="text-sm text-gray-500">@{{ $post->user->username ?? 'user' . $post->user->id }}</p>
                            </div>
                        </a>
                        <div class="text-sm text-gray-500">
                            {{ $post->created_at->format('Y/m/d H:i') }}
                        </div>
                    </div>
                    
                    <p class="text-gray-800 mb-4 leading-relaxed">{{ $post->content }}</p>
                    
                    @if($post->image_path)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $post->image_path) }}" 
                                alt="投稿画像" class="max-w-full max-h-96 h-auto rounded-lg object-contain border border-gray-200">
                        </div>
                    @endif

                    <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                        <form action="{{ route('like.store', $post) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="flex items-center space-x-1 text-red-500 hover:text-red-600">
                                <i class="fas fa-heart"></i>
                                <span class="text-sm">{{ $post->likes->count() }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <i class="fas fa-heart text-6xl text-gray-300 mb-4"></i>
                    <h4 class="text-xl font-semibold text-gray-600 mb-2">まだいいねした投稿がありません</h4>
                    <p class="text-gray-500">気に入った投稿にいいねをして、後で見返してみましょう！</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- お気に入りユーザータブ -->
    <div id="favorite-users-content" class="tab-content hidden">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-6">お気に入りユーザー</h3>
            
            @forelse($favoriteUsers as $favoriteUser)
                <div class="flex items-center justify-between p-6 border border-gray-200 rounded-lg mb-4 hover:shadow-md transition-shadow">
                    <a href="{{ route('user.show', $favoriteUser) }}" class="flex items-center hover:opacity-80">
                        @if($favoriteUser->avatar_path)
                            <img src="{{ asset('storage/' . $favoriteUser->avatar_path) }}" 
                                 alt="アバター" class="w-16 h-16 rounded-full mr-4">
                        @else
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full mr-4 flex items-center justify-center">
                                <i class="fas fa-user text-white text-xl"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="font-semibold text-gray-800 text-lg">{{ $favoriteUser->name }}</h4>
                            <p class="text-gray-500">@{{ $favoriteUser->username ?? 'user' . $favoriteUser->id }}</p>
                            <p class="text-sm text-gray-400 mt-1">{{ $favoriteUser->created_at->format('Y年m月') }}に参加</p>
                        </div>
                    </a>
                    
                    <form action="{{ route('favorite.toggle', $favoriteUser) }}" method="POST">
                        @csrf
                        <div class="flex items-center space-x-3">
                            <span class="text-sm text-gray-600">お気に入り</span>
                            <button type="submit" class="toggle-switch active"></button>
                        </div>
                    </form>
                </div>
            @empty
                <div class="text-center py-12">
                    <i class="fas fa-star text-6xl text-gray-300 mb-4"></i>
                    <h4 class="text-xl font-semibold text-gray-600 mb-2">まだお気に入りユーザーがいません</h4>
                    <p class="text-gray-500">気になるユーザーをお気に入りに追加してみましょう！</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ブロックユーザータブ -->
    <div id="blocked-users-content" class="tab-content hidden">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-6">ブロックユーザー</h3>
            
            @forelse($blockedUsers as $blockedUser)
                <div class="flex items-center justify-between p-6 border border-gray-200 rounded-lg mb-4 bg-gray-50">
                    <div class="flex items-center">
                        @if($blockedUser->avatar_path)
                            <img src="{{ asset('storage/' . $blockedUser->avatar_path) }}" 
                                 alt="アバター" class="w-16 h-16 rounded-full mr-4 opacity-50 grayscale">
                        @else
                            <div class="w-16 h-16 bg-gray-400 rounded-full mr-4 flex items-center justify-center opacity-50">
                                <i class="fas fa-user text-white text-xl"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="font-semibold text-gray-600 text-lg">{{ $blockedUser->name }}</h4>
                            <p class="text-gray-400">@{{ $blockedUser->username ?? 'user' . $blockedUser->id }}</p>
                            <p class="text-sm text-gray-400 mt-1">ブロック中</p>
                        </div>
                    </div>
                    
                    <form action="{{ route('block.toggle', $blockedUser) }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg text-sm flex items-center"
                                onclick="return confirm('{{ $blockedUser->name }}のブロックを解除しますか？')">
                            <i class="fas fa-unlock mr-2"></i>ブロック解除
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center py-12">
                    <i class="fas fa-ban text-6xl text-gray-300 mb-4"></i>
                    <h4 class="text-xl font-semibold text-gray-600 mb-2">ブロックしているユーザーはいません</h4>
                    <p class="text-gray-500">快適な環境を維持するために、必要に応じてユーザーをブロックできます。</p>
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
    document.getElementById('username-input').select();
}

function cancelEditUsername() {
    document.getElementById('username-display').classList.remove('hidden');
    document.getElementById('username-edit').classList.add('hidden');
    document.getElementById('username-input').value = '{{ $user->name }}';
}

function saveUsername() {
    const newUsername = document.getElementById('username-input').value.trim();
    if (newUsername === '') {
        alert('ユーザーネームを入力してください');
        return;
    }
    
    if (newUsername === '{{ $user->name }}') {
        cancelEditUsername();
        return;
    }
    
    // 実装予定の機能
    alert('ユーザーネーム更新機能は今後実装予定です\n新しい名前: ' + newUsername);
    cancelEditUsername();
}

// アバター変更機能
function uploadAvatar(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // ファイルサイズチェック (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('画像サイズは2MB以下にしてください。');
            input.value = '';
            return;
        }
        
        // ファイルタイプチェック
        if (!file.type.match(/^image\/(jpeg|png)$/)) {
            alert('JPEG またはPNG形式の画像を選択してください。');
            input.value = '';
            return;
        }
        
        // プレビュー表示
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatar-preview').innerHTML = 
                `<img src="${e.target.result}" alt="プレビュー" class="w-32 h-32 rounded-full object-cover border-4 border-gray-200">`;
        };
        reader.readAsDataURL(file);
        
        // フォームを送信
        if (confirm('このアバターに変更しますか？')) {
            document.getElementById('avatar-form').submit();
        } else {
            input.value = '';
            // 元のアバターに戻す
            @if($user->avatar_path)
                document.getElementById('avatar-preview').innerHTML = 
                    `<img src="{{ asset('storage/' . $user->avatar_path) }}" alt="アバター" class="w-32 h-32 rounded-full object-cover border-4 border-gray-200">`;
            @else
                document.getElementById('avatar-preview').innerHTML = 
                    `<div class="w-32 h-32 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center border-4 border-gray-200">
                        <i class="fas fa-user text-white text-4xl"></i>
                    </div>`;
            @endif
        }
    }
}

// その他の機能（実装予定）
function editPost(postId) {
    alert('投稿編集機能は今後実装予定です\n投稿ID: ' + postId);
}

function sharePost(postId) {
    alert('投稿共有機能は今後実装予定です\n投稿ID: ' + postId);
}

function exportData() {
    alert('データエクスポート機能は今後実装予定です');
}

function showSettings() {
    alert('設定画面は今後実装予定です');
}
</script>
@endsection