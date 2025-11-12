<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * TaskDependenciesFixture
 */
class TaskDependenciesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'task_id' => 1,
                'depends_on_id' => 1,
                'type' => 'Lorem ipsum dolor sit amet',
                'execution_order' => 1,
                'created' => 1762912914,
                'modified' => 1762912914,
                'deleted' => 1762912914,
            ],
        ];
        parent::init();
    }
}
