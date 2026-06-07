# 午前5時に愛を込めて、

左側の女さんの個人サイトです。

資料の「朝の書斎」「手紙」「読書」「30秒ラジオ」「インターネット散歩」をもとに、自己紹介を直接見せるよりも、家の中を巡りながら少しずつ人柄に触れる体験として設計しています。

## 技術構成

- Next.js
- TypeScript
- Tailwind CSS
- Framer Motion
- lucide-react

## 起動

```bash
npm install
npm run dev
```

開発サーバーは `http://localhost:3000` で起動します。
もし3000番ポートが他のアプリで使われている場合は、別ポートへ自動変更せずにエラーになります。

この環境では `npm` / `npx` が見つからなかったため、依存関係のインストールと Next.js のビルド確認は未実行です。

## プレビュー

依存関係がない状態でも雰囲気を確認できるように、軽量な `preview.html` を置いています。

```bash
python3 -m http.server 4173
```

ブラウザで `http://localhost:4173/preview.html` を開くと確認できます。
