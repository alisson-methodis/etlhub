<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Catalogs Controller
 *
 * @property \App\Model\Table\CatalogsTable $Catalogs
 */
class CatalogsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Catalogs->find()
            ->contain(['Workspaces', 'Projects']);
        $catalogs = $this->paginate($query);

        $this->set(compact('catalogs'));
    }

    /**
     * View method
     *
     * @param string|null $id Catalog id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $catalog = $this->Catalogs->get($id, contain: ['Workspaces', 'Projects']);
        $this->set(compact('catalog'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $catalog = $this->Catalogs->newEmptyEntity();
        if ($this->request->is('post')) {
            $catalog = $this->Catalogs->patchEntity($catalog, $this->request->getData());
            if ($this->Catalogs->save($catalog)) {
                $this->Flash->success(__('The catalog has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The catalog could not be saved. Please, try again.'));
        }
        $workspaces = $this->Catalogs->Workspaces->find('list', limit: 200)->all();
        $projects = $this->Catalogs->Projects->find('list', limit: 200)->all();
        $this->set(compact('catalog', 'workspaces', 'projects'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Catalog id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $catalog = $this->Catalogs->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $catalog = $this->Catalogs->patchEntity($catalog, $this->request->getData());
            if ($this->Catalogs->save($catalog)) {
                $this->Flash->success(__('The catalog has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The catalog could not be saved. Please, try again.'));
        }
        $workspaces = $this->Catalogs->Workspaces->find('list', limit: 200)->all();
        $projects = $this->Catalogs->Projects->find('list', limit: 200)->all();
        $this->set(compact('catalog', 'workspaces', 'projects'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Catalog id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $catalog = $this->Catalogs->get($id);
        if ($this->Catalogs->delete($catalog)) {
            $this->Flash->success(__('The catalog has been deleted.'));
        } else {
            $this->Flash->error(__('The catalog could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
