<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * DataLevels Controller
 *
 * @property \App\Model\Table\DataLevelsTable $DataLevels
 */
class DataLevelsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->DataLevels->find()->order('DataLevels.level ASC');
        $dataLevels = $this->paginate($query);

        $this->set(compact('dataLevels'));
    }

    /**
     * View method
     *
     * @param string|null $id Data Level id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $dataLevel = $this->DataLevels->get($id, contain: ['Tasks']);
        $this->set(compact('dataLevel'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $dataLevel = $this->DataLevels->newEmptyEntity();
        if ($this->request->is('post')) {
            $dataLevel = $this->DataLevels->patchEntity($dataLevel, $this->request->getData());
            if ($this->DataLevels->save($dataLevel)) {
                $this->Flash->success(__('The data level has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The data level could not be saved. Please, try again.'));
        }
        $this->set(compact('dataLevel'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Data Level id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $dataLevel = $this->DataLevels->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $dataLevel = $this->DataLevels->patchEntity($dataLevel, $this->request->getData());
            if ($this->DataLevels->save($dataLevel)) {
                $this->Flash->success(__('The data level has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The data level could not be saved. Please, try again.'));
        }
        $this->set(compact('dataLevel'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Data Level id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $dataLevel = $this->DataLevels->get($id);
        if ($this->DataLevels->delete($dataLevel)) {
            $this->Flash->success(__('The data level has been deleted.'));
        } else {
            $this->Flash->error(__('The data level could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
