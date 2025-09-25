<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'つぶやcool😎')</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome (ハートアイコンなどに使用) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* カスタムスタイル */
        .heart-liked {
            color: #fbbf24; /* 黄色 */
        }
        .heart-unliked {
            color: #9ca3af; /* グレー */
        }
        
        /* トグルスイッチのスタイル */
        .toggle-switch {
            position: relative;
            width: 60px;
            height: 30px;
            background: #ccc;
            border-radius: 15px;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .toggle-switch.active {
            background: #4ade80;
        }
        
        .toggle-switch::before {
            content: '';
            position: absolute;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: white;
            top: 2px;
            left: 2px;
            transition: 0.3s;
        }
        
        .toggle-switch.active::before {
            left: 32px;
        }
        
        /* レイヤー順序の修正 */
        header {
            position: relative;
            z-index: 1000;
        }
        
        main {
            position: relative;
            z-index: 100;
        }
        
        footer {
            position: relative;
            z-index: 100;
        }
        
        /* フラッシュメッセージを最前面に */
        .flash-messages {
            position: relative;
            z-index: 999;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- ヘッダー -->
    <header class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div>
                    <a href="{{ route('home') }}" class="text-2xl font-bold">つぶやcool😎</a>
                </div>
                
                <nav class="flex items-center space-x-4">
                    @auth
                        <!-- サインイン済みの場合 -->
                        <a href="{{ route('home') }}" class="hover:text-blue-200">ホーム</a>
                        <a href="{{ route('post.create') }}" class="bg-green-500 hover:bg-green-600 px-3 py-1 rounded">投稿する</a>
                        <a href="{{ route('mypage') }}" class="hover:text-blue-200">マイページ</a>
                        
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-blue-200">サインアウト</button>
                        </form>
                    @else
                        <!-- 未サインインの場合 -->
                        <a href="{{ route('login') }}" class="bg-green-500 hover:bg-green-600 px-3 py-1 rounded">サインイン</a>
                        <a href="{{ route('register') }}" class="bg-yellow-500 hover:bg-yellow-600 px-3 py-1 rounded">サインアップ</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <!-- メインコンテンツ -->
    <main class="container mx-auto px-4 py-6 flex-1">
        <!-- フラッシュメッセージ -->
        <div class="flash-messages">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif
            
            @if(session('info'))
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                    {{ session('info') }}
                </div>
            @endif
        </div>

        <!-- ページ固有のコンテンツ -->
        @yield('content')
    </main>

    <!-- フッター -->
    <footer class="bg-gray-800 text-white text-center py-4 mt-8">
        <p>&copy; 2025 つぶやcool😎. All rights reserved.</p>
    </footer>

    <!-- JavaScript -->
    <script>
        // 10秒後に更新ボタンを表示する機能
        let lastUpdate = Date.now();
        
        function showUpdateButton() {
            const updateBtn = document.getElementById('update-button');
            if (updateBtn) {
                updateBtn.style.display = 'block';
                updateBtn.classList.add('fade-in');
            }
        }
        
        // ページ読み込み後10秒で更新ボタンを表示
        setTimeout(showUpdateButton, 10000);
        
        // CSS animation for fade-in
        const style = document.createElement('style');
        style.textContent = `
            .fade-in {
                animation: fadeIn 0.5s ease-in;
            }
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>