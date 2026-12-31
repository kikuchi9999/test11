<?php
declare(strict_types=1);

namespace App\Command;

use App\Model\Table\LineupsTable;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Command\Command;
use RuntimeException;

/** Imports Commerce Creator product CSV data into lineups. */
class ImportLineupsCommand extends Command
{
    private const REQUIRED_COLUMNS = [
        '商品番号' => 'no',
        '商品名' => 'name',
        '商品説明（大）' => 'comment',
        '本体価格' => 'price',
    ];

    private const MAX_ERROR_MESSAGES = 10;

    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser = parent::buildOptionParser($parser);
        $parser->setDescription('ccGoods.csv を lineups にインポートします。');
        $parser->addArgument('file', [
            'help' => 'インポートするCSVファイルのパス',
            'required' => true,
        ]);
        $parser->addOption('dry-run', [
            'boolean' => true,
            'help' => 'データベースを変更せず、検証結果と件数だけを表示します。',
        ]);

        return $parser;
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $file = (string)$args->getArgument('file');
        if (!is_file($file) || !is_readable($file)) {
            $io->err(sprintf('CSVファイルを読み込めません: %s', $file));

            return static::CODE_ERROR;
        }

        try {
            [$rows, $skipped] = $this->readRows($file);
        } catch (RuntimeException $e) {
            $io->err($e->getMessage());

            return static::CODE_ERROR;
        }

        /** @var \App\Model\Table\LineupsTable $lineups */
        $lineups = $this->fetchTable('Lineups');
        $existing = $this->findExistingRows($lineups, $rows);
        $updates = count($existing);
        $inserts = count($rows) - $updates;

        $io->out(sprintf('検証済み: %d件（スキップ: %d件）', count($rows), $skipped));
        $io->out(sprintf('更新予定: %d件、新規追加予定: %d件', $updates, $inserts));

        if ($args->getOption('dry-run')) {
            $io->success('dry-run のため、データベースは変更していません。');

            return static::CODE_SUCCESS;
        }

        try {
            $lineups->getConnection()->transactional(function () use ($lineups, $rows, $existing): void {
                foreach ($rows as $row) {
                    $entity = $existing[$row['no']] ?? $lineups->newEmptyEntity();
                    $entity = $lineups->patchEntity($entity, $row);
                    $lineups->saveOrFail($entity);
                }
            });
        } catch (\Throwable $e) {
            $io->err('インポートに失敗したため、変更はロールバックされました。');
            $io->err($e->getMessage());

            return static::CODE_ERROR;
        }

        $io->success(sprintf('インポート完了: 更新 %d件、新規追加 %d件、スキップ %d件', $updates, $inserts, $skipped));

        return static::CODE_SUCCESS;
    }

    /**
     * @return array{0: list<array{no: string, name: string, comment: string, price: string}>, 1: int}
     */
    private function readRows(string $file): array
    {
        $handle = fopen($file, 'rb');
        if ($handle === false) {
            throw new RuntimeException('CSVファイルを開けません。');
        }

        try {
            $sample = (string)fgets($handle);
            rewind($handle);
            $encoding = mb_detect_encoding($sample, ['UTF-8', 'SJIS-win', 'CP932'], true);
            if ($encoding === false) {
                throw new RuntimeException('CSVの文字コードを判定できません。UTF-8またはShift_JISで保存してください。');
            }
            if ($encoding !== 'UTF-8') {
                stream_filter_append($handle, 'convert.iconv.CP932/UTF-8', STREAM_FILTER_READ);
            }

            $header = fgetcsv($handle);
            if ($header === false) {
                throw new RuntimeException('CSVにヘッダー行がありません。');
            }
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]) ?? $header[0];
            $indexes = $this->columnIndexes($header);

            $rows = [];
            $errors = [];
            $skipped = 0;
            $line = 1;
            while (($values = fgetcsv($handle)) !== false) {
                $line++;
                if ($values === [null] || $values === []) {
                    $skipped++;

                    continue;
                }

                $row = [];
                foreach (self::REQUIRED_COLUMNS as $csvColumn => $field) {
                    $row[$field] = $values[$indexes[$csvColumn]] ?? '';
                }
                $row['no'] = trim($row['no']);
                $row['price'] = str_replace(',', '', trim($row['price']));

                $rowErrors = $this->validateRow($row, $line, $rows);
                if ($rowErrors !== []) {
                    array_push($errors, ...$rowErrors);

                    continue;
                }
                $rows[$row['no']] = $row;
            }

            if ($errors !== []) {
                $messages = array_slice($errors, 0, self::MAX_ERROR_MESSAGES);
                if (count($errors) > self::MAX_ERROR_MESSAGES) {
                    $messages[] = sprintf('ほか %d件のエラーがあります。', count($errors) - self::MAX_ERROR_MESSAGES);
                }
                throw new RuntimeException("CSVの検証に失敗しました。\n" . implode("\n", $messages));
            }
            if ($rows === []) {
                throw new RuntimeException('インポート可能なデータ行がありません。');
            }

            return [array_values($rows), $skipped];
        } finally {
            fclose($handle);
        }
    }

    /** @param list<string> $header @return array<string, int> */
    private function columnIndexes(array $header): array
    {
        $indexes = [];
        foreach (array_keys(self::REQUIRED_COLUMNS) as $column) {
            $index = array_search($column, $header, true);
            if ($index === false) {
                throw new RuntimeException(sprintf('必要なCSV列がありません: %s', $column));
            }
            $indexes[$column] = $index;
        }

        return $indexes;
    }

    /**
     * @param array{no: string, name: string, comment: string, price: string} $row
     * @param array<string, array{no: string, name: string, comment: string, price: string}> $rows
     * @return list<string>
     */
    private function validateRow(array $row, int $line, array $rows): array
    {
        $errors = [];
        if ($row['no'] === '' || mb_strlen($row['no']) > 8) {
            $errors[] = sprintf('%d行目: 商品番号は1〜8文字で指定してください。', $line);
        } elseif (isset($rows[$row['no']])) {
            $errors[] = sprintf('%d行目: 商品番号「%s」が重複しています。', $line, $row['no']);
        }
        if (mb_strlen($row['name']) > 126) {
            $errors[] = sprintf('%d行目: 商品名が126文字を超えています。', $line);
        }
        if (mb_strlen($row['comment']) > 256) {
            $errors[] = sprintf('%d行目: 商品説明（大）が256文字を超えています。', $line);
        }
        if (!preg_match('/^\d+$/', $row['price']) || strlen($row['price']) > 10) {
            $errors[] = sprintf('%d行目: 本体価格は0〜9999999999の整数で指定してください。', $line);
        }

        return $errors;
    }

    /**
     * @param list<array{no: string, name: string, comment: string, price: string}> $rows
     * @return array<string, \Cake\Datasource\EntityInterface>
     */
    private function findExistingRows(LineupsTable $lineups, array $rows): array
    {
        $nos = array_column($rows, 'no');
        $entities = $lineups->find()->where(['no IN' => $nos])->all();
        $existing = [];
        foreach ($entities as $entity) {
            $existing[(string)$entity->get('no')] = $entity;
        }

        return $existing;
    }
}
