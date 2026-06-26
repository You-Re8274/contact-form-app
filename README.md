# お問い合わせ管理システム (Contact Management System)

本アプリケーションは、一般ユーザー向けのお問い合わせ受付フォーム、管理者がデータを閲覧・検索・削除できる管理画面、および外部連携用の公開APIを備えたWebアプリケーションです。

---

## 📄 目次

1. [アプリケーション概要](#アプリケーション概要)
2. [機能一覧](#機能一覧)
3. [データベース設計（ER図）](#データベース設計er図)
4. [使用技術（環境）](#使用技術環境)
5. [環境構築手順](#環境構築手順)
6. [テスト・コード品質検証](#テストコード品質検証)

---

## アプリケーション概要

- **一般ユーザー向け機能**: お問い合わせフォーム（入力、バリデーション、確認画面、二重送信防止リダイレクト、完了画面）
- **管理者向け機能**: ログイン認証、お問い合わせ一覧・検索・ページネーション、詳細確認、データ削除、タグ管理（CRUD機能）
- **公開API機能**: 認証不要で外部からお問い合わせデータのCRUD操作が可能なエンドポイント

---

## 機能一覧

### 👤 一般ユーザー向け機能

- [x] **お問い合わせ入力画面 (`/`)**
- [x] **入力値バリデーション＆確認画面 (`/contacts/confirm`)**
- [x] **お問い合わせ送信処理・タグ連動保存 (`POST /contacts`)**
- [x] **送信完了画面・二重送信防止 (`/thanks`)**

### 🔑 管理者向け機能（要ログイン認証）

- [x] **管理画面トップ・お問い合わせ一覧・検索・ページネーション (`/admin`)**
    - 検索条件：氏名、性別、お問い合わせ種類、希望日
- [x] **お問い合わせ詳細表示・ポップアップ (`/admin/contacts/{id}`)**
- [x] **お問い合わせデータ削除 (`DELETE /admin/contacts/{id}`)**
- [x] **CSVエクスポート機能（検索フィルタ連動・無指定時新着順） (`/contacts/export`)**
- [x] **タグマスタ管理（CRUD機能）**
    - タグ一覧表示、新規登録、編集、更新、削除

### 🌐 公開API機能（認証不要・Sanctumなし）

- [x] **お問い合わせ一覧取得** (`GET /api/contacts`)
- [x] **お問い合わせ詳細取得** (`GET /api/contacts/{id}`)
- [x] **お問い合わせ新規作成** (`POST /api/contacts`) ※バリデーション・タグ連動対応
- [x] **お問い合わせデータ更新** (`PUT /api/contacts/{id}`)
- [x] **お問い合わせデータ削除** (`DELETE /api/contacts/{id}`)

---

## データベース設計（ER図）

### テーブルリレーション

```text
[users]
   |
   | (1)
   |
   | (多)
[contacts] (多) ----------- (1) [categories]
   |
   | (多)
[contact_tag] (中間テーブル)
   |
   | (多)
[tags]
```

各テーブル構造1. users テーブル (管理者情報)カラム名型制約説明idbigintPRIMARY KEY, AUTO_INCREMENTユーザーIDnamevarchar(255)NOT NULL管理者名emailvarchar(255)NOT NULL, UNIQUEメールアドレスpasswordvarchar(255)NOT NULLパスワード2. categories テーブル (お問い合わせ種類マスタ)カラム名型制約説明idbigintPRIMARY KEY, AUTO_INCREMENTカテゴリIDcontentvarchar(255)NOT NULLお問い合わせ種類の内容3. contacts テーブル (お問い合わせ主データ)カラム名型制約説明idbigintPRIMARY KEY, AUTO_INCREMENTお問い合わせIDcategory_idbigintFOREIGN KEY (categories.id)カテゴリIDfirst_namevarchar(255)NOT NULL姓last_namevarchar(255)NOT NULL名gendertinyintNOT NULL (1:男性, 2:女性, 3:その他)性別emailvarchar(255)NOT NULLメールアドレスtelvarchar(255)NOT NULL電話番号addressvarchar(255)NOT NULL住所buildingvarchar(255)NULL建物名detailtextNOT NULL (最長120文字)お問い合わせ内容4. tags テーブル (タグマスタ)カラム名型制約説明idbigintPRIMARY KEY, AUTO_INCREMENTタグIDnamevarchar(255)NOT NULLタグ名5. contact_tag テーブル (中間テーブル)カラム名型制約説明contact_idbigintFOREIGN KEY (contacts.id, 削除時連動)お問い合わせIDtag_idbigintFOREIGN KEY (tags.id, 削除時連動)タグID使用技術（環境）Language: PHP 8.xFramework: Laravel 10.x / 11.xTool: Laravel Sail (Docker 環境)Database: MySQL 8.xTesting: PHPUnit / PestCode Quality: Laravel Pint (PSR-12準拠)環境構築手順Docker環境およびLaravel Sailを用いて、以下の手順で簡単にローカル環境を起動できます。1. リポジトリのクローンと移動Bashgit clone <リポジトリのURL>
cd <プロジェクトディレクトリ名> 2. 環境設定ファイルの準備Bashcp .env.example .env 3. 依存パッケージのインストールとSailの起動Bash# Composerによるインストール（ローカルにPHPがない場合）
docker run --rm \
 -u "$(id -u):$(id -g)" \
 -v $(pwd):/var/www/html \
 -w /var/www/html \
 laravelsail/php83-composer:latest \
 composer install

# Sail環境の起動（バックグラウンド実行）

./vendor/bin/sail up -d 4. アプリケーションキーの生成Bash./vendor/bin/sail artisan key:generate 5. マイグレーションとシーディング（初期データの投入）Bash./vendor/bin/sail artisan migrate --seed
テスト・コード品質検証提出要件である「カバレッジ70%以上」「エラーなし」「静的解析・整形規約の通過」を満たしているかを検証するコマンドです。📊 自動テストの実行 (Unit / Feature 全テストパス)Bash./vendor/bin/sail artisan test
🎨 コード規約・整形テスト (Laravel Pint)Bash./vendor/bin/sail bin pint --test
実行結果として No fixable issues were found (または全ファイル PASS) が返り、規約に完全準拠していることを確認済みです。作成者: [小関裕樹]

```

```
