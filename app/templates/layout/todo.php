<?php
/**
 * TODOアプリケーション専用レイアウト
 * @var \App\View\AppView $this
 */

$cakeDescription = 'CakePHP TODOアプリケーション';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>
        <?php if ($this->fetch('title')): ?>
            - <?= $this->fetch('title') ?>
        <?php endif; ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .main-content {
            min-height: calc(100vh - 120px);
            padding: 2rem 0;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 1rem 0;
            margin-top: auto;
        }
        .priority-high {
            border-left: 4px solid #dc3545;
        }
        .priority-medium {
            border-left: 4px solid #ffc107;
        }
        .priority-low {
            border-left: 4px solid #17a2b8;
        }
        .overdue {
            background-color: #f8d7da;
        }
        .due-soon {
            background-color: #fff3cd;
        }
        .completed-task {
            opacity: 0.7;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- ナビゲーションバー -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <?= $this->Html->link(
                '<i class="fas fa-tasks me-2"></i>TODO App',
                ['controller' => 'Todos', 'action' => 'index'],
                ['class' => 'navbar-brand', 'escape' => false]
            ) ?>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <?= $this->Html->link(
                            '<i class="fas fa-list me-1"></i>一覧',
                            ['controller' => 'Todos', 'action' => 'index'],
                            [
                                'class' => 'nav-link ' . ($this->request->getParam('action') === 'index' ? 'active' : ''),
                                'escape' => false
                            ]
                        ) ?>
                    </li>
                    <li class="nav-item">
                        <?= $this->Html->link(
                            '<i class="fas fa-plus me-1"></i>新規作成',
                            ['controller' => 'Todos', 'action' => 'add'],
                            [
                                'class' => 'nav-link ' . ($this->request->getParam('action') === 'add' ? 'active' : ''),
                                'escape' => false
                            ]
                        ) ?>
                    </li>
                </ul>

                <!-- 統計情報 -->
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="statsDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-chart-bar me-1"></i>統計
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">TODO統計</h6></li>
                            <li><span class="dropdown-item-text">全タスク: <span class="badge bg-primary">--</span></span></li>
                            <li><span class="dropdown-item-text">完了: <span class="badge bg-success">--</span></span></li>
                            <li><span class="dropdown-item-text">未完了: <span class="badge bg-secondary">--</span></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><span class="dropdown-item-text">期限切れ: <span class="badge bg-danger">--</span></span></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- メインコンテンツ -->
    <main class="main-content flex-grow-1">
        <div class="container">
            <!-- フラッシュメッセージ -->
            <?= $this->Flash->render() ?>

            <!-- パンくずナビ -->
            <?php if ($this->fetch('breadcrumb')): ?>
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        <?= $this->fetch('breadcrumb') ?>
                    </ol>
                </nav>
            <?php endif; ?>

            <!-- コンテンツ -->
            <?= $this->fetch('content') ?>
        </div>
    </main>

    <!-- フッター -->
    <footer class="footer bg-dark text-light">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">
                        <i class="fas fa-tasks me-2"></i>
                        CakePHP TODOアプリケーション
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="text-muted">
                        Powered by CakePHP <?= Configure::read('Cake.version', '5.x') ?>
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <?= $this->fetch('script') ?>

    <script>
        // フラッシュメッセージの自動非表示
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert:not(.alert-danger)');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });

        // 確認ダイアログのカスタマイズ
        document.addEventListener('DOMContentLoaded', function() {
            const deleteLinks = document.querySelectorAll('a[data-confirm], form[data-confirm] button');
            deleteLinks.forEach(function(link) {
                link.addEventListener('click', function(e) {
                    const message = this.getAttribute('data-confirm') || 'この操作を実行しますか？';
                    if (!confirm(message)) {
                        e.preventDefault();
                        return false;
                    }
                });
            });
        });
    </script>
</body>
</html>