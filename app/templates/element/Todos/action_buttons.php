<?php
/**
 * アクションボタン表示用エレメント
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Todo $todo
 * @var string|null $size ボタンサイズ (sm, null)
 * @var array|null $options 表示オプション ['view' => true, 'edit' => true, 'delete' => true, 'toggle' => true]
 */

$size = $size ?? '';
$options = $options ?? ['view' => true, 'edit' => true, 'delete' => true, 'toggle' => true];

$btnClass = $size === 'sm' ? 'btn btn-sm' : 'btn';
?>

<div class="btn-group" role="group">
    <?php if ($options['view'] ?? true): ?>
        <?= $this->Html->link(
            '<i class="fas fa-eye"></i>',
            ['action' => 'view', $todo->id],
            [
                'class' => $btnClass . ' btn-outline-info',
                'escape' => false,
                'title' => '詳細'
            ]
        ) ?>
    <?php endif; ?>

    <?php if ($options['edit'] ?? true): ?>
        <?= $this->Html->link(
            '<i class="fas fa-edit"></i>',
            ['action' => 'edit', $todo->id],
            [
                'class' => $btnClass . ' btn-outline-primary',
                'escape' => false,
                'title' => '編集'
            ]
        ) ?>
    <?php endif; ?>

    <?php if ($options['toggle'] ?? true): ?>
        <?= $this->Form->postLink(
            $todo->completed ? '<i class="fas fa-undo"></i>' : '<i class="fas fa-check"></i>',
            ['action' => 'toggle', $todo->id],
            [
                'class' => $btnClass . ' ' . ($todo->completed ? 'btn-outline-warning' : 'btn-outline-success'),
                'escape' => false,
                'title' => $todo->completed ? '未完了にする' : '完了にする',
                'confirm' => $todo->completed ? '未完了に戻しますか？' : '完了にしますか？'
            ]
        ) ?>
    <?php endif; ?>

    <?php if ($options['delete'] ?? true): ?>
        <?= $this->Form->postLink(
            '<i class="fas fa-trash"></i>',
            ['action' => 'delete', $todo->id],
            [
                'class' => $btnClass . ' btn-outline-danger',
                'escape' => false,
                'title' => '削除',
                'confirm' => 'ID {0} のTODOを削除しますか？'
            ]
        ) ?>
    <?php endif; ?>
</div>