<?php
/** @var \App\View\AppView $this */
$this->assign('title', 'Conversazioni salvate');
?>
<style>
    .conversations-shell { max-width: 960px; margin: 2.5rem auto; }
    .conversations-header { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
    .conversation-list { list-style: none; margin: 2rem 0; }
    .conversation-item { border: 1px solid #e1e4e8; border-radius: 10px; padding: 1.2rem 1.5rem; margin-bottom: 1rem; }
    .conversation-title { font-weight: 700; font-size: 1.7rem; }
    .conversation-preview { color: #687076; margin: .5rem 0; white-space: pre-wrap; overflow-wrap: anywhere; }
    .conversation-meta { color: #687076; font-size: 1.2rem; }
    .conversation-empty { color: #687076; padding: 2rem 0; }
    .conversation-search { display: flex; align-items: end; gap: 1rem; }
    .conversation-search .input { flex: 1; }
    .conversation-error { color: #9b1c1c; background: #fff0f0; padding: 1rem; border-radius: 8px; }
    @media (max-width: 600px) { .conversation-search { display: block; } }
</style>
<section class="conversations-shell">
    <header class="conversations-header">
        <h1>Conversazioni salvate</h1>
        <a href="<?= $this->Url->build(['controller' => 'Chat', 'action' => 'index']) ?>">Torna alla chat</a>
    </header>

    <?php if ($error): ?>
        <p class="conversation-error" role="alert"><?= h($error) ?></p>
    <?php endif; ?>

    <?= $this->Form->create(null, ['type' => 'get', 'url' => ['controller' => 'Conversations', 'action' => 'index'], 'class' => 'conversation-search']) ?>
        <?= $this->Form->control('q', [
            'label' => 'Cerca nel titolo o nei messaggi',
            'value' => $query,
            'placeholder' => 'Parole da cercare…',
        ]) ?>
        <?= $this->Form->button('Cerca', ['class' => 'button button-primary']) ?>
        <?php if ($query !== ''): ?>
            <a href="<?= $this->Url->build(['controller' => 'Conversations', 'action' => 'index']) ?>">Azzera</a>
        <?php endif; ?>
    <?= $this->Form->end() ?>

    <?php if ($conversations === []): ?>
        <p class="conversation-empty">
            <?= $query !== '' ? 'Nessuna conversazione corrisponde alla ricerca.' : 'Non ci sono ancora conversazioni salvate nel database.' ?>
        </p>
    <?php else: ?>
        <p><?= count($conversations) ?> conversazioni<?= count($conversations) === 100 ? ' (mostrate le più recenti 100)' : '' ?></p>
        <ul class="conversation-list">
            <?php foreach ($conversations as $conversation): ?>
                <li class="conversation-item">
                    <a class="conversation-title" href="<?= $this->Url->build(['controller' => 'Chat', 'action' => 'index', '?' => ['conversation' => $conversation['id']]]) ?>">
                        <?= h($conversation['title']) ?>
                    </a>
                    <?php if (!empty($conversation['first_message'])): ?>
                        <p class="conversation-preview"><?= h($conversation['first_message']) ?></p>
                    <?php endif; ?>
                    <small class="conversation-meta">
                        <?= (int)$conversation['message_count'] ?> messaggi
                        <?php if (!empty($conversation['modified'])): ?>
                            · aggiornata <?= h((string)$conversation['modified']) ?>
                        <?php endif; ?>
                    </small>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
