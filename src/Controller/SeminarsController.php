<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

/**
 * Seminars Controller
 *
 * @property \App\Model\Table\SeminarsTable $Seminars
 */
class SeminarsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $search = [
            'id' => trim((string)$this->request->getQuery('id', '')),
            'title' => trim((string)$this->request->getQuery('title', '')),
        ];

        $query = $this->Seminars->find();

        if ($search['id'] !== '' && ctype_digit($search['id'])) {
            $query->where(['Seminars.id' => (int)$search['id']]);
        }

        if ($search['title'] !== '') {
            $query->where(['Seminars.title LIKE' => '%' . $search['title'] . '%']);
        }

        $query->orderBy(['Seminars.id' => 'DESC']);

        $this->paginate = [
            'limit' => 3,
            'maxLimit' => 3,
        ];

        $seminars = $this->paginate($query);

        $this->set(compact('seminars', 'search'));
    }

    /**
     * View method
     *
     * @param string|null $id Seminar id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $seminar = $this->Seminars->get($id, contain: []);
        $this->set(compact('seminar'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add(): ?Response
    {
        $seminar = $this->Seminars->newEntity([
            'bosyuu_kbn' => 1,
            'open_flg' => true,
            'bosyuu_flg' => true,
            'del_flg' => false,
        ], ['validate' => false]);

        if ($this->request->is('post')) {
            $seminar = $this->Seminars->patchEntity($seminar, $this->normalizeSeminarData((array)$this->request->getData()));
            if ($this->Seminars->save($seminar)) {
                $this->Flash->success('The seminar has been created.');

                return $this->redirect(['action' => 'view', $seminar->id]);
            }
            $this->Flash->error('Please review the form. Some fields are missing or invalid.');
        }
        $this->set(compact('seminar'));

        return null;
    }

    /**
     * Edit method
     *
     * @param string|null $id Seminar id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null): ?Response
    {
        $seminar = $this->Seminars->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $seminar = $this->Seminars->patchEntity($seminar, $this->normalizeSeminarData((array)$this->request->getData(), (bool)$seminar->del_flg));
            if ($this->Seminars->save($seminar)) {
                $this->Flash->success('The seminar has been updated.');

                return $this->redirect(['action' => 'view', $seminar->id]);
            }
            $this->Flash->error('Please review the form. Some fields are missing or invalid.');
        }
        $this->set(compact('seminar'));

        return null;
    }

    /**
     * Delete method
     *
     * @param string|null $id Seminar id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $seminar = $this->Seminars->get($id);
        if ($this->Seminars->delete($seminar)) {
            $this->Flash->success(__('The seminar has been deleted.'));
        } else {
            $this->Flash->error(__('The seminar could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * @param array<string, mixed> $data Form data
     * @param bool $defaultDeleteFlag Current delete flag for edit
     * @return array<string, mixed>
     */
    private function normalizeSeminarData(array $data, bool $defaultDeleteFlag = false): array
    {
        $data['open_flg'] = (bool)($data['open_flg'] ?? false);
        $data['bosyuu_flg'] = (bool)($data['bosyuu_flg'] ?? false);
        $data['del_flg'] = (bool)($data['del_flg'] ?? $defaultDeleteFlag);

        return $data;
    }
}
