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
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 resize-none"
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
                    <label for="image" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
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
                    <img id="preview-img" src="" alt="プレビュー" class="max-w-full max-h-64 h-auto rounded-lg object-contain">
                    <button type="button" onclick="removeImage()" class="mt-2 text-red-500 text-sm hover:text-red-700">
                        画像を削除
                    </button>
                </div>
                
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- ボタン -->
            <div class="flex justify-between">
                <a href="{{ route('home') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition duration-200">
                    キャンセル
                </a>
                <button 
                    type="submit" 
                    id="submit-btn"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-lg transition duration-200 disabled:bg-gray-400 disabled:cursor-not-allowed">
                    投稿する
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contentTextarea = document.getElementById('content');
    const charCount = document.getElementById('char-count');
    const submitBtn = document.getElementById('submit-btn');

    // 文字数カウント機能
    function updateCharCount() {
        const length = contentTextarea.value.length;
        charCount.textContent = length + '/50';
        
        // 文字数に応じて色を変更
        if (length === 0) {
            charCount.className = 'text-sm text-red-500';
            submitBtn.disabled = true;
        } else if (length > 50) {
            charCount.className = 'text-sm text-red-500';
            submitBtn.disabled = true;
        } else {
            charCount.className = 'text-sm text-gray-500';
            submitBtn.disabled = false;
        }
    }

    // 初期状態の設定
    updateCharCount();
    
    // リアルタイム文字数更新
    contentTextarea.addEventListener('input', updateCharCount);
});

// 画像プレビュー機能
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('image-preview').classList.remove('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// 画像削除機能
function removeImage() {
    document.getElementById('image').value = '';
    document.getElementById('image-preview').classList.add('hidden');
    document.getElementById('preview-img').src = '';
}
</script>