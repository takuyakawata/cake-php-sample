<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Todos Model
 *
 * @method \App\Model\Entity\Todo newEmptyEntity()
 * @method \App\Model\Entity\Todo newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Todo> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Todo get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Todo findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Todo patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Todo> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Todo|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Todo saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Todo> saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Todo> saveManyOrFail(iterable $entities, array $options = [])
 * @method \App\Model\Entity\Todo[]|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Todo> paginate($query = null, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class TodosTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('todos');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('title')
            ->maxLength('title', 255)
            ->requirePresence('title', 'create')
            ->notEmptyString('title', 'タスク名は必須です。');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->boolean('completed')
            ->notEmptyString('completed');

        $validator
            ->scalar('priority')
            ->maxLength('priority', 10)
            ->requirePresence('priority', 'create')
            ->notEmptyString('priority')
            ->inList('priority', ['low', 'medium', 'high'], '優先度は低・中・高のいずれかを選択してください。');

        $validator
            ->date('due_date')
            ->allowEmptyDate('due_date');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        return $rules;
    }

    /**
     * 完了したTODOを検索するファインダー
     *
     * @param \Cake\ORM\Query\SelectQuery $query
     * @param array $options
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findCompleted(SelectQuery $query, array $options): SelectQuery
    {
        return $query->where(['completed' => true]);
    }

    /**
     * 未完了のTODOを検索するファインダー
     *
     * @param \Cake\ORM\Query\SelectQuery $query
     * @param array $options
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findIncomplete(SelectQuery $query, array $options): SelectQuery
    {
        return $query->where(['completed' => false]);
    }

    /**
     * 期限切れのTODOを検索するファインダー
     *
     * @param \Cake\ORM\Query\SelectQuery $query
     * @param array $options
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findOverdue(SelectQuery $query, array $options): SelectQuery
    {
        return $query
            ->where([
                'completed' => false,
                'due_date IS NOT' => null,
                'due_date <' => date('Y-m-d')
            ]);
    }

    /**
     * 優先度別でTODOを検索するファインダー
     *
     * @param \Cake\ORM\Query\SelectQuery $query
     * @param array $options
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findByPriority(SelectQuery $query, array $options): SelectQuery
    {
        $priority = $options['priority'] ?? 'medium';
        return $query->where(['priority' => $priority]);
    }

    /**
     * 期限日でソートするファインダー
     *
     * @param \Cake\ORM\Query\SelectQuery $query
     * @param array $options
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findByDueDate(SelectQuery $query, array $options): SelectQuery
    {
        return $query->orderBy([
            'due_date IS NULL' => 'ASC', // NULL を最後に
            'due_date' => 'ASC'
        ]);
    }

    /**
     * 統計情報を取得
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $total = $this->find()->count();
        $completed = $this->find('completed')->count();
        $incomplete = $this->find('incomplete')->count();
        $overdue = $this->find('overdue')->count();

        return [
            'total' => $total,
            'completed' => $completed,
            'incomplete' => $incomplete,
            'overdue' => $overdue,
            'completion_rate' => $total > 0 ? round(($completed / $total) * 100, 1) : 0
        ];
    }
}