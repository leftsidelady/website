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

## GitHub Actionsによる監査と公開

GitHubの`production` Environmentに、次のSecretsを登録します。

```text
HETEML_FTP_HOST
HETEML_FTP_USERNAME
HETEML_FTP_PASSWORD
```

最初に`Audit heteml server`を手動実行し、サーバー内のファイル一覧を確認します。監査結果は14日間のArtifactとして保存されます。

監査後に`Deploy to heteml`を手動実行します。このワークフローはテスト成功後、`public_html/`を公開フォルダへ、`src/`を非公開アプリケーションフォルダへ同期し、全公開URLがHTTP 200を返すことを確認します。

`config/`と`storage/`は自動同期の対象外です。本番データベース設定と投稿画像をGitHubの内容で上書きしません。初回確認が完了するまでは、pushによる自動実行を有効にしません。

初回監査で確認した旧配置の重複（非公開フォルダ直下の`bootstrap.php`、`css/`、`js/`、`uploads/`、`views/`）は、デプロイ時に削除します。正規配置は`src/`と`storage/uploads/`です。

ダイアリー機能を利用する場合は、同じEnvironmentへ`HETEML_DB_PASSWORD`と`LEFTWINDOW_ADMIN_PASSWORD`も登録します。デプロイ時に本番専用のDB設定、テーブル、管理者`leftsidelady`が作成されます。セットアップ用の一時ファイルは初期化直後に削除され、管理者パスワードそのものは保存されません。

管理画面は`https://leftsidelady.com/admin/`です。デプロイのたびに管理者のパスワードハッシュは`LEFTWINDOW_ADMIN_PASSWORD`の内容へ更新されます。

## 現在の実装範囲

- トップページとレスポンシブ表示
- シンプルな線画の窓
- 端末時刻による朝・昼・夕方・夜の切り替え
- 日付に基づき、ときどき表示される雨
- MySQL初期スキーマ
- 本番パスワードをGit管理から除外する設定

note自動取得は次の実装段階です。BBSは誰でも親投稿へ返信でき、通常投稿を即時公開します。明確な宣伝投稿は自動隔離し、判断が必要な投稿だけを保留一覧へ送ります。ミュージアムの写真原本は非公開の`storage/uploads/museum/`へ保存し、専用の画像配信処理から公開します。写真コメントにもBBS相当の自動判定を適用します。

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
