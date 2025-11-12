<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Plugins Controller
 *
 * @property \App\Model\Table\PluginsTable $Plugins
 */
class PluginsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Plugins->find();
        $plugins = $this->paginate($query);

        $this->set(compact('plugins'));
    }

    /**
     * View method
     *
     * @param string|null $id Plugin id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $plugin = $this->Plugins->get($id, contain: ['Tasks']);
        $this->set(compact('plugin'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $plugin = $this->Plugins->newEmptyEntity();
        if ($this->request->is('post')) {
            $plugin = $this->Plugins->patchEntity($plugin, $this->request->getData());
            if ($this->Plugins->save($plugin)) {
                $this->Flash->success(__('The plugin has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The plugin could not be saved. Please, try again.'));
        }
        $this->set(compact('plugin'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Plugin id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $plugin = $this->Plugins->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $plugin = $this->Plugins->patchEntity($plugin, $this->request->getData());
            if ($this->Plugins->save($plugin)) {
                $this->Flash->success(__('The plugin has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The plugin could not be saved. Please, try again.'));
        }
        $this->set(compact('plugin'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Plugin id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $plugin = $this->Plugins->get($id);
        if ($this->Plugins->delete($plugin)) {
            $this->Flash->success(__('The plugin has been deleted.'));
        } else {
            $this->Flash->error(__('The plugin could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
