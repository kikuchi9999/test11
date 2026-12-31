<nav style="margin: 0 auto 20px; max-width: 1100px; text-align: left;">
    <?= $this->Html->link('メール一覧', ['controller' => 'Mails', 'action' => 'index'], ['style' => 'margin-right:12px;']) ?>
    <?= $this->Html->link('メール登録', ['controller' => 'Mails', 'action' => 'add'], ['style' => 'margin-right:12px;']) ?>
    <?= $this->Html->link('ユーザー一覧', ['controller' => 'Users', 'action' => 'index'], ['style' => 'margin-right:12px;']) ?>
    <?= $this->Html->link('ユーザー登録', ['controller' => 'Users', 'action' => 'add']) ?>
</nav>
