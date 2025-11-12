<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Tasks Controller
 *
 * @property \App\Model\Table\TasksTable $Tasks
 */
class TasksController extends AppController
{

    public function initialize(): void
    {
        parent::initialize();
        // passar parâmetro api_key ao componente Cronicle
        $apiKey = getenv('CRONICLE_ARQ_API_KEY') ?: '53d5edaf758e36ccfa79f40eca59b679';
        $this->loadComponent('Cronicle', ['api_key' => $apiKey]);
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Tasks->find()
            ->contain(['Workspaces', 'Projects', 'Plugins', 'DataLevels']);

        $dataLevelId = $this->request->getQuery('data_level_id');
        if ($dataLevelId !== null && $dataLevelId !== '') {
            $query->where(['Tasks.data_level_id' => (int)$dataLevelId]);
        }

        $this->set('data_level_id', $dataLevelId);
        $tasks = $this->paginate($query);

        $this->set(compact('tasks'));
    }

    /**
     * View method
     *
     * @param string|null $id Task id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $task = $this->Tasks->get($id, contain: ['Workspaces', 'Projects', 'Plugins', 'DataLevels', 'Tags', 'ExecutionLogs', 'TaskDependencies']);
        $this->set(compact('task'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $task = $this->Tasks->newEmptyEntity();
        if ($this->request->is('post')) {
            $task = $this->Tasks->patchEntity($task, $this->request->getData());
            $category = $this->Tasks->DataLevels->find()
                ->where(['id' => $task->data_level_id])
                ->first()
                ?->category_cronicle;
            $plugin = $this->Tasks->Plugins->find()
                ->where(['id' => $task->plugin_id])
                ->first()
                ?->key;

            if ($this->Tasks->save($task)) {

                $response = $this->Cronicle->create_event([
                    'title' => $task->name,
                    'enabled' => $task->active ? 1 : 0,
                    'category' => $category,
                    'plugin' => $plugin,
                    'target' => 'allgrp'
                ]);

                $task->cronicle_event = $response['data']['id'] ?? null;
                $this->Tasks->save($task);

                $this->Flash->success(__('The task has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The task could not be saved. Please, try again.'));
        }
        $workspaces = $this->Tasks->Workspaces->find('list', limit: 200)->all();
        $projects = $this->Tasks->Projects->find('list', limit: 200)->all();
        $plugins = $this->Tasks->Plugins->find('list', limit: 200)->all();
        $dataLevels = $this->Tasks->DataLevels->find('list', limit: 200)->all();
        $tags = $this->Tasks->Tags->find('list', limit: 200)->all();
        $this->set(compact('task', 'workspaces', 'projects', 'plugins', 'dataLevels', 'tags'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Task id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $task = $this->Tasks->get($id, contain: ['Tags']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $task = $this->Tasks->patchEntity($task, $this->request->getData());
            if ($this->Tasks->save($task)) {
                $this->Flash->success(__('The task has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The task could not be saved. Please, try again.'));
        }
        $workspaces = $this->Tasks->Workspaces->find('list', limit: 200)->all();
        $projects = $this->Tasks->Projects->find('list', limit: 200)->all();
        $plugins = $this->Tasks->Plugins->find('list', limit: 200)->all();
        $dataLevels = $this->Tasks->DataLevels->find('list', limit: 200)->all();
        $tags = $this->Tasks->Tags->find('list', limit: 200)->all();
        $this->set(compact('task', 'workspaces', 'projects', 'plugins', 'dataLevels', 'tags'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Task id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $task = $this->Tasks->get($id);
        if ($this->Tasks->delete($task)) {
            $this->Flash->success(__('The task has been deleted.'));
        } else {
            $this->Flash->error(__('The task could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * History method
     *
     * @param string|null $id Task id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function history($id = null)
    {
        $task = $this->Tasks->get($id);
        $params = ['id' => $task->cronicle_event];
        $eventHistory = $this->Cronicle->get_event_history($params);
        $this->set(compact('task', 'eventHistory'));
    }

    public function get_cronicle_lists($endpoint = '')
    {
        return $this->Cronicle->$endpoint([]);
    }

    public function getPlugins()
    {
        $plugins = $this->Cronicle->get_plugins([]);
        pr($plugins); exit;
        $this->set(compact('plugins'));
    }

    public function getCategories()
    {
        $categories = $this->Cronicle->get_categories([]);
        pr($categories); exit;
        $this->set(compact('categories'));
    }

}
