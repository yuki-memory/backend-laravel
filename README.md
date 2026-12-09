# backend-laravel

PH31 課題09「Laravelプロジェクト作成」の提出用プロジェクトです。
レシピアプリのバックエンドを Laravel で構築するための学習用プロジェクトです。

## 環境

- PHP 8.5.13（8.5.12 からセキュリティ修正版へアップデートして使用）
- Laravel Framework 13.46.0
- Composer 2.11.3
- Docker / Docker Compose（開発環境）
- データベース: SQLite

## セットアップ

Docker を使う場合:

```bash
docker compose up -d --build
```

起動後、http://127.0.0.1:8000/ でトップページが表示されます。

ローカル PHP を使う場合:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

※ `.env` ファイル自体は機密事項のため、このリポジトリには含まれていません。

## 実装済みの内容

- `composer create-project` による Laravel プロジェクト作成
- ルーティング（`routes/web.php`）
  - `GET /` トップページ（レシピアプリのリンク集）
  - `GET /about` アプリ紹介
  - `GET /admin/recipes` レシピ一覧
  - `GET /admin/recipes/search?keyword=` キーワード検索（クエリパラメータ）
  - `GET /admin/recipes/{id}` レシピ詳細（数値のみ許可）

## 動作確認済み

- `php artisan -V` → Laravel Framework 13.46.0
- `php artisan key:generate` → 正常完了
- `php artisan route:list` → 上記ルートを表示
- 各 URL へのアクセスで想定どおりの文字列が返ること、不正な ID では 404 になることを確認
- `composer audit` → 脆弱性アドバイザリなし

## AI の活用について

開発環境の構築（Docker）と動作確認の手順整理に AI アシスタントを活用し、生成された設定やコードは内容を確認したうえで採用しています。
