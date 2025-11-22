<?php
/**
 * 優先度バッジ表示用エレメント
 * @var \App\View\AppView $this
 * @var string $priority 優先度 (low, medium, high)
 * @var string|null $size サイズ (sm, null)
 */

$priority = $priority ?? 'medium';
$size = $size ?? '';

$priorityClass = match($priority) {
    'high' => 'badge bg-danger',
    'medium' => 'badge bg-warning',
    'low' => 'badge bg-info',
    default => 'badge bg-secondary'
};

$priorityText = match($priority) {
    'high' => '高',
    'medium' => '中',
    'low' => '低',
    default => '未設定'
};

if ($size === 'sm') {
    $priorityClass .= ' badge-sm';
}
?>

<span class="<?= $priorityClass ?>"><?= $priorityText ?></span>