# 左側の窓 / leftside - window

個人サイト「左側の窓」のソースコードです。公開先はムームーサーバー、実行環境はPHP 8.4（モジュール版）とMySQL 8.4です。

## ディレクトリ

- `public_html/` — Webで公開するファイル
- `src/` — 表示部品とPHP共通処理
- `config/` — データベース設定のひな型
- `database/schema.sql` — 初期テーブル定義
- `storage/uploads/` — 投稿画像（Git管理外）
- `scripts/build-muumuu-package.sh` — FTPS転送用パッケージの作成

## 本番用データベース設定

`config/database.example.php`を`config/database.local.php`として複製し、パスワードだけを入力します。`database.local.php`はGitの管理対象外です。

```php
'password' => 'ムームーサーバーで設定したパスワード',
```

パスワードをGitHub、チャット、スクリーンショットへ載せないでください。

## ムームーサーバーへの配置

次のコマンドで`outputs/muumuu/`に転送用ファイルを作成します。

```sh
sh scripts/build-muumuu-package.sh
```

FTPSで`outputs/muumuu/web/`の中身を、サーバーの`/web/`へ転送します。

```text
outputs/muumuu/web/leftsidelady.com/  → /web/leftsidelady.com/
outputs/muumuu/web/_leftwindow_app/  → /web/_leftwindow_app/
```

`_leftwindow_app`は公開フォルダの外に置くため、設定とアップロード元画像をWebから直接参照されません。

## 現在の実装範囲

- トップページとレスポンシブ表示
- シンプルな線画の窓
- 端末時刻による朝・昼・夕方・夜の切り替え
- 日付に基づき、ときどき表示される雨
- MySQL初期スキーマ
- 本番パスワードをGit管理から除外する設定

ダイアリー、掲示板、ミュージアム、管理画面、note自動取得は次の実装段階です。

## 確認

PHPがインストールされた環境では次を実行します。

```sh
find public_html src config -name '*.php' -exec php -l {} \;
php -S 127.0.0.1:8080 -t public_html
```

リポジトリの構造テストは次で実行できます。

```sh
node --test tests/php-site-structure.test.mjs
```
