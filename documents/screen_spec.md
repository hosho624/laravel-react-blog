# 画面仕様

## 概要

このアプリケーションは、LaravelとReactを使用したブログアプリケーションです。ユーザーは投稿を作成、編集、削除でき、他のユーザーの投稿を閲覧できます。また、投稿に対してコメントをすることができます。

## 画面一覧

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
