<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * MailKekkas Controller
 *
 * @property \App\Model\Table\MailKekkasTable $MailKekkas
 */
class MailKekkasController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->MailKekkas->find()
            ->contain(['Mails', 'Anzens']);
        $mailKekkas = $this->paginate($query);

        $this->set(compact('mailKekkas'));
    }

    /**
     * View method
     *
     * @param string|null $id Mail Kekka id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $mailKekka = $this->MailKekkas->get($id, contain: ['Mails', 'Anzens']);
        $this->set(compact('mailKekka'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $mailKekka = $this->MailKekkas->newEmptyEntity();
        if ($this->request->is('post')) {
            $mailKekka = $this->MailKekkas->patchEntity($mailKekka, $this->request->getData());
            if ($this->MailKekkas->save($mailKekka)) {
                $this->Flash->success(__('The mail kekka has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The mail kekka could not be saved. Please, try again.'));
        }
        $mails = $this->MailKekkas->Mails->find('list', limit: 200)->all();
        $anzens = $this->MailKekkas->Anzens->find('list', limit: 200)->all();
        $this->set(compact('mailKekka', 'mails', 'anzens'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Mail Kekka id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $mailKekka = $this->MailKekkas->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $mailKekka = $this->MailKekkas->patchEntity($mailKekka, $this->request->getData());
            if ($this->MailKekkas->save($mailKekka)) {
                $this->Flash->success(__('The mail kekka has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The mail kekka could not be saved. Please, try again.'));
        }
        $mails = $this->MailKekkas->Mails->find('list', limit: 200)->all();
        $anzens = $this->MailKekkas->Anzens->find('list', limit: 200)->all();
        $this->set(compact('mailKekka', 'mails', 'anzens'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Mail Kekka id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $mailKekka = $this->MailKekkas->get($id);
        if ($this->MailKekkas->delete($mailKekka)) {
            $this->Flash->success(__('The mail kekka has been deleted.'));
        } else {
            $this->Flash->error(__('The mail kekka could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
