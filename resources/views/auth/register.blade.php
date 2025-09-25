@extends('layouts.app')

@section('title', 'サインアップ - つぶやcool😎')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">新規アカウント作成</h2>
            <p class="text-gray-600 mt-2">つぶやcool😎へようこそ</p>
        </div>
        
        <form action="{{ route('register') }}" method="POST" id="register-form">
            @csrf
            
            <!-- ユーザーネーム -->
            <div class="mb-6">
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                    ユーザーネーム <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input 
                        type="text" 
                        name="username" 
                        id="username" 
                        value="{{ old('username') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors @error('username') border-red-500 @enderror"
                        placeholder="例: つぶやき太郎"
                        required>
                    <i class="fas fa-user absolute right-3 top-3.5 text-gray-400"></i>
                </div>
                <p class="text-xs text-gray-500 mt-1">プロフィールに表示される名前です</p>
                
                @error('username')
                    <p class="text-red-500 text-sm mt-1 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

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
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors @error('email') border-red-500 @enderror"
                        placeholder="example@example.com"
                        required>
                    <i class="fas fa-envelope absolute right-3 top-3.5 text-gray-400"></i>
                </div>
                <p class="text-xs text-gray-500 mt-1">ログイン時に使用します</p>
                
                @error('email')
                    <p class="text-red-500 text-sm mt-1 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- パスワード -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    パスワード <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors @error('password') border-red-500 @enderror"
                        placeholder="8文字以上のパスワード"
                        required
                        minlength="8">
                    <button 
                        type="button" 
                        onclick="togglePassword('password', 'password-icon')"
                        class="absolute right-3 top-3 text-gray-500 hover:text-gray-700 p-1">
                        <i id="password-icon" class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="mt-2">
                    <div class="flex items-center text-xs">
                        <span class="text-gray-500">強度: </span>
                        <div id="password-strength" class="ml-2 px-2 py-1 rounded text-xs font-medium">未入力</div>
                    </div>
                </div>
                
                @error('password')
                    <p class="text-red-500 text-sm mt-1 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- パスワード確認 -->
            <div class="mb-8">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    パスワード確認 <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        name="password_confirmation" 
                        id="password_confirmation" 
                        class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                        placeholder="同じパスワードをもう一度"
                        required>
                    <button 
                        type="button" 
                        onclick="togglePassword('password_confirmation', 'password-confirm-icon')"
                        class="absolute right-3 top-3 text-gray-500 hover:text-gray-700 p-1">
                        <i id="password-confirm-icon" class="fas fa-eye"></i>
                    </button>
                </div>
                <div id="password-match-message" class="mt-1 text-sm hidden"></div>
            </div>

            <!-- サインアップボタン -->
            <div class="mb-6">
                <button 
                    type="submit" 
                    id="submit-btn"
                    class="w-full bg-green-500 hover:bg-green-600 disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-bold py-3 px-6 rounded-lg transition duration-200 flex items-center justify-center">
                    <span id="submit-text">アカウントを作成</span>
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

        <!-- ログインリンク -->
        <div class="text-center">
            <p class="text-sm text-gray-600 mb-4">既にアカウントをお持ちの方</p>
            <a href="{{ route('login') }}" 
               class="w-full inline-block bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg transition duration-200 text-center">
                サインイン
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('register-form');
    const password = document.getElementById('password');
    const passwordConfirm = document.getElementById('password_confirmation');
    const passwordStrength = document.getElementById('password-strength');
    const passwordMatchMessage = document.getElementById('password-match-message');
    const submitBtn = document.getElementById('submit-btn');
    const submitText = document.getElementById('submit-text');
    const loadingIcon = document.getElementById('loading-icon');

    // パスワード強度チェック
    function checkPasswordStrength(password) {
        if (password.length === 0) {
            return { score: 0, text: '未入力', class: 'bg-gray-200 text-gray-600' };
        }
        
        let score = 0;
        if (password.length >= 8) score++;
        if (/[a-z]/.test(password)) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;

        if (score < 2) return { score, text: '弱い', class: 'bg-red-200 text-red-700' };
        if (score < 4) return { score, text: '普通', class: 'bg-yellow-200 text-yellow-700' };
        return { score, text: '強い', class: 'bg-green-200 text-green-700' };
    }

    // パスワード入力時の処理
    password.addEventListener('input', function() {
        const strength = checkPasswordStrength(this.value);
        passwordStrength.textContent = strength.text;
        passwordStrength.className = `ml-2 px-2 py-1 rounded text-xs font-medium ${strength.class}`;
        checkPasswordMatch();
    });

    // パスワード確認の処理
    function checkPasswordMatch() {
        const matchDiv = passwordMatchMessage;
        
        if (passwordConfirm.value === '') {
            matchDiv.classList.add('hidden');
            passwordConfirm.setCustomValidity('');
            return;
        }
        
        matchDiv.classList.remove('hidden');
        
        if (password.value === passwordConfirm.value) {
            matchDiv.textContent = 'パスワードが一致しています';
            matchDiv.className = 'mt-1 text-sm text-green-600 flex items-center';
            matchDiv.innerHTML = '<i class="fas fa-check-circle mr-1"></i>パスワードが一致しています';
            passwordConfirm.setCustomValidity('');
        } else {
            matchDiv.textContent = 'パスワードが一致しません';
            matchDiv.className = 'mt-1 text-sm text-red-600 flex items-center';
            matchDiv.innerHTML = '<i class="fas fa-times-circle mr-1"></i>パスワードが一致しません';
            passwordConfirm.setCustomValidity('パスワードが一致しません');
        }
    }

    passwordConfirm.addEventListener('input', checkPasswordMatch);

    // フォーム送信時の処理
    form.addEventListener('submit', function(e) {
        if (!submitBtn.disabled) {
            submitBtn.disabled = true;
            submitText.textContent = '作成中...';
            loadingIcon.classList.remove('hidden');
        }
    });
});

function togglePassword(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const passwordIcon = document.getElementById(iconId);
    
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