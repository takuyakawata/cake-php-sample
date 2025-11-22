<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Todos seed.
 */
class TodosSeed extends BaseSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * https://book.cakephp.org/migrations/4/en/seeding.html
     *
     * @return void
     */
    public function run(): void
    {
        $data = [
            [
                'title' => 'CakePHPの学習',
                'description' => 'CakePHPの基本的な使い方を学習する',
                'completed' => false,
                'priority' => 'high',
                'due_date' => date('Y-m-d', strtotime('+7 days')),
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'データベース設計の見直し',
                'description' => 'テーブル構造を最適化する',
                'completed' => true,
                'priority' => 'medium',
                'due_date' => date('Y-m-d', strtotime('-2 days')),
                'created' => date('Y-m-d H:i:s', strtotime('-5 days')),
                'modified' => date('Y-m-d H:i:s', strtotime('-1 day')),
            ],
            [
                'title' => 'UIデザインの改善',
                'description' => 'ユーザーインターフェースをより使いやすくする',
                'completed' => false,
                'priority' => 'medium',
                'due_date' => date('Y-m-d', strtotime('+14 days')),
                'created' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'modified' => date('Y-m-d H:i:s', strtotime('-3 days')),
            ],
            [
                'title' => 'テストケースの作成',
                'description' => 'ユニットテストとインテグレーションテストを作成',
                'completed' => false,
                'priority' => 'high',
                'due_date' => date('Y-m-d', strtotime('+3 days')),
                'created' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'modified' => date('Y-m-d H:i:s', strtotime('-1 day')),
            ],
            [
                'title' => 'ドキュメント整備',
                'description' => 'APIドキュメントとユーザーマニュアルを作成',
                'completed' => false,
                'priority' => 'low',
                'due_date' => null,
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'セキュリティ監査',
                'description' => 'アプリケーションのセキュリティ脆弱性をチェック',
                'completed' => false,
                'priority' => 'high',
                'due_date' => date('Y-m-d', strtotime('-1 day')), // 期限切れのサンプル
                'created' => date('Y-m-d H:i:s', strtotime('-10 days')),
                'modified' => date('Y-m-d H:i:s', strtotime('-10 days')),
            ],
            [
                'title' => 'パフォーマンス最適化',
                'description' => 'データベースクエリとページ読み込み速度の最適化',
                'completed' => true,
                'priority' => 'medium',
                'due_date' => date('Y-m-d', strtotime('-5 days')),
                'created' => date('Y-m-d H:i:s', strtotime('-15 days')),
                'modified' => date('Y-m-d H:i:s', strtotime('-3 days')),
            ],
            [
                'title' => 'バックアップシステム構築',
                'description' => '定期的なデータバックアップシステムを構築',
                'completed' => false,
                'priority' => 'low',
                'due_date' => date('Y-m-d', strtotime('+30 days')),
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ]
        ];

        $table = $this->table('todos');
        $table->insert($data)->save();
    }
}
