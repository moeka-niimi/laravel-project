# setup-app-practice

## 概要
COACHTECH 教材 Tutorial 9-1「環境構築ハンズオン」で作成した成果物です。
Laravel Sail と Docker を使って、Tutorial 9〜10 のハンズオンで使う開発環境を構築しました。

## 使用技術
- PHP 8.x
- Laravel 10.x
- Laravel Sail（Docker Compose）
- MySQL, phpMyAdmin


## 学んだこと
- ルーティングの定義(routes/web.php)
・コントローラーの作成（GreetingController.php）・入力フォームの作成(greeting/form.blade.php)・結果画面の作成（greeting/result/blade.php）・ブラウザで確認（http://localhost/greeting）の流れ

- ディレクトリの構成、コマンドの実行場所を意識しながら環境を動かす手順

## 動作確認
1. プロジェクトディレクトリで Sail を起動する（`./vendor/bin/sail up -d`）
2. ブラウザで `http://localhost` にアクセスし、Laravel のウェルカムページが表示されることを確認する
3. ブラウザで `http://localhost:8080` にアクセスし、phpMyAdmin の画面とデータベースが表示されることを確認する
4. 作業後は `./vendor/bin/sail down` でコンテナを停止する