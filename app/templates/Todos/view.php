<?php
/**
 * TODO詳細画面テンプレート
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Todo $todo
 */
?>

<?php $this->assign('title', 'TODO詳細 - ' . h($todo->title)); ?>

<div class="todos view content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><?= __('TODO詳細') ?></h3>
        <div>
            <?= $this->Html->link(__('一覧に戻る'), ['action' => 'index'], ['class' => 'btn btn-secondary me-2']) ?>
            <?= $this->Html->link(__('編集'), ['action' => 'edit', $todo->id], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 <?= $todo->completed ? 'text-decoration-line-through text-muted' : '' ?>">
                        <?= h($todo->title) ?>
                    </h5>
                    <?php if ($todo->completed): ?>
                        <span class="badge bg-success">完了</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">未完了</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if ($todo->description): ?>
                        <h6 class="card-subtitle mb-3 text-muted">説明</h6>
                        <p class="card-text"><?= nl2br(h($todo->description)) ?></p>
                    <?php else: ?>
                        <p class="card-text text-muted">説明はありません。</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">詳細情報</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <th scope="row">ID</th>
                            <td><?= $this->Number->format($todo->id) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">優先度</th>
                            <td>
                                <?php
                                $priorityClass = match($todo->priority) {
                                    'high' => 'badge bg-danger',
                                    'medium' => 'badge bg-warning',
                                    'low' => 'badge bg-info',
                                    default => 'badge bg-secondary'
                                };
                                $priorityText = match($todo->priority) {
                                    'high' => '高',
                                    'medium' => '中',
                                    'low' => '低',
                                    default => '未設定'
                                };
                                ?>
                                <span class="<?= $priorityClass ?>"><?= $priorityText ?></span>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">期限日</th>
                            <td>
                                <?php if ($todo->due_date): ?>
                                    <?= $todo->due_date->format('Y年m月d日') ?>
                                    <?php if ($todo->is_overdue && !$todo->completed): ?>
                                        <br><small class="text-danger"><i class="fas fa-exclamation-triangle"></i> 期限切れ</small>
                                    <?php elseif ($todo->is_due_soon && !$todo->completed): ?>
                                        <br><small class="text-warning"><i class="fas fa-clock"></i> 期限間近</small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">未設定</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">作成日</th>
                            <td><?= h($todo->created->format('Y年m月d日 H:i')) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">更新日</th>
                            <td><?= h($todo->modified->format('Y年m月d日 H:i')) ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- 操作ボタン -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">操作</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?= $this->Form->postLink(
                            $todo->completed
                                ? '<i class="fas fa-undo me-2"></i>未完了に戻す'
                                : '<i class="fas fa-check me-2"></i>完了にする',
                            ['action' => 'toggle', $todo->id],
                            [
                                'class' => 'btn ' . ($todo->completed ? 'btn-warning' : 'btn-success'),
                                'escape' => false,
                                'confirm' => $todo->completed ? '未完了に戻しますか？' : '完了にしますか？'
                            ]
                        ) ?>

                        <?= $this->Html->link(
                            '<i class="fas fa-edit me-2"></i>編集',
                            ['action' => 'edit', $todo->id],
                            ['class' => 'btn btn-primary', 'escape' => false]
                        ) ?>

                        <?= $this->Form->postLink(
                            '<i class="fas fa-trash me-2"></i>削除',
                            ['action' => 'delete', $todo->id],
                            [
                                'class' => 'btn btn-danger',
                                'escape' => false,
                                'confirm' => 'このTODOを削除しますか？'
                            ]
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS -->
<?php $this->append('css'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<?php $this->end(); ?>

<!-- JavaScript -->
<?php $this->append('script'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<?php $this->end(); ?>