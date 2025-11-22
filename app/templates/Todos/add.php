<?php
/**
 * TODO新規作成画面テンプレート
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Todo $todo
 */
?>

<?php $this->assign('title', '新規TODO作成'); ?>

<div class="todos add content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><?= __('新規TODO作成') ?></h3>
        <?= $this->Html->link(__('一覧に戻る'), ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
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
                                'class' => 'form-select',
                                'default' => 'medium'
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

                    <div class="d-flex justify-content-between">
                        <?= $this->Html->link(
                            '<i class="fas fa-times me-2"></i>キャンセル',
                            ['action' => 'index'],
                            ['class' => 'btn btn-secondary', 'escape' => false]
                        ) ?>

                        <?= $this->Form->button(
                            '<i class="fas fa-save me-2"></i>保存',
                            ['type' => 'submit', 'class' => 'btn btn-primary', 'escape' => false]
                        ) ?>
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

// 期限日の過去日チェック（警告表示のみ）
document.addEventListener('DOMContentLoaded', function() {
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