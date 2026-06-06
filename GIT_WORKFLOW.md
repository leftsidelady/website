# Git / GitHub 運用メモ

このサイトを更新していくときの基本手順です。

## 1. 変更状況を見る

```bash
git status
```

## 2. 変更をステージする

```bash
git add .
```

## 3. コミットする

```bash
git commit -m "サイト初期実装"
```

2回目以降は、内容に合わせてメッセージを変えます。

```bash
git commit -m "トップページのスクロール演出を調整"
git commit -m "本棚ページの紹介文を追加"
git commit -m "note記事カードを更新"
```

## 4. GitHub に送る

GitHubで空のリポジトリを作ったあと、表示されるURLを使います。

```bash
git remote add origin https://github.com/USER_NAME/REPOSITORY_NAME.git
git push -u origin main
```

2回目以降は、基本的にこれだけです。

```bash
git push
```

## コミットに入れないもの

`.gitignore` で以下を除外しています。

- `node_modules/`
- `.next/`
- `.env`
- ログファイル
- エディタ設定

これらは自動生成されたり、個人環境に依存したりするため、GitHubには送らない方が安全です。
