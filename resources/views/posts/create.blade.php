@extends('layouts.app')

@section('title', '投稿作成 - つぶやcool😎')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">新しいつぶやき</h2>
        
        <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- 投稿内容 -->
            <div class="mb-6">
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                    つぶやき内容 <span class="text-red-500">*</span>
                </label>
                <textarea 
                    name="content" 
                    id="content" 
                    rows="4" 
                    maxlength="50"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 resize-none @error('content') border-red-500 @enderror"
                    placeholder="今何してる？（50文字以内）"
                    required>{{ old('content') }}</textarea>
                
                <!-- 文字数カウンター -->
                <div class="flex justify-between mt-2">
                    <span class="text-sm text-gray-500">1文字以上50文字以内</span>
                    <span id="char-count" class="text-sm text-gray-500">0/50</span>
                </div>
                
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 画像アップロード -->
            <div class="mb-6">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    画像を添付（任意）
                </label>
                <div class="flex items-center justify-center w-full">
                    <label for="image" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors duration-200 @error('image') border-red-500 @enderror">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                            <p class="mb-2 text-sm text-gray-500">
                                <span class="font-semibold">クリックして画像を選択</span>
                            </p>
                            <p class="text-xs text-gray-500">PNG、JPEG形式（最大2MB）</p>
                        </div>
                        <input 
                            id="image" 
                            name="image" 
                            type="file" 
                            accept="image/jpeg,image/png" 
                            class="hidden"
                            onchange="previewImage(this)">
                    </label>
                </div>
                
                <!-- 画像プレビュー -->
                <div id="image-preview" class="mt-4 hidden">
                    <div class="relative">
                        <img id="preview-img" src="" alt="プレビュー" class="max-w-full max-h-64 h-auto rounded-lg object-contain border border-gray-200">
                        <button type="button" onclick="removeImage()" 
                                class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm transition-colors duration-200">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <p class="text-sm text-gray-500 mt-2 text-center">選択された画像</p>
                </div>
                
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- ボタン -->
            <div class="flex justify-between space-x-4">
                <a href="{{ route('home') }}" 
                   class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg transition duration-200 text-center">
                    キャンセル
                </a>
                <button 
                    type="submit" 
                    id="submit-btn"
                    class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg transition duration-200 disabled:bg-gray-400 disabled:cursor-not-allowed disabled:hover:bg-gray-400">
                    <span id="submit-text">投稿する</span>
                    <i id="loading-icon" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- 投稿のヒント -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="text-sm font-medium text-blue-800 mb-2">
            <i class="fas fa-lightbulb mr-1"></i>
            投稿のヒント
        </h3>
        <ul class="text-sm text-blue-700 space-y-1">
            <li>• 50文字以内で簡潔につぶやきましょう</li>
            <li>• 画像は任意ですが、投稿をより魅力的にします</li>
            <li>• 不適切な内容の投稿は削除される場合があります</li>
        </ul>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contentTextarea = document.getElementById('content');
    const charCount = document.getElementById('char-count');
    const submitBtn = document.getElementById('submit-btn');
    const submitText = document.getElementById('submit-text');
    const loadingIcon = document.getElementById('loading-icon');
    const form = document.querySelector('form');

    // 文字数カウント機能
    function updateCharCount() {
        const length = contentTextarea.value.length;
        charCount.textContent = length + '/50';
        
        // 文字数に応じて色とボタン状態を変更
        if (length === 0) {
            charCount.className = 'text-sm text-red-500';
            submitBtn.disabled = true;
        } else if (length > 50) {
            charCount.className = 'text-sm text-red-500';
            submitBtn.disabled = true;
        } else {
            charCount.className = 'text-sm text-green-600';
            submitBtn.disabled = false;
        }
    }

    // 初期状態の設定（古い値がある場合に対応）
    updateCharCount();
    
    // リアルタイム文字数更新
    contentTextarea.addEventListener('input', updateCharCount);

    // フォーム送信時のローディング表示
    form.addEventListener('submit', function(e) {
        if (!submitBtn.disabled) {
            submitBtn.disabled = true;
            submitText.textContent = '投稿中...';
            loadingIcon.classList.remove('hidden');
        }
    });

    // ページ離脱時の確認（入力内容がある場合）
    window.addEventListener('beforeunload', function(e) {
        if (contentTextarea.value.trim() !== '' || document.getElementById('image').files.length > 0) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
});

// 画像プレビュー機能
function previewImage(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // ファイルサイズチェック (2MB = 2 * 1024 * 1024 bytes)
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
        
        const reader = new FileReader();
        
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('image-preview').classList.remove('hidden');
        }
        
        reader.onerror = function() {
            alert('画像の読み込みに失敗しました。');
            input.value = '';
        }
        
        reader.readAsDataURL(file);
    }
}

// 画像削除機能
function removeImage() {
    document.getElementById('image').value = '';
    document.getElementById('image-preview').classList.add('hidden');
    document.getElementById('preview-img').src = '';
}

// エラー時の自動フォーカス
@if($errors->has('content'))
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('content').focus();
});
@endif
</script>
@endsection