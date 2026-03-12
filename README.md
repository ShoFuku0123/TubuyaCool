<h1 align="center">TubuyaCool-app</h1>

シンプルなマイクロSNSを目指した Laravel 製の Web アプリケーションです。
ユーザー登録後、テキストと画像付きの投稿を作成し、他の人の投稿に「スキ！」を押したり、
お気に入りユーザー登録・ブロックといったソーシャル機能を楽しめます。

---

## ✨ 主な機能

- ユーザー認証（登録・ログイン・ログアウト）
- 投稿（文章 + 画像）
- 投稿に対する「スキ！」（いいね）機能（トグル式）
- ユーザーのお気に入り登録／解除
- ユーザーのブロック／解除（ブロック時に関連データをクリア）
- タイムライン表示（ログイン時は過去2日分、非ログイン時は1時間分）
- ブロックしたユーザーの投稿はタイムラインに表示しない
- マイページで自身の投稿、いいねした投稿、お気に入り・ブロック一覧を確認
- プロフィールページからアバター画像をアップロード

## 🛠️ 技術スタック

- PHP 8.x
- Laravel 10
- MySQL / SQLite （データベースは `config/database.php` で設定）
- ファイルストレージは `storage/app/public`（`php artisan storage:link` を実行）

## 🚀 セットアップ方法

以下の手順でローカル環境を構築し、GitHub に公開できる状態にします。

1. リポジトリをクローン
	```bash
	git clone https://github.com/あなたのユーザ名/TubuyaCool-app.git
	cd TubuyaCool-app
	```
2. 依存パッケージをインストール
	```bash
	composer install
	npm install && npm run dev   # フロントエンド資産をビルド
	```
3. 環境ファイルを作成・調整
	```bash
	cp .env.example .env
	php artisan key:generate
	# DB接続やメール設定を .env に記述
	```
4. データベースマイグレーション
	```bash
	php artisan migrate
	```
5. ストレージリンク作成（画像アップロード用）
	```bash
	php artisan storage:link
	```
6. 開発サーバ起動
	```bash
	php artisan serve
	```

ブラウザで `http://localhost:8000` にアクセスするとアプリが表示されます。

## 📁 ディレクトリ構成（主要部分）

```
app/Models   ── User, Post, Like, Favorite, Block
app/Http/Controllers
  ├── PostController
  ├── LikeController
  └── UserController
database/migrations  ── ユーザ・投稿・いいね・お気に入り・ブロック用テーブル
resources/views    ── Blade テンプレート
routes/web.php     ── ルーティング定義
``` 

## 📝 ライセンス

MIT ライセンスの下で公開されています。詳細は [LICENSE](LICENSE) をご確認ください。

---

この README は GitHub で公開することを意識して書いてあります。
アプリの拡張やバグ修正、デザインの改善などは自由に行ってください。
楽しんで開発を進めましょう！

