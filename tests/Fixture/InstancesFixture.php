<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * InstancesFixture
 */
class InstancesFixture extends TestFixture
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
                'workspace_id' => 1,
                'name' => 'Lorem ipsum dolor sit amet',
                'ip_address' => 'Lorem ipsum dolor sit amet',
                'port' => 1,
                'active' => 1,
                'created' => 1762912914,
                'modified' => 1762912914,
                'deleted' => 1762912914,
            ],
        ];
        parent::init();
    }
}
