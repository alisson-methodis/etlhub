<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ExecutionLogsFixture
 */
class ExecutionLogsFixture extends TestFixture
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
                'workspace_id' => 1,
                'start_time' => 1762912914,
                'end_time' => 1762912914,
                'status' => 'Lorem ipsum dolor sit amet',
                'output' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'created' => 1762912914,
                'modified' => 1762912914,
                'deleted' => 1762912914,
            ],
        ];
        parent::init();
    }
}
