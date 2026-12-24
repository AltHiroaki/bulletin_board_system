# 掲示板

PHP と MySQL で作った、ログイン機能付きの掲示板です。

## できること

- ユーザー登録、ログイン、ログアウト
- コメントの投稿と一覧表示
- 自分のコメントの編集
- いいね

## 必要なもの

- PHP（mysqli 拡張）
- MySQL（データベース `test`、ユーザー `intern`）
- Composer（マイグレーションに使う Phinx のため）

開発環境は Vagrant（Ubuntu 22.04）で作れます。`src/` が `/var/www/html` に、ポート 80 がホストの 8080 に割り当てられます。
PHP、MySQL、Web サーバーは仮想マシンの中に別途インストールしてください。

## データベースの準備

文字コードが utf8mb4 のデータベースを用意してから、テーブルを作ります。

```bash
composer install
cd my_db
../vendor/bin/phinx migrate -e develop
```

## 動かし方

すべてのリクエストを `src/index.php` に渡します。手元で試すときは、PHP の組み込みサーバーを使えます。

```bash
php -S localhost:8000 -t src src/index.php
```

`http://localhost:8000/login` を開きます。Apache などを使う場合は、存在しないパスを `index.php` に渡す設定が必要です。

## URL

| パス | メソッド | 内容 |
| --- | --- | --- |
| `/newUser` | GET, POST | ユーザー登録 |
| `/login` | GET, POST | ログイン |
| `/logout` | GET, POST | ログアウト（実行は POST のみ） |
| `/table` | GET | コメント一覧と投稿フォーム |
| `/comment` | POST | コメントの投稿 |
| `/commentEdit` | POST | 自分のコメントの編集 |
| `/good` | POST | いいね |
