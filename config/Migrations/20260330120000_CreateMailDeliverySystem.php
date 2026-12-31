<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateMailDeliverySystem extends AbstractMigration
{
    public function up(): void
    {
        if (!$this->hasTable('users')) {
            $users = $this->table('users')
                ->addColumn('name', 'string', ['limit' => 100])
                ->addColumn('email', 'string', ['limit' => 255])
                ->addColumn('password', 'string', ['limit' => 255])
                ->addColumn('to_flg', 'boolean', ['default' => 1])
                ->addColumn('delete_flg', 'boolean', ['default' => 0])
                ->addColumn('created', 'datetime', ['null' => true])
                ->addColumn('modified', 'datetime', ['null' => true])
                ->addIndex(['email'], ['unique' => true])
                ->addIndex(['delete_flg', 'to_flg']);
            $users->create();
        } else {
            $users = $this->table('users');
            if (!$users->hasColumn('name')) {
                $users->addColumn('name', 'string', ['limit' => 100, 'null' => true]);
            }
            if (!$users->hasColumn('email')) {
                $users->addColumn('email', 'string', ['limit' => 255, 'null' => true]);
            }
            if (!$users->hasColumn('password')) {
                $users->addColumn('password', 'string', ['limit' => 255, 'null' => true]);
            }
            if (!$users->hasColumn('to_flg')) {
                $users->addColumn('to_flg', 'boolean', ['default' => 1]);
            }
            if (!$users->hasColumn('delete_flg')) {
                $users->addColumn('delete_flg', 'boolean', ['default' => 0]);
            }
            if (!$users->hasColumn('created')) {
                $users->addColumn('created', 'datetime', ['null' => true]);
            }
            if (!$users->hasColumn('modified')) {
                $users->addColumn('modified', 'datetime', ['null' => true]);
            }
            $users->update();
        }

        if (!$this->hasTable('mails')) {
            $mails = $this->table('mails')
                ->addColumn('caption', 'string', ['limit' => 255])
                ->addColumn('message', 'text')
                ->addColumn('filename1', 'string', ['limit' => 255, 'null' => true])
                ->addColumn('filename2', 'string', ['limit' => 255, 'null' => true])
                ->addColumn('filename3', 'string', ['limit' => 255, 'null' => true])
                ->addColumn('tsuika_email', 'text', ['null' => true])
                ->addColumn('delete_flg', 'boolean', ['default' => 0])
                ->addColumn('to_flg', 'boolean', ['default' => 1])
                ->addColumn('soushinbi', 'datetime', ['null' => true])
                ->addColumn('created', 'datetime', ['null' => true])
                ->addColumn('modified', 'datetime', ['null' => true])
                ->addIndex(['delete_flg', 'to_flg']);
            $mails->create();
        } else {
            $mails = $this->table('mails');
            if (!$mails->hasColumn('caption')) {
                $mails->addColumn('caption', 'string', ['limit' => 255, 'null' => true]);
            }
            if (!$mails->hasColumn('message')) {
                $mails->addColumn('message', 'text', ['null' => true]);
            }
            if (!$mails->hasColumn('filename1')) {
                $mails->addColumn('filename1', 'string', ['limit' => 255, 'null' => true]);
            }
            if (!$mails->hasColumn('filename2')) {
                $mails->addColumn('filename2', 'string', ['limit' => 255, 'null' => true]);
            }
            if (!$mails->hasColumn('filename3')) {
                $mails->addColumn('filename3', 'string', ['limit' => 255, 'null' => true]);
            }
            if (!$mails->hasColumn('tsuika_email')) {
                $mails->addColumn('tsuika_email', 'text', ['null' => true]);
            }
            if (!$mails->hasColumn('delete_flg')) {
                $mails->addColumn('delete_flg', 'boolean', ['default' => 0]);
            }
            if (!$mails->hasColumn('to_flg')) {
                $mails->addColumn('to_flg', 'boolean', ['default' => 1]);
            }
            if (!$mails->hasColumn('soushinbi')) {
                $mails->addColumn('soushinbi', 'datetime', ['null' => true]);
            }
            if (!$mails->hasColumn('created')) {
                $mails->addColumn('created', 'datetime', ['null' => true]);
            }
            if (!$mails->hasColumn('modified')) {
                $mails->addColumn('modified', 'datetime', ['null' => true]);
            }
            $mails->update();
        }
    }

    public function down(): void
    {
        if ($this->hasTable('mails')) {
            $this->table('mails')->drop()->save();
        }

        if ($this->hasTable('users')) {
            $this->table('users')->drop()->save();
        }
    }
}
