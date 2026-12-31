<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Anzens Controller
 *
 * @property \App\Model\Table\AnzensTable $Anzens
 */
class AnzensController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */

    public function index(): void
    {
        $value = $this->request->getQuery('search', '');
        $search = is_string($value) ? trim($value) : '';

        $query = $this->Anzens->find()
            ->contain(['Chiikis', 'Countries']);

        $terms = preg_split('/[\s　]+/u', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        foreach ($terms as $term) {
            $like = '%' . $term . '%';
            $query->where(['OR' => [
                'Anzens.caption LIKE' => $like,
                'Anzens.message LIKE' => $like,
                'Anzens.country2 LIKE' => $like,
                // 'Anzens.chiiki1 LIKE' => $like,
                // 'Anzens.chiiki2 LIKE' => $like,
                // 'Anzens.chiiki3 LIKE' => $like,
                // 'Anzens.chiiki4 LIKE' => $like,
                // 'Anzens.chiiki5 LIKE' => $like,
                // 'Anzens.chiiki6 LIKE' => $like,
                // 'Anzens.chiiki7 LIKE' => $like,
                'Countries.country_name LIKE' => $like,
                'Chiikis.chiiki_name LIKE' => $like,
            ]]);
        }

        $anzens = $this->paginate($query);
        $this->set(compact('anzens', 'search'));
    }

    /**
     * View method
     *
     * @param string|null $id Anzen id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $anzen = $this->Anzens->get($id, contain: ['Chiikis', 'Countries', 'MailKekkas']);
        $this->set(compact('anzen'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $anzen = $this->Anzens->newEmptyEntity();
        if ($this->request->is('post')) {
            $anzen = $this->Anzens->patchEntity($anzen, $this->request->getData());
            if ($this->Anzens->save($anzen)) {
                $this->Flash->success(__('The anzen has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The anzen could not be saved. Please, try again.'));
        }
        $chiikis = $this->Anzens->Chiikis->find('list', limit: 200)->all();
        $countries = $this->Anzens->Countries->find('list', limit: 200)->all();
        $this->set(compact('anzen', 'chiikis', 'countries'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Anzen id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $anzen = $this->Anzens->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $anzen = $this->Anzens->patchEntity($anzen, $this->request->getData());
            if ($this->Anzens->save($anzen)) {
                $this->Flash->success(__('The anzen has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The anzen could not be saved. Please, try again.'));
        }
        $chiikis = $this->Anzens->Chiikis->find('list', limit: 200)->all();
        $countries = $this->Anzens->Countries->find('list', limit: 200)->all();
        $this->set(compact('anzen', 'chiikis', 'countries'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Anzen id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $anzen = $this->Anzens->get($id);
        if ($this->Anzens->delete($anzen)) {
            $this->Flash->success(__('The anzen has been deleted.'));
        } else {
            $this->Flash->error(__('The anzen could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
