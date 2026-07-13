# Workmate - カスタムテーマ

## スクリーンショット

ポートフォリオ用に制作したサンプルです。

### トップページ

![トップページ](./images/top.png)

### お知らせ一覧

![お知らせ一覧ページ](./images/archive-news.png)

### お知らせ詳細

![お知らせ詳細ページ](./images/single-news.png)

---

## 使用技術

- WordPress
- PHP
- HTML5
- SCSS (Sass)
- JavaScript (jQuery)
- Webpack
- npm

## 実装内容

- レスポンシブ対応
- オリジナル WordPress テーマ
- お知らせ一覧・詳細ページ
- カスタムタクソノミー対応
- カスタム投稿
- Webpack による SCSS・JavaScript のビルド

---

# Webpack 用テンプレート

## 下準備

GitLab に新規プロジェクトを作成しておく

新規作成の場合：webpack.config.js と webpack.config.js 内に書かれているバンドル格納先に合わせて空のファイル作成しておく

## 手順

```

### 【手順 1】webpack の準備

#### パターン１：今ある package.json を利用するとき

以下のコマンドを実行して手順 3 へ

```

npm ci

```

#### パターン２：package.json を新しく作成するとき

package.json があれば削除する

```

npm init -y

```

```

npm i -D webpack webpack-cli css-loader style-loader sass sass-loader url-loader mini-css-extract-plugin webpack-fix-style-only-entries @babel/preset-env babel-loader @babel/polyfill file-loader vue-loader vue-template-compiler postcss postcss-loader autoprefixer

```

babel/core を上記とまとめてインストールするとうまくいかないので、これだけ別でインストールする

```

npm install --save-dev @babel/core

```

jQuery Vue axios をインストールする

```

npm i -S jquery vue axios

```

### 【手順 3】バンドル

package.json の scripts 内に dev,watch,prod のコマンドを追記

```

"scripts": {
"test": "echo \"Error: no test specified\" && exit 1",
↓ 追記
"dev": "webpack --mode development",
"watch": "webpack --mode development --watch",
"prod": "webpack --mode production"
↑ 追記
},

```

コマンドを設定したら、ターミナルで

```

npm run dev ## このコマンドで develop モード
npm run watch ## このコマンドで watch モード
npm run prod ## このコマンドで production モード

```

<br>

## ヘルプ

### 1. パッケージを追加したいとき

```

npm install [パッケージ名]

```

<br>

### 2. パッケージを削除したいとき

```

npm uninstall [パッケージ名]

```

<br>
```
