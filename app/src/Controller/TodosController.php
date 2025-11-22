<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Todos Controller
 *
 * @property \App\Model\Table\TodosTable $Todos
 */
class TodosController extends AppController
{
    /**
     * Initialize method
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        // TODOアプリ専用レイアウトを使用
        $this->viewBuilder()->setLayout('todo');
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Todos->find()
            ->orderBy([
                'completed' => 'ASC',  // 未完了を先に表示
                'priority' => 'DESC',  // 優先度順（high, medium, low）
                'due_date IS NULL' => 'ASC', // 期限ありを先に
                'due_date' => 'ASC',
                'created' => 'DESC'
            ]);

        $todos = $this->paginate($query, [
            'limit' => 20,
            'sortableFields' => ['id', 'title', 'priority', 'due_date', 'completed', 'created']
        ]);

        // 統計情報を取得
        $statistics = $this->Todos->getStatistics();

        $this->set(compact('todos', 'statistics'));
    }

    /**
     * View method
     *
     * @param string|null $id Todo id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $todo = $this->Todos->get($id);
        $this->set(compact('todo'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $todo = $this->Todos->newEmptyEntity();

        if ($this->request->is('post')) {
            $todo = $this->Todos->patchEntity($todo, $this->request->getData());

            if ($this->Todos->save($todo)) {
                $this->Flash->success(__('TODOが正常に保存されました。'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('TODOの保存に失敗しました。入力内容を確認してください。'));
        }

        $this->set(compact('todo'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Todo id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $todo = $this->Todos->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $todo = $this->Todos->patchEntity($todo, $this->request->getData());

            if ($this->Todos->save($todo)) {
                $this->Flash->success(__('TODOが正常に更新されました。'));
                return $this->redirect(['action' => 'view', $id]);
            }

            $this->Flash->error(__('TODOの更新に失敗しました。入力内容を確認してください。'));
        }

        $this->set(compact('todo'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Todo id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $todo = $this->Todos->get($id);

        if ($this->Todos->delete($todo)) {
            $this->Flash->success(__('TODOが正常に削除されました。'));
        } else {
            $this->Flash->error(__('TODOの削除に失敗しました。'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Toggle completed status
     *
     * @param string|null $id Todo id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function toggle($id = null)
    {
        $this->request->allowMethod(['post']);
        $todo = $this->Todos->get($id);

        // 完了状態を切り替え
        $todo->completed = !$todo->completed;

        if ($this->Todos->save($todo)) {
            $status = $todo->completed ? '完了' : '未完了';
            $this->Flash->success(__('TODOのステータスを「{0}」に変更しました。', $status));
        } else {
            $this->Flash->error(__('ステータスの変更に失敗しました。'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Bulk operations for multiple todos
     *
     * @return \Cake\Http\Response|null Redirects to index.
     */
    public function bulk()
    {
        $this->request->allowMethod(['post']);

        $action = $this->request->getData('bulk_action');
        $todoIds = $this->request->getData('todo_ids');

        if (empty($todoIds)) {
            $this->Flash->error(__('操作するTODOが選択されていません。'));
            return $this->redirect(['action' => 'index']);
        }

        $count = 0;

        switch ($action) {
            case 'complete':
                $count = $this->Todos->updateAll(
                    ['completed' => true],
                    ['id IN' => $todoIds]
                );
                $this->Flash->success(__('%d件のTODOを完了にしました。', $count));
                break;

            case 'incomplete':
                $count = $this->Todos->updateAll(
                    ['completed' => false],
                    ['id IN' => $todoIds]
                );
                $this->Flash->success(__('%d件のTODOを未完了にしました。', $count));
                break;

            case 'delete':
                $count = $this->Todos->deleteAll(['id IN' => $todoIds]);
                $this->Flash->success(__('%d件のTODOを削除しました。', $count));
                break;

            default:
                $this->Flash->error(__('無効な操作です。'));
                break;
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Statistics page
     *
     * @return void
     */
    public function statistics()
    {
        $statistics = $this->Todos->getStatistics();

        // 優先度別の統計
        $priorityStats = [];
        foreach (['high', 'medium', 'low'] as $priority) {
            $priorityStats[$priority] = [
                'total' => $this->Todos->find('byPriority', ['priority' => $priority])->count(),
                'completed' => $this->Todos->find('byPriority', ['priority' => $priority])
                    ->find('completed')->count(),
            ];
        }

        // 期限別の統計
        $dueDateStats = [
            'overdue' => $this->Todos->find('overdue')->count(),
            'no_due_date' => $this->Todos->find()
                ->where(['due_date IS' => null, 'completed' => false])->count(),
        ];

        $this->set(compact('statistics', 'priorityStats', 'dueDateStats'));
    }
}