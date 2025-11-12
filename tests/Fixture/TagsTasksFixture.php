<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * TagsTasksFixture
 */
class TagsTasksFixture extends TestFixture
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
                'tag_id' => 1,
                'task_id' => 1,
                'created' => 1762912914,
                'modified' => 1762912914,
                'deleted' => 1762912914,
            ],
        ];
        parent::init();
    }
}
