# GEMINI.md

## 画面仕様

### 概要

このアプリケーションは、LaravelとReactを使用したブログアプリケーションです。ユーザーは投稿を作成、編集、削除でき、他のユーザーの投稿を閲覧できます。また、投稿に対してコメントをすることができます。

### 画面一覧

- **トップページ (`/`)**: `Welcome.tsx`
    - 投稿一覧表示
    - ヘッダーにログイン、会員登録へのリンク表示
- **ログイン (`/login`)**: `Login.tsx`
    - メールアドレスとパスワードでログイン
    - "Remember Me"機能
    - パスワードを忘れた場合のリンク
- **会員登録 (`/register`)**: `Register.tsx`
    - 名前、メールアドレス、パスワードで会員登録
- **パスワードリセット要求 (`/forgot-password`)**: `ForgotPassword.tsx`
    - メールアドレスを入力してパスワードリセットリンクを送信
- **パスワードリセット (`/reset-password/{token}`)**: `ResetPassword.tsx`
    - 新しいパスワードを設定
- **メール認証 (`/verify-email`)**: `VerifyEmail.tsx`
    - 認証メールの再送信
- **パスワード確認 (`/confirm-password`)**: `ConfirmPassword.tsx`
    - パスワードの再入力
- **マイ投稿一覧 (`/posts/myposts`)**: `MyPosts.tsx`
    - ログインユーザーの投稿を一覧表示
    - 投稿の編集、削除ボタン
- **投稿作成 (`/posts/create`)**: `Create.tsx`
    - 投稿のタイトル、本文、ステータス、タグ、画像を設定して新規作成
- **投稿編集 (`/posts/{post}/edit`)**: `Edit.tsx`
    - 既存の投稿を編集
- **投稿詳細 (`/posts/{post}`)**: `Show.tsx`
    - 投稿の詳細（タイトル、本文、タグ、画像）を表示
    - コメントの表示・投稿
- **プロフィール編集 (`/profile`)**: `Edit.tsx`
    - ユーザー情報の更新
    - パスワードの更新
    - アカウントの削除

## DB設計

### ER図 (のようなもの)

```
[users]
  - id (PK)
  - name
  - email
  - ...

[posts]
  - id (PK)
  - user_id (FK to users.id)
  - title
  - body
  - status
  - ...

[comments]
  - id (PK)
  - post_id (FK to posts.id)
  - user_id (FK to users.id)
  - body
  - ...

[tags]
  - id (PK)
  - name
  - ...

[post_images]
  - id (PK)
  - post_id (FK to posts.id)
  - path
  - ...

[post_tag] (Pivot Table)
  - post_id (FK to posts.id)
  - tag_id (FK to tags.id)
```

### テーブル定義

#### `users`

| カラム名 | データ型 | 説明 |
|---|---|---|
| id | bigInteger | 主キー |
| name | string | ユーザー名 |
| email | string | メールアドレス (ユニーク) |
| email_verified_at | timestamp | メール認証日時 (nullable) |
| password | string | パスワード |
| remember_token | string | "Remember Me" トークン |
| created_at | timestamp | 作成日時 |
| updated_at | timestamp | 更新日時 |
| deleted_at | timestamp | 削除日時 (ソフトデリート) |

#### `password_reset_tokens`

| カラム名 | データ型 | 説明 |
|---|---|---|
| email | string | メールアドレス (主キー) |
| token | string | パスワードリセットトークン |
| created_at | timestamp | 作成日時 (nullable) |

#### `sessions`

| カラム名 | データ型 | 説明 |
|---|---|---|
| id | string | セッションID (主キー) |
| user_id | foreignId | ユーザーID (nullable) |
| ip_address | string | IPアドレス (nullable) |
| user_agent | text | ユーザーエージェント (nullable) |
| payload | longText | セッションデータ |
| last_activity | integer | 最終アクティビティ |

#### `posts`

| カラム名 | データ型 | 説明 |
|---|---|---|
| id | bigInteger | 主キー |
| user_id | foreignId | ユーザーID (FK) |
| title | string | 投稿タイトル |
| body | text | 投稿本文 |
| status | integer | 投稿ステータス (例: 0:下書き, 1:公開) |
| created_at | timestamp | 作成日時 |
| updated_at | timestamp | 更新日時 |
| deleted_at | timestamp | 削除日時 (ソフトデリート) |

#### `comments`

| カラム名 | データ型 | 説明 |
|---|---|---|
| id | bigInteger | 主キー |
| post_id | foreignId | 投稿ID (FK) |
| user_id | foreignId | ユーザーID (FK) |
| body | text | コメント本文 |
| created_at | timestamp | 作成日時 |
| updated_at | timestamp | 更新日時 |
| deleted_at | timestamp | 削除日時 (ソフトデリート) |

