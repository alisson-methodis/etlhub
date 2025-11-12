<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Instances Controller
 *
 * @property \App\Model\Table\InstancesTable $Instances
 */
class InstancesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Instances->find()
            ->contain(['Workspaces']);
        $instances = $this->paginate($query);

        $this->set(compact('instances'));
    }
}
