<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Database\Schema\TableSchemaInterface;
use Cake\Http\Response;

/**
 * @property \App\Model\Table\ZyukousyasTable $Zyukousyas
 */
class ZyukousyasController extends AppController
{
    /**
     * @return \Cake\Http\Response|null|void
     */
    public function index()
    {
        $schema = $this->Zyukousyas->getSchema();
        $displayColumns = $this->getDisplayColumns($schema);
        $searchableColumns = $this->getSearchableColumns($schema);
        $keyword = trim((string)$this->request->getQuery('keyword', ''));

        $query = $this->Zyukousyas->find();

        if ($keyword !== '' && $searchableColumns !== []) {
            $orConditions = [];
            foreach ($searchableColumns as $column) {
                $orConditions[$this->Zyukousyas->aliasField($column) . ' LIKE'] = '%' . $keyword . '%';
            }
            $query->where(['OR' => $orConditions]);
        }
@pr($orConditions);
//exit();

        $primaryKey = (array)$this->Zyukousyas->getPrimaryKey();
        if ($primaryKey !== []) {
            $query->orderBy([$this->Zyukousyas->aliasField($primaryKey[0]) => 'DESC']);
        }

        $zyukousyas = $this->paginate($query, [
            'limit' => 20,
            'maxLimit' => 100,
        ]);

        $this->set(compact('zyukousyas', 'displayColumns', 'keyword'));
    }

    public function view($id = null)
    {
        $zyukousya = $this->Zyukousyas->get($id);
        $schema = $this->Zyukousyas->getSchema();
        $detailColumns = $this->getDetailColumns($schema);

        $this->set(compact('zyukousya', 'detailColumns'));
    }

    public function add(): ?Response
    {
        $zyukousya = $this->Zyukousyas->newEmptyEntity();
        $schema = $this->Zyukousyas->getSchema();

        if ($this->request->is('post')) {
            $zyukousya = $this->Zyukousyas->patchEntity($zyukousya, $this->normalizeRequestData((array)$this->request->getData(), $schema));
            if ($this->Zyukousyas->save($zyukousya)) {
                $this->Flash->success('Zyukousya record has been saved.');

                return $this->redirect(['action' => 'view', $zyukousya->id]);
            }

            $this->Flash->error('Zyukousya record could not be saved. Please review the form.');
        }

        $fields = $this->buildFormFields($schema);
        $this->set(compact('zyukousya', 'fields'));

        return null;
    }

    public function edit($id = null): ?Response
    {
        $zyukousya = $this->Zyukousyas->get($id);
        $schema = $this->Zyukousyas->getSchema();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $zyukousya = $this->Zyukousyas->patchEntity($zyukousya, $this->normalizeRequestData((array)$this->request->getData(), $schema));
            if ($this->Zyukousyas->save($zyukousya)) {
                $this->Flash->success('Zyukousya record has been updated.');

                return $this->redirect(['action' => 'view', $zyukousya->id]);
            }

            $this->Flash->error('Zyukousya record could not be updated. Please review the form.');
        }

        $fields = $this->buildFormFields($schema);
        $this->set(compact('zyukousya', 'fields'));

        return null;
    }

    public function delete($id = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $zyukousya = $this->Zyukousyas->get($id);

        if ($this->Zyukousyas->delete($zyukousya)) {
            $this->Flash->success('Zyukousya record has been deleted.');
        } else {
            $this->Flash->error('Zyukousya record could not be deleted.');
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * @return list<string>
     */
    private function getDisplayColumns(TableSchemaInterface $schema): array
    {
        $preferred = [];
        foreach ($schema->columns() as $column) {
            $type = $schema->getColumnType($column);
            if (in_array($type, ['string', 'text', 'integer', 'biginteger', 'boolean', 'date', 'datetime'], true)) {
                $preferred[] = $column;
            }
        }

        return array_slice($preferred !== [] ? $preferred : $schema->columns(), 0, 6);
    }

    /**
     * @return list<string>
     */
    private function getDetailColumns(TableSchemaInterface $schema): array
    {
        return $schema->columns();
    }

    /**
     * @return list<string>
     */
    private function getSearchableColumns(TableSchemaInterface $schema): array
    {
        $columns = [];
        foreach ($schema->columns() as $column) {
            $type = $schema->getColumnType($column);
            if (in_array($type, ['string', 'text'], true)) {
                $columns[] = $column;
            }
        }

        return $columns;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function buildFormFields(TableSchemaInterface $schema): array
    {
        $fields = [];
        $primaryKeys = (array)$this->Zyukousyas->getPrimaryKey();

        foreach ($schema->columns() as $column) {
            if (in_array($column, $primaryKeys, true)) {
                continue;
            }

            $fields[] = [
                'name' => $column,
                'label' => $this->humanizeFieldName($column),
                'type' => $this->getFormControlType($schema, $column),
                'required' => !$schema->isNullable($column) && $schema->getColumnDefault($column) === null,
            ];
        }

        return $fields;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function normalizeRequestData(array $data, TableSchemaInterface $schema): array
    {
        foreach ($schema->columns() as $column) {
            if (!array_key_exists($column, $data)) {
                continue;
            }

            $type = $schema->getColumnType($column);
            if ($type === 'boolean') {
                $data[$column] = (bool)$data[$column];
                continue;
            }

            if (is_string($data[$column])) {
                $trimmed = trim($data[$column]);
                if ($trimmed === '' && $schema->isNullable($column)) {
                    $data[$column] = null;
                } else {
                    $data[$column] = $trimmed;
                }
            }
        }

        return $data;
    }

    private function getFormControlType(TableSchemaInterface $schema, string $column): string
    {
        return match ($schema->getColumnType($column)) {
            'text' => 'textarea',
            'boolean' => 'checkbox',
            'integer', 'biginteger' => 'number',
            'decimal', 'float' => 'number',
            'date' => 'date',
            'datetime', 'timestamp' => 'datetime-local',
            'time' => 'time',
            default => str_contains($column, 'password') ? 'password' : 'text',
        };
    }

    private function humanizeFieldName(string $field): string
    {
        return ucwords(str_replace('_', ' ', $field));
    }
}