#### `tags`

| カラム名 | データ型 | 説明 |
|---|---|---|
| id | bigInteger | 主キー |
| name | string | タグ名 (ユニーク) |
| created_at | timestamp | 作成日時 |
| updated_at | timestamp | 更新日時 |
| deleted_at | timestamp | 削除日時 (ソフトデリート) |

#### `post_tag` (中間テーブル)

| カラム名 | データ型 | 説明 |
|---|---|---|
| post_id | unsignedBigInteger | 投稿ID (FK) |
| tag_id | unsignedBigInteger | タグID (FK) |

#### `post_images`

| カラム名 | データ型 | 説明 |
|---|---|---|
| id | bigInteger | 主キー |
| post_id | foreignId | 投稿ID (FK) |
| path | string | 画像ファイルパス |
| created_at | timestamp | 作成日時 |
| updated_at | timestamp | 更新日時 |
| deleted_at | timestamp | 削除日時 (ソフトデリート) |

## プログラム仕様

### 概要

このアプリケーションは、バックエンドにLaravel、フロントエンドにReactを採用し、Inertia.jsを介して連携するモノリシックなアーキテクチャです。

### バックエンド (Laravel)

#### 主要コントローラー

- **`PostController`**: 投稿に関するCRUD操作、一覧表示、ユーザーごとの投稿表示などを担当します。
- **`CommentController`**: コメントの投稿処理を担当します。
- **`ProfileController`**: ユーザープロファイルに関する処理を担当します。

#### 認証

Laravelの標準的な認証機能（Breeze）を利用しています。`routes/auth.php` にて認証関連のルートが定義されています。

#### モデル

- **`User`**: ユーザー情報を表すモデル。`Post`、`Comment`モデルと1対多の関係を持ちます。
- **`Post`**: 投稿を表すモデル。`User`モデルと多対1、`Tag`モデルと多対多、`PostImage`、`Comment`モデルと1対多の関係を持ちます。
- **`Comment`**: コメントを表すモデル。`User`、`Post`モデルと多対1の関係を持ちます。
- **`Tag`**: タグを表すモデル。`Post`モデルと多対多の関係を持ちます。
- **`PostImage`**: 投稿画像をあらわすモデル。`Post`モデルと多対1の関係を持ちます。

### フロントエンド (React)

#### Inertia.js

Laravelのコントローラーから返却されたデータを、Reactコンポーネントのpropsとして受け取ります。これにより、APIを別途構築することなく、サーバーサイドのデータをフロントエンドで利用できます。
フォームの送信もInertiaの機能（`useForm`）を利用して行い、バリデーションエラーのハンドリングなどを容易にしています。

#### 主要コンポーネント

- **`Welcome.tsx`**: `PostController@index`から渡された`posts`の配列を元に、投稿一覧を描画します。
- **`Posts/Show.tsx`**: `PostController@show`から渡された`post`オブジェクトを元に、投稿詳細とコメントを描画します。コメント投稿フォームも持ちます。
- **`Posts/Create.tsx`**: `useForm`フックを使用してフォームの状態を管理します。フォームが送信されると、`PostController@store`にリクエストが送られ、投稿が作成されます。
- **`Posts/Edit.tsx`**: `PostController@edit`から渡された`post`オブジェクトを元に、フォームを初期化します。更新時には`PostController@update`にリクエストが送られます。
- **`Profile/Edit.tsx`**: `ProfileController@edit`から渡されたデータを元に、プロフィール情報、パスワード更新、アカウント削除の各フォームを描画します。

## プログラムの製造方針、ルール

### 基本方針

- Laravel + React + Inertia.js の構成を維持します。
- ドメイン駆動設計（DDD）の考え方を意識し、関心事を分離します。
- 可読性とメンテナンス性の高いコードを目指します。

### バックエンド (Laravel)

- **コーディング規約**: PSR-2に準拠します。
- **use文の順序**: `use`文はアルファベット順にソートして記述します。
- **Strictモード**: `declare(strict_types=1);` をファイルの先頭に記述し、厳密な型チェックを有効にします。
- **コメント**: ソースコード内のコメントは日本語で記述します。
- **メソッドコメント**: 全てのメソッドには、PHPDoc形式のブロックコメントを記述します。コメントには、メソッドの概要（日本語）、引数（`@param`）、返り値（`@return`）を明記します。
- **型定義**: メソッドの引数、返り値には可能な限りタイプヒンティングを付与します。
- **依存性の注入**: クラス間の依存関係は、コンストラクタインジェクションを利用して解決します。
- **アーキテクチャ**: 処理を明確に分離するため、コントローラー層、サービス層、リポジトリ層の3層アーキテクチャを採用します。
- **バリデーション**: バリデーションロジックは `FormRequest` クラスに記述します。
- **固定値管理**: ステータスコードや役割など、プログラム中で使用する固定値はEnumを使用して管理します。
- **エラーハンドリング**: 例外が発生する可能性のある処理は、基本的に`try-catch`ブロックで囲み、適切な例外処理を行います。
- **データベース操作**: 複数のテーブルにまたがる更新処理を行う場合は、`DB::transaction`を利用してトランザクション内で処理を完結させ、データの整合性を保証します。
- **テスト**: `PHPUnit` を使用してテストコードを記述します。

