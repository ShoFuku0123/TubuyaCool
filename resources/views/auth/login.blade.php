@extends('layouts.app')

@section('title', 'サインイン - つぶやcool😎')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">サインイン</h2>
            <p class="text-gray-600 mt-2">お帰りなさい！</p>
        </div>
        
        <!-- 一般的なエラーメッセージ -->
        @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                    <span class="text-red-700 text-sm">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" id="login-form">
            @csrf
            
            <!-- メールアドレス -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    メールアドレス <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        value="{{ old('email') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('email') border-red-500 @enderror"
                        placeholder="example@example.com"
                        required
                        autocomplete="email">
                    <i class="fas fa-envelope absolute right-3 top-3.5 text-gray-400"></i>
                </div>
                
                @error('email')
                    <p class="text-red-500 text-sm mt-1 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- パスワード -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-2">
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        パスワード <span class="text-red-500">*</span>
                    </label>
                    <a href="#" class="text-xs text-blue-600 hover:text-blue-800">パスワードを忘れた場合</a>
                </div>
                <div class="relative">
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('password') border-red-500 @enderror"
                        placeholder="パスワードを入力"
                        required
                        autocomplete="current-password">
                    <button 
                        type="button" 
                        onclick="togglePassword()"
                        class="absolute right-3 top-3 text-gray-500 hover:text-gray-700 p-1">
                        <i id="password-icon" class="fas fa-eye"></i>
                    </button>
                </div>
                
                @error('password')
                    <p class="text-red-500 text-sm mt-1 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- ログイン状態を保持 -->
            <div class="mb-8">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <span class="ml-2 text-sm text-gray-600">ログイン状態を保持する</span>
                </label>
            </div>

            <!-- サインインボタン -->
            <div class="mb-6">
                <button 
                    type="submit" 
                    id="submit-btn"
                    class="w-full bg-blue-500 hover:bg-blue-600 disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-bold py-3 px-6 rounded-lg transition duration-200 flex items-center justify-center">
                    <span id="submit-text">サインイン</span>
                    <i id="loading-icon" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                </button>
            </div>
        </form>

        <!-- 区切り線 -->
        <div class="relative my-8">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-4 bg-white text-gray-500">または</span>
            </div>
        </div>

        <!-- サインアップリンク -->
        <div class="text-center">
            <p class="text-sm text-gray-600 mb-4">アカウントをお持ちでない方</p>
            <a href="{{ route('register') }}" 
               class="w-full inline-block bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-6 rounded-lg transition duration-200 text-center">
                新規アカウント作成
            </a>
        </div>
    </div>

    <!-- ヘルプセクション -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="text-sm font-medium text-blue-800 mb-2">
            <i class="fas fa-info-circle mr-1"></i>
            初回ログインの方へ
        </h3>
        <ul class="text-sm text-blue-700 space-y-1">
            <li>• アカウントをお持ちでない場合は「新規アカウント作成」をクリック</li>
            <li>• テスト用のメールアドレスでも登録可能です</li>
            <li>• パスワードは8文字以上で設定してください</li>
        </ul>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('login-form');
    const submitBtn = document.getElementById('submit-btn');
    const submitText = document.getElementById('submit-text');
    const loadingIcon = document.getElementById('loading-icon');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');

    // フォーム送信時の処理
    form.addEventListener('submit', function(e) {
        if (!submitBtn.disabled) {
            submitBtn.disabled = true;
            submitText.textContent = 'サインイン中...';
            loadingIcon.classList.remove('hidden');
        }
    });

    // エンターキーでの送信を改善
    [emailInput, passwordInput].forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                form.submit();
            }
        });
    });

    // フォームの自動完成改善
    if (emailInput.value) {
        passwordInput.focus();
    } else {
        emailInput.focus();
    }
});

function togglePassword() {
    const passwordInput = document.getElementById('password');
    const passwordIcon = document.getElementById('password-icon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.className = 'fas fa-eye-slash';
    } else {
        passwordInput.type = 'password';
        passwordIcon.className = 'fas fa-eye';
    }
}

// エラー時の自動フォーカス
@if($errors->any())
document.addEventListener('DOMContentLoaded', function() {
    const firstErrorField = document.querySelector('.border-red-500');
    if (firstErrorField) {
        firstErrorField.focus();
    }
});
@endif
</script>
@endsection