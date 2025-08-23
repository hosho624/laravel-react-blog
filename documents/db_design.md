# DB設計

## ER図 (のようなもの)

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

## テーブル定義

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
