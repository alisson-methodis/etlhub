<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Workspaces Controller
 *
 * @property \App\Model\Table\WorkspacesTable $Workspaces
 */
class WorkspacesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Workspaces->find();
        $workspaces = $this->paginate($query);

        $this->set(compact('workspaces'));
    }

    /**
     * View method
     *
     * @param string|null $id Workspace id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $workspace = $this->Workspaces->get($id, contain: ['Catalogs', 'ExecutionLogs', 'Instances', 'Preferences', 'Projects', 'Tags', 'Tasks']);
        $this->set(compact('workspace'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $workspace = $this->Workspaces->newEmptyEntity();
        if ($this->request->is('post')) {
            $workspace = $this->Workspaces->patchEntity($workspace, $this->request->getData());
            if ($this->Workspaces->save($workspace)) {
                $this->Flash->success(__('The workspace has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The workspace could not be saved. Please, try again.'));
        }
        $this->set(compact('workspace'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Workspace id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $workspace = $this->Workspaces->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $workspace = $this->Workspaces->patchEntity($workspace, $this->request->getData());
            if ($this->Workspaces->save($workspace)) {
                $this->Flash->success(__('The workspace has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The workspace could not be saved. Please, try again.'));
        }
        $this->set(compact('workspace'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Workspace id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $workspace = $this->Workspaces->get($id);
        if ($this->Workspaces->delete($workspace)) {
            $this->Flash->success(__('The workspace has been deleted.'));
        } else {
            $this->Flash->error(__('The workspace could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
