<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateUserRegistrations extends AbstractMigration
{
    public function change(): void
    {
        if ($this->hasTable('user_registrations')) {
            return;
        }

        $this->table('user_registrations')
            ->addColumn('kaisyamei', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('syozoku', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('miyoji', 'string', [
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('namae', 'string', [
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('email', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addTimestamps('created', 'modified')
            ->addIndex(['email'], ['unique' => true])
            ->create();
    }
}