### フロントエンド (React)

- **コーディング規約**: Prettier と ESLint を利用してコードスタイルを統一します。
- **コンポーネント**: `resources/js/Components` に再利用可能なコンポーネントを配置し、`resources/js/Pages` にはページ単位のコンポーネントを配置します。
- **状態管理**: 基本的にはコンポーネントのローカルステート (`useState`, `useReducer`) や Inertia の `useForm` を利用します。アプリケーション全体で共有する複雑な状態が必要になった場合は、別途ライブラリ（Zustand, Jotaiなど）の導入を検討します。
- **型定義**: TypeScript を使用し、`resources/js/types` ディレクトリに型定義をまとめます。
- **日本語化**: ラベルやボタン名など、ユーザーに表示されるテキストは日本語で記述します。

### ブランチ運用ルール

- **デフォルトブランチ**: `gemini`
- **機能開発**: `feature/機能名`
    - `gemini`ブランチから作成します。
- **バグ修正**: `bugfix/修正内容`
    - `gemini`ブランチから作成します。
- **リリース準備**: `release/バージョン番号` (例: `release/1.0.2`)
    - リリース前の最終調整やドキュメント更新などを行います。
- **緊急の修正 (ホットフィックス)**: `hotfix/修正内容`
    - 本番環境の重大なバグを修正するために、`gemini`ブランチから直接作成します。

#### プルリクエストのルール

- `gemini`ブランチへのマージは、必ずプルリクエスト（またはマージリクエスト）を作成して行います。
- プルリクエストは、他の開発者によるレビューを必須とします。
- 自動テスト（CI）がすべて成功していることをマージの条件とします。

#### コミットメッセージの規約

- コミットメッセージは、変更内容が分かりやすいように記述します。
    - 例: `feat: ユーザー認証機能を追加`
    - 例: `fix: 投稿一覧の表示崩れを修正`

## Geminiの応答・作業ルール

### 基本ルール
- 応答は日本語で行います。
- 機能実装が完了した際は、関連するドキュメントとしてこの`GEMINI.md`を更新します。
- 機能開発依頼、修正依頼を受けたら必ず修正方針を示し、OKを受けたら修正を開始します。

### コマンド実行ルール
- `php`や`artisan`コマンドの実行には、原則として`./vendor/bin/sail`を使用します。(例: `./vendor/bin/sail artisan migrate`)
- `npm run dev`のような、継続して実行する必要があるコマンドは実行しません。代わりに、ユーザーに実行を促すメッセージを表示します。

### ツール実行の承認ポリシー

開発をスムーズに進めるため、ツール実行の承認に関するポリシーを以下のように定めます。

#### `Allow always` での承認を推奨するケース
**一つのまとまった機能（例: コメント機能の追加）を実装している最中**は、基本的に`Allow always`を使用していただくと、都度の確認が不要になり効率的です。具体的には、以下のような安全な作業が対象です。

-   新規ファイルの作成
-   ソースコードの修正
-   データベースのマイグレーション実行
-   テストの実行
-   Geminiがそのタスク内で作成したファイルの移動や削除

#### `Allow once` での慎重な確認を推奨するケース
**作業の節目や、環境に大きな影響を与える可能性がある場合**は、内容を都度確認する`Allow once`を推奨します。

-   **新しい機能開発に着手する最初のコマンド**
-   **Geminiから開発方針や手順の提案を受け、それを承認する場面**
-   **既存のファイルを削除・移動する**
-   **パッケージやライブラリをインストール・アンインストールする** (`composer`や`npm`など)
-   **Dockerコンテナを操作する** (`sail up`, `sail down`など)

### 開発フロー
1.  **フロントエンドの先行実装**: まず、フロントエンドのモックアップを作成し、ダミーデータを表示させた段階で一度確認を促します。
2.  **バックエンドの実装**: フロントエンドの承認後、バックエンドのロジックを実装します。
3.  **都度の確認**: 1つのアクション（例: ボタンクリックから画面表示まで）が完了するごとに、こまめに動作確認を促します。