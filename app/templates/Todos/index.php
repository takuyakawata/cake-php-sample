<?php
/**
 * TODO一覧画面テンプレート
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Todo> $todos
 */
?>

<?php $this->assign('title', 'TODO一覧'); ?>

<div class="todos index content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><?= __('TODO一覧') ?></h3>
        <?= $this->Html->link(__('新規TODO作成'), ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th scope="col"><?= $this->Paginator->sort('id', 'ID') ?></th>
                    <th scope="col"><?= $this->Paginator->sort('title', 'タスク名') ?></th>
                    <th scope="col"><?= $this->Paginator->sort('priority', '優先度') ?></th>
                    <th scope="col"><?= $this->Paginator->sort('due_date', '期限日') ?></th>
                    <th scope="col"><?= $this->Paginator->sort('completed', '状態') ?></th>
                    <th scope="col"><?= $this->Paginator->sort('created', '作成日') ?></th>
                    <th scope="col" class="actions"><?= __('操作') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($todos as $todo): ?>
                <tr class="<?= $todo->completed ? 'table-success' : '' ?> <?= $todo->is_overdue ? 'table-danger' : '' ?>">
                    <td><?= $this->Number->format($todo->id) ?></td>
                    <td class="<?= $todo->completed ? 'text-decoration-line-through text-muted' : '' ?>">
                        <?= $this->Html->link(h($todo->title), ['action' => 'view', $todo->id]) ?>
                    </td>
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
                    <td>
                        <?php if ($todo->due_date): ?>
                            <?= $todo->due_date->format('Y/m/d') ?>
                            <?php if ($todo->is_overdue && !$todo->completed): ?>
                                <small class="text-danger">（期限切れ）</small>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">未設定</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($todo->completed): ?>
                            <span class="badge bg-success">完了</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">未完了</span>
                        <?php endif; ?>
                    </td>
                    <td><?= h($todo->created->format('Y/m/d H:i')) ?></td>
                    <td class="actions">
                        <div class="btn-group" role="group">
                            <?= $this->Html->link(
                                '<i class="fas fa-eye"></i>',
                                ['action' => 'view', $todo->id],
                                ['class' => 'btn btn-sm btn-outline-info', 'escape' => false, 'title' => '詳細']
                            ) ?>
                            <?= $this->Html->link(
                                '<i class="fas fa-edit"></i>',
                                ['action' => 'edit', $todo->id],
                                ['class' => 'btn btn-sm btn-outline-primary', 'escape' => false, 'title' => '編集']
                            ) ?>
                            <?= $this->Form->postLink(
                                $todo->completed ? '<i class="fas fa-undo"></i>' : '<i class="fas fa-check"></i>',
                                ['action' => 'toggle', $todo->id],
                                [
                                    'class' => 'btn btn-sm ' . ($todo->completed ? 'btn-outline-warning' : 'btn-outline-success'),
                                    'escape' => false,
                                    'title' => $todo->completed ? '未完了にする' : '完了にする',
                                    'confirm' => $todo->completed ? '未完了に戻しますか？' : '完了にしますか？'
                                ]
                            ) ?>
                            <?= $this->Form->postLink(
                                '<i class="fas fa-trash"></i>',
                                ['action' => 'delete', $todo->id],
                                [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'escape' => false,
                                    'title' => '削除',
                                    'confirm' => 'ID {0} のTODOを削除しますか？'
                                ]
                            ) ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- ページネーション -->
    <div class="paginator">
        <nav aria-label="TODOページ">
            <ul class="pagination justify-content-center">
                <?= $this->Paginator->first('<< ' . __('最初')) ?>
                <?= $this->Paginator->prev('< ' . __('前へ')) ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next(__('次へ') . ' >') ?>
                <?= $this->Paginator->last(__('最後') . ' >>') ?>
            </ul>
        </nav>
        <div class="text-center">
            <?= $this->Paginator->counter(__('{{start}}〜{{end}}件 / 全{{count}}件')) ?>
        </div>
    </div>
</div>

<!-- Font Awesome を使用するためのCSS -->
<?php $this->append('css'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<?php $this->end(); ?>

<!-- Bootstrap JS -->
<?php $this->append('script'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<?php $this->end(); ?>