<?php
/**
 * ステータスバッジ表示用エレメント
 * @var \App\View\AppView $this
 * @var bool $completed 完了状態
 * @var string|null $size サイズ (sm, null)
 */

$completed = $completed ?? false;
$size = $size ?? '';

$statusClass = $completed ? 'badge bg-success' : 'badge bg-secondary';
$statusText = $completed ? '完了' : '未完了';
$statusIcon = $completed ? 'fas fa-check' : 'fas fa-clock';

if ($size === 'sm') {
    $statusClass .= ' badge-sm';
}
?>

<span class="<?= $statusClass ?>">
    <i class="<?= $statusIcon ?> me-1"></i><?= $statusText ?>
</span>