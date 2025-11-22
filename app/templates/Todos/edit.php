<?php
/**
 * TODO編集画面テンプレート
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Todo $todo
 */
?>

<?php $this->assign('title', 'TODO編集 - ' . h($todo->title)); ?>

<div class="todos edit content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><?= __('TODO編集') ?></h3>
        <div>
            <?= $this->Html->link(__('詳細を見る'), ['action' => 'view', $todo->id], ['class' => 'btn btn-info me-2']) ?>
            <?= $this->Html->link(__('一覧に戻る'), ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>TODO編集
                        <small class="text-muted">(ID: <?= $todo->id ?>)</small>
                    </h5>
                </div>
                <div class="card-body">
                    <?= $this->Form->create($todo, ['class' => 'needs-validation', 'novalidate' => true]) ?>

                    <div class="mb-3">
                        <?= $this->Form->control('title', [
                            'label' => ['text' => 'タスク名 <span class="text-danger">*</span>', 'escape' => false],
                            'class' => 'form-control',
                            'placeholder' => 'タスク名を入力してください',
                            'required' => true,
                            'maxlength' => 255
                        ]) ?>
                        <div class="invalid-feedback">
                            タスク名は必須です。
                        </div>
                    </div>

                    <div class="mb-3">
                        <?= $this->Form->control('description', [
                            'label' => '説明',
                            'type' => 'textarea',
                            'class' => 'form-control',
                            'placeholder' => 'タスクの詳細説明（任意）',
                            'rows' => 4
                        ]) ?>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <?= $this->Form->control('priority', [
                                'label' => '優先度',
                                'type' => 'select',
                                'options' => [
                                    'low' => '低',
                                    'medium' => '中',
                                    'high' => '高'
                                ],
                                'class' => 'form-select'
                            ]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $this->Form->control('due_date', [
                                'label' => '期限日',
                                'type' => 'date',
                                'class' => 'form-control',
                                'empty' => true
                            ]) ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <?= $this->Form->control('completed', [
                                'type' => 'checkbox',
                                'label' => 'このタスクを完了にする',
                                'class' => 'form-check-input',
                                'id' => 'completed-checkbox'
                            ]) ?>
                        </div>
                    </div>

                    <!-- 更新情報表示 -->
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title">更新情報</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-plus me-1"></i>
                                        作成日: <?= h($todo->created->format('Y年m月d日 H:i')) ?>
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-edit me-1"></i>
                                        最終更新: <?= h($todo->modified->format('Y年m月d日 H:i')) ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <?= $this->Html->link(
                            '<i class="fas fa-times me-2"></i>キャンセル',
                            ['action' => 'view', $todo->id],
                            ['class' => 'btn btn-secondary', 'escape' => false]
                        ) ?>

                        <div>
                            <?= $this->Form->postLink(
                                '<i class="fas fa-trash me-2"></i>削除',
                                ['action' => 'delete', $todo->id],
                                [
                                    'class' => 'btn btn-danger me-2',
                                    'escape' => false,
                                    'confirm' => 'このTODOを削除しますか？'
                                ]
                            ) ?>

                            <?= $this->Form->button(
                                '<i class="fas fa-save me-2"></i>更新',
                                ['type' => 'submit', 'class' => 'btn btn-primary', 'escape' => false]
                            ) ?>
                        </div>
                    </div>

                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS -->
<?php $this->append('css'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.text-danger {
    color: #dc3545 !important;
}
.form-control:invalid {
    border-color: #dc3545;
}
.form-control:valid {
    border-color: #198754;
}
.card.bg-light {
    background-color: #f8f9fa !important;
}
</style>
<?php $this->end(); ?>

<!-- JavaScript -->
<?php $this->append('script'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Bootstrap form validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

// 完了チェックボックスの変更時の視覚効果
document.addEventListener('DOMContentLoaded', function() {
    const completedCheckbox = document.getElementById('completed-checkbox');
    const titleInput = document.querySelector('input[name="title"]');

    if (completedCheckbox && titleInput) {
        function updateTitleStyle() {
            if (completedCheckbox.checked) {
                titleInput.style.textDecoration = 'line-through';
                titleInput.style.color = '#6c757d';
            } else {
                titleInput.style.textDecoration = 'none';
                titleInput.style.color = '#212529';
            }
        }

        // 初期状態の設定
        updateTitleStyle();

        // チェックボックス変更時の処理
        completedCheckbox.addEventListener('change', updateTitleStyle);
    }

    // 期限日の過去日チェック（警告表示のみ）
    const dueDateInput = document.querySelector('input[name="due_date"]');
    if (dueDateInput) {
        dueDateInput.addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const warningDiv = document.getElementById('due-date-warning');
            if (warningDiv) warningDiv.remove();

            if (selectedDate < today) {
                const warning = document.createElement('div');
                warning.id = 'due-date-warning';
                warning.className = 'alert alert-warning alert-sm mt-2';
                warning.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>選択された日付は過去の日付です。';
                this.parentNode.appendChild(warning);
            }
        });
    }
});
</script>
<?php $this->end(); ?>