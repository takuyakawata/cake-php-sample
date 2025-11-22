# CakePHP TODOアプリケーション仕様書

## 1. アプリケーション概要

### 1.1 目的
シンプルなTODO管理アプリケーションをCakePHPで構築する

### 1.2 主な機能
- TODOタスクの作成
- TODOタスクの一覧表示
- TODOタスクの編集
- TODOタスクの削除
- TODOタスクの完了・未完了切り替え

## 2. データベース設計

### 2.1 テーブル構造: todos

| カラム名 | データ型 | 制約 | 説明 |
|---------|---------|------|------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | ID |
| title | VARCHAR(255) | NOT NULL | タスク名 |
| description | TEXT | NULL | タスクの詳細説明 |
| completed | TINYINT(1) | DEFAULT 0 | 完了状態（0: 未完了, 1: 完了） |
| priority | ENUM('low', 'medium', 'high') | DEFAULT 'medium' | 優先度 |
| due_date | DATE | NULL | 期限日 |
| created | DATETIME | NOT NULL | 作成日時 |
| modified | DATETIME | NOT NULL | 更新日時 |

### 2.2 テーブル作成SQL

```sql
CREATE TABLE todos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    completed TINYINT(1) DEFAULT 0,
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    due_date DATE,
    created DATETIME NOT NULL,
    modified DATETIME NOT NULL
);
```

## 3. MVC構成

### 3.1 Model (src/Model/Table/TodosTable.php)
- TodosTable クラス
- バリデーションルール定義
- アソシエーション設定

### 3.2 Model Entity (src/Model/Entity/Todo.php)
- Todo エンティティクラス
- 仮想フィールド定義
- アクセサ・ミューテータ

### 3.3 Controller (src/Controller/TodosController.php)
- index: TODO一覧表示
- view: TODO詳細表示
- add: TODO新規作成
- edit: TODO編集
- delete: TODO削除
- toggle: 完了状態切り替え

### 3.4 View Templates (templates/Todos/)
- index.php: 一覧画面
- view.php: 詳細画面
- add.php: 新規作成画面
- edit.php: 編集画面

## 4. ルーティング

| HTTP Method | URL | アクション | 説明 |
|-------------|-----|----------|------|
| GET | /todos | index | TODO一覧 |
| GET | /todos/view/{id} | view | TODO詳細 |
| GET | /todos/add | add | 新規作成フォーム |
| POST | /todos/add | add | 新規作成処理 |
| GET | /todos/edit/{id} | edit | 編集フォーム |
| PUT/PATCH | /todos/edit/{id} | edit | 編集処理 |
| DELETE | /todos/delete/{id} | delete | 削除処理 |
| POST | /todos/toggle/{id} | toggle | 完了状態切り替え |

## 5. 画面仕様

### 5.1 TODO一覧画面 (index)
- 全TODOタスクをテーブル形式で表示
- 完了・未完了の状態表示
- 優先度の色分け表示
- 新規作成ボタン
- 各行に編集・削除・完了切り替えボタン
- 期限日の近いものを強調表示

### 5.2 TODO詳細画面 (view)
- 選択されたTODOの詳細情報表示
- 編集・削除ボタン
- 一覧に戻るボタン

### 5.3 TODO新規作成画面 (add)
- タスク名入力フィールド（必須）
- 説明入力エリア
- 優先度選択（低・中・高）
- 期限日選択
- 保存・キャンセルボタン

### 5.4 TODO編集画面 (edit)
- 新規作成画面と同様のフォーム
- 既存データが入力済み状態
- 完了状態チェックボックス

## 6. バリデーション

### 6.1 必須チェック
- title: 必須、255文字以内

### 6.2 データ型チェック
- due_date: 日付形式
- priority: 指定された値のみ（low, medium, high）

### 6.3 カスタムバリデーション
- due_date: 過去の日付は警告表示（エラーにはしない）

## 7. セキュリティ

### 7.1 CSRF保護
- 全フォームでCSRFトークン使用

### 7.2 入力値検証
- HTMLエスケープ処理
- SQLインジェクション対策（CakePHP ORMを使用）

## 8. UI/UX

### 8.1 レスポンシブデザイン
- Bootstrap 5を使用
- モバイル・タブレット・デスクトップ対応

### 8.2 ユーザビリティ
- 直感的な操作性
- フラッシュメッセージでの操作結果通知
- 確認ダイアログ（削除時）

## 9. 拡張予定機能（将来）
- ユーザー認証機能
- カテゴリ機能
- 検索・フィルタリング機能
- ファイル添付機能
- 通知機能

## 10. 開発環境
- PHP 8.1+
- CakePHP 5.x
- MySQL 8.0
- Docker環境での開発