<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\I18n\DateTime;

/**
 * Todo Entity
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property bool $completed
 * @property string $priority
 * @property \Cake\I18n\Date|null $due_date
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property-read bool $is_overdue
 * @property-read bool $is_due_soon
 */
class Todo extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'title' => true,
        'description' => true,
        'completed' => true,
        'priority' => true,
        'due_date' => true,
        'created' => true,
        'modified' => true,
    ];

    /**
     * 期限切れかどうかを判定する仮想フィールド
     *
     * @return bool
     */
    protected function _getIsOverdue(): bool
    {
        if ($this->due_date === null) {
            return false;
        }

        $today = new DateTime('today');
        return $this->due_date < $today;
    }

    /**
     * 期限が近いかどうかを判定する仮想フィールド（3日以内）
     *
     * @return bool
     */
    protected function _getIsDueSoon(): bool
    {
        if ($this->due_date === null || $this->completed) {
            return false;
        }

        $today = new DateTime('today');
        $threeDaysLater = $today->addDays(3);

        return $this->due_date >= $today && $this->due_date <= $threeDaysLater;
    }

    /**
     * 優先度の表示名を取得
     *
     * @return string
     */
    public function getPriorityText(): string
    {
        return match($this->priority) {
            'high' => '高',
            'medium' => '中',
            'low' => '低',
            default => '未設定'
        };
    }

    /**
     * 優先度のCSSクラスを取得
     *
     * @return string
     */
    public function getPriorityClass(): string
    {
        return match($this->priority) {
            'high' => 'badge bg-danger',
            'medium' => 'badge bg-warning',
            'low' => 'badge bg-info',
            default => 'badge bg-secondary'
        };
    }

    /**
     * ステータスの表示名を取得
     *
     * @return string
     */
    public function getStatusText(): string
    {
        return $this->completed ? '完了' : '未完了';
    }

    /**
     * ステータスのCSSクラスを取得
     *
     * @return string
     */
    public function getStatusClass(): string
    {
        return $this->completed ? 'badge bg-success' : 'badge bg-secondary';
    }
}