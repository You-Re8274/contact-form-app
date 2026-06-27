# COACHTECH お問い合わせフォーム (Contact Management System)

本アプリケーションは、一般ユーザー向けのお問い合わせ受付フォーム、管理者がデータを閲覧・検索・削除できる管理画面、および外部連携用の公開APIを備えたWebアプリケーションです。

---

## 📄 目次

1. [アプリケーション概要](#アプリケーション概要)
2. [機能一覧](#機能一覧)
3. [開発環境URL](#開発環境URL)
4. [データベース設計（ER図）](#データベース設計er図)
5. [APIエンドポイント一覧](#apiエンドポイント一覧)
6. [使用技術（環境）](#使用技術環境)
7. [環境構築手順](#環境構築手順)
8. [テスト・コード品質検証](#テストコード品質検証)

---

## アプリケーション概要

- **一般ユーザー向け機能**: お問い合わせフォーム（入力、バリデーション、確認画面、二重送信防止リダイレクト、完了画面）
- **管理者向け機能**: ログイン認証、お問い合わせ一覧・検索・ページネーション、詳細確認、データ削除、タグ管理（CRUD機能）、CSVエクスポート機能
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
    - 検索条件：氏名、性別、カテゴリ、日付
- [x] **お問い合わせ詳細表示・ポップアップ (`/admin/contacts/{id}`)**
- [x] **お問い合わせデータ削除 (`DELETE /admin/contacts/{id}`)**
- [x] **CSVエクスポート機能（検索フィルタ連動・無指定時新着順） (`/contacts/export`)**
- [x] **タグマスタ管理（CRUD機能）**
    - タグ一覧表示、新規登録、編集、更新、削除

### 🌐 公開API機能（認証不要・Sanctumなし）

- [x] **お問い合わせ一覧取得** (`GET /api/v1/contacts`)
- [x] **お問い合わせ詳細取得** (`GET /api/v1/contacts/{id}`)
- [x] **お問い合わせ新規作成** (`POST /api/v1/contacts`) ※バリデーション・タグ連動対応
- [x] **お問い合わせデータ更新** (`PUT /api/v1/contacts/{id}`)
- [x] **お問い合わせデータ削除** (`DELETE /api/v1/contacts/{id}`)

---

## 🌐 開発環境URL

- **アプリケーションURL**: http://localhost
- **phpMyAdminURL**: http://localhost:8080 (※環境による)

---

## データベース設計（ER図）

```mermaid
erDiagram
    categories ||--o{ contacts : "1対多（カテゴリ分類 / ON DELETE CASCADE）"
    tags ||--o{ contact_tag : "多対多（タグマスタ側 / ON DELETE CASCADE）"
    contacts ||--o{ contact_tag : "多対多（お問い合わせ側 / ON DELETE CASCADE）"

    users {
        bigint_unsigned id PK
        varchar_255 name
        varchar_255 email UK
        timestamp email_verified_at "NULL可"
        varchar_255 password
        varchar_100 remember_token "NULL可"
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint_unsigned id PK
        varchar_255 content
        timestamp created_at
        timestamp updated_at
    }

    contacts {
        bigint_unsigned id PK
        bigint_unsigned category_id FK
        varchar_255 first_name
        varchar_255 last_name
        tinyint gender "1:男性, 2:女性, 3:その他"
        varchar_255 email
        varchar_11 tel "10〜11桁ハイフンなし"
        varchar_255 address
        varchar_255 building "NULL可"
        varchar_120 detail
        timestamp created_at
        timestamp updated_at
    }

    tags {
        bigint_unsigned id PK
        varchar_50 name UK
        timestamp created_at
        timestamp updated_at
    }

    contact_tag {
        bigint_unsigned id PK
        bigint_unsigned contact_id FK "UK(contact_id, tag_id)"
        bigint_unsigned tag_id FK "UK(contact_id, tag_id)"
        timestamp created_at
        timestamp updated_at
    }
```

---

## APIエンドポイント一覧

```text
# [METHOD] [PATH]                     [SUMMARY]                                    [AUTH]
=======================================================================================
GET        /api/v1/contacts           お問い合わせデータ一覧取得 (検索/Paginator対応)   不要
GET        /api/v1/contacts/{contact} 指定したお問い合わせデータの詳細取得             不要
POST       /api/v1/contacts           お問い合わせデータの新規作成 (タグ保存連動)       不要
PUT        /api/v1/contacts/{contact} 指定したお問い合わせデータの更新                 不要
DELETE     /api/v1/contacts/{contact} 指定したお問い合わせデータの削除                 不要
=======================================================================================
```

## 使用技術（環境）

- Language : PHP 8.2
- Framework : Laravel 10.x
- Infrastructure: Laravel Sail (Docker 環境) / Nginx
- Database : MySQL 8.0
- Frontend : Vite, Tailwind CSS ^3.4.0
- Testing : PHPUnit
- Code Quality : Laravel Pint (PSR-12規約準拠)

---

## 環境構築手順

- Docker環境およびLaravel Sailを用いて、以下の手順で簡単にローカル環境を起動できます。

### 1. リポジトリのクローンと移動

```bash
git clone <リポジトリのURL>
cd <プロジェクトディレクトリ名>
```

### 2. 環境設定ファイルの準備

```bash
cp .env.example .env
```

### 3. 依存パッケージのインストールとSailの起動

```bash
# Composerによるインストール（ローカルにPHPがない場合）
docker run --rm \
 -u "$(id -u):$(id -g)" \
 -v $(pwd):/var/www/html \
 -w /var/www/html \
 laravelsail/php82-composer:latest \
 composer install

# Sail環境の起動（バックグラウンド実行）
./vendor/bin/sail up -d
```

### 4. アプリケーションキーの生成

```bash
./vendor/bin/sail artisan key:generate
```

### 5. マイグレーションとシーディング（初期データの投入）

```bash
./vendor/bin/sail artisan migrate --seed
```

---

## テスト・コード品質検証

- 提出要件である「カバレッジ70%以上」「エラーなし」「静的解析・整形規約の通過」を満たしているかを検証するコマンドです。

### 自動テストの実行 (Unit / Feature 全テストパス)

```bash
./vendor/bin/sail artisan test
```

### コード規約・整形テスト (Laravel Pint)

```bash
./vendor/bin/sail pint --test
```

- ※実行結果として「No fixable issues were found」が返り、規約に完全準拠していることを確認済みです。

- 作成者: 小関裕樹

---
