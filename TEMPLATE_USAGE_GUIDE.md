# CakePHP TODOアプリケーション - テンプレート使用ガイド

## 作成したテンプレートファイル一覧

### 1. メインテンプレート（templates/Todos/）

| ファイル名 | 用途 | 説明 |
|-----------|------|------|
| `index.php` | 一覧画面 | TODO一覧をテーブル形式で表示。ページネーション、ソート機能付き |
| `view.php` | 詳細画面 | 選択されたTODOの詳細情報を表示 |
| `add.php` | 新規作成画面 | 新しいTODOを作成するフォーム |
| `edit.php` | 編集画面 | 既存TODOを編集するフォーム |

### 2. 共通エレメント（templates/element/Todos/）

| ファイル名 | 用途 | 説明 |
|-----------|------|------|
| `priority_badge.php` | 優先度表示 | 優先度を色付きバッジで表示 |
| `status_badge.php` | ステータス表示 | 完了/未完了状態をバッジで表示 |
| `action_buttons.php` | アクションボタン | 詳細・編集・削除・完了切り替えボタン |

### 3. レイアウト（templates/layout/）

| ファイル名 | 用途 | 説明 |
|-----------|------|------|
| `todo.php` | TODOアプリ専用レイアウト | Bootstrap5ベースの専用レイアウト |

## 使用方法

### コントローラーでのレイアウト指定

```php
<?php
// src/Controller/TodosController.php
namespace App\Controller;

use App\Controller\AppController;

class TodosController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        // TODOアプリ専用レイアウトを使用
        $this->viewBuilder()->setLayout('todo');
    }

    // 各アクションメソッド...
}
```

### エレメントの使用例

#### 1. 優先度バッジの表示

```php
<!-- templates/Todos/index.php内で使用 -->
<?= $this->element('Todos/priority_badge', [
    'priority' => $todo->priority,
    'size' => 'sm' // オプション: サイズ指定
]) ?>
```

#### 2. ステータスバッジの表示

```php
<!-- templates/Todos/view.php内で使用 -->
<?= $this->element('Todos/status_badge', [
    'completed' => $todo->completed,
    'size' => null // デフォルトサイズ
]) ?>
```

#### 3. アクションボタンの表示

```php
<!-- templates/Todos/index.php内で使用 -->
<?= $this->element('Todos/action_buttons', [
    'todo' => $todo,
    'size' => 'sm',
    'options' => [
        'view' => true,
        'edit' => true,
        'delete' => true,
        'toggle' => true
    ]
]) ?>
```

## テンプレートの特徴

### 1. レスポンシブデザイン
- Bootstrap 5を使用
- モバイル・タブレット・デスクトップ対応
- 画面サイズに応じた適切な表示

### 2. ユーザビリティ
- 直感的なアイコン使用（Font Awesome）
- 色分けによる視覚的な情報伝達
- 確認ダイアログによる誤操作防止

### 3. アクセシビリティ
- セマンティックなHTML構造
- ARIAラベルの適切な使用
- キーボードナビゲーション対応

### 4. パフォーマンス
- CDNからのライブラリ読み込み
- 必要最小限のJavaScript
- 効率的なDOM操作

## カスタマイズ方法

### 1. 色の変更

```css
/* templates/layout/todo.php のstyleタグ内 */
.priority-high {
    border-left: 4px solid #your-color; /* 高優先度の色 */
}
```

### 2. 新しいエレメントの作成

```php
<?php
// templates/element/Todos/your_element.php
// 独自のエレメントを作成
?>
```

### 3. 追加のCSSクラス

```css
/* 独自のスタイルを追加 */
.your-custom-class {
    /* your styles */
}
```

## セキュリティ機能

### 1. XSS対策
- `h()` 関数による自動エスケープ
- `escape => false` の適切な使用

### 2. CSRF対策
- CakePHPのCSRF保護機能を活用
- フォームでの自動トークン生成

### 3. 入力検証
- HTML5バリデーション
- Bootstrap のフォームバリデーション

## 拡張予定

### 1. Ajax対応
- 非同期でのステータス切り替え
- インライン編集機能

### 2. 検索・フィルタリング
- 検索フォームの追加
- フィルタリング機能

### 3. ドラッグ&ドロップ
- 優先度の変更
- 並び替え機能

## 注意事項

1. **依存関係**: Bootstrap 5とFont Awesomeが必要
2. **ブラウザ対応**: モダンブラウザ対応（IE11非対応）
3. **カスタマイズ**: テンプレートを変更する際は、セキュリティを考慮すること

## トラブルシューティング

### よくある問題

1. **スタイルが適用されない**
   - CDNリンクが正しく読み込まれているか確認
   - キャッシュをクリアして再読み込み

2. **JavaScriptエラー**
   - ブラウザの開発者ツールでエラーを確認
   - Bootstrap JSが正しく読み込まれているか確認

3. **フォームが動作しない**
   - CSRFトークンが有効か確認
   - ルーティング設定を確認