# プログラム仕様

## 概要

このアプリケーションは、バックエンドにLaravel、フロントエンドにReactを採用し、Inertia.jsを介して連携するモノリシックなアーキテクチャです。

## バックエンド (Laravel)

### 主要コントローラー

- **`PostController`**: 投稿に関するCRUD操作、一覧表示、ユーザーごとの投稿表示などを担当します。
- **`CommentController`**: コメントの投稿処理を担当します。
- **`ProfileController`**: ユーザープロファイルに関する処理を担当します。

### 認証

Laravelの標準的な認証機能（Breeze）を利用しています。`routes/auth.php` にて認証関連のルートが定義されています。

### モデル

- **`User`**: ユーザー情報を表すモデル。`Post`、`Comment`モデルと1対多の関係を持ちます。
- **`Post`**: 投稿を表すモデル。`User`モデルと多対1、`Tag`モデルと多対多、`PostImage`、`Comment`モデルと1対多の関係を持ちます。
- **`Comment`**: コメントを表すモデル。`User`、`Post`モデルと多対1の関係を持ちます。
- **`Tag`**: タグを表すモデル。`Post`モデルと多対多の関係を持ちます。
- **`PostImage`**: 投稿画像をあらわすモデル。`Post`モデルと多対1の関係を持ちます。

## フロントエンド (React)

### Inertia.js

Laravelのコントローラーから返却されたデータを、Reactコンポーネントのpropsとして受け取ります。これにより、APIを別途構築することなく、サーバーサイドのデータをフロントエンドで利用できます。
フォームの送信もInertiaの機能（`useForm`）を利用して行い、バリデーションエラーのハンドリングなどを容易にしています。

### 主要コンポーネント

- **`Welcome.tsx`**: `PostController@index`から渡された`posts`の配列を元に、投稿一覧を描画します。
- **`Posts/Show.tsx`**: `PostController@show`から渡された`post`オブジェクトを元に、投稿詳細とコメントを描画します。コメント投稿フォームも持ちます。
- **`Posts/Create.tsx`**: `useForm`フックを使用してフォームの状態を管理します。フォームが送信されると、`PostController@store`にリクエストが送られ、投稿が作成されます。
- **`Posts/Edit.tsx`**: `PostController@edit`から渡された`post`オブジェクトを元に、フォームを初期化します。更新時には`PostController@update`にリクエストが送られます。
- **`Profile/Edit.tsx`**: `ProfileController@edit`から渡されたデータを元に、プロフィール情報、パスワード更新、アカウント削除の各フォームを描画します。
