<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Chiikis Controller
 *
 * @property \App\Model\Table\ChiikisTable $Chiikis
 */
class ChiikisController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Chiikis->find();
        $chiikis = $this->paginate($query);

        $this->set(compact('chiikis'));
    }

    /**
     * View method
     *
     * @param string|null $id Chiiki id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $chiiki = $this->Chiikis->get($id, contain: ['Countries']);
        $this->set(compact('chiiki'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $chiiki = $this->Chiikis->newEmptyEntity();
        if ($this->request->is('post')) {
            $chiiki = $this->Chiikis->patchEntity($chiiki, $this->request->getData());
            if ($this->Chiikis->save($chiiki)) {
                $this->Flash->success(__('The chiiki has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The chiiki could not be saved. Please, try again.'));
        }
        $this->set(compact('chiiki'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Chiiki id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $chiiki = $this->Chiikis->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $chiiki = $this->Chiikis->patchEntity($chiiki, $this->request->getData());
            if ($this->Chiikis->save($chiiki)) {
                $this->Flash->success(__('The chiiki has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The chiiki could not be saved. Please, try again.'));
        }
        $this->set(compact('chiiki'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Chiiki id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $chiiki = $this->Chiikis->get($id);
        if ($this->Chiikis->delete($chiiki)) {
            $this->Flash->success(__('The chiiki has been deleted.'));
        } else {
            $this->Flash->error(__('The chiiki could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
