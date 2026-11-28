<?php
/** @var \App\View\AppView $this */
$this->assign('title', 'Chat locale');
?>
<style>
    .chat-shell { max-width: 860px; margin: 2.5rem auto; }
    .chat-header { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
    .chat-subtitle { color: #687076; margin-bottom: 2rem; }
    .chat-message { border-radius: 12px; padding: 1.2rem 1.5rem; margin: 1rem 0; white-space: pre-wrap; overflow-wrap: anywhere; }
    .chat-user { background: #e8f2ff; margin-left: 12%; }
    .chat-assistant { background: #f1f2f3; margin-right: 12%; }
    .chat-role { display: block; font-size: 1.2rem; font-weight: 700; margin-bottom: .5rem; }
    .chat-error { color: #9b1c1c; background: #fff0f0; padding: 1rem; border-radius: 8px; }
    .chat-form textarea { min-height: 12rem; resize: vertical; }
    .chat-actions { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
    .chat-submit { display: inline-flex; align-items: center; justify-content: center; gap: .8rem; min-width: 11rem; }
    .chat-submit:disabled { opacity: .75; cursor: wait; }
    .chat-spinner { display: none; width: 1.6rem; height: 1.6rem; border: 2px solid currentColor; border-right-color: transparent; border-radius: 50%; animation: chat-spin .7s linear infinite; }
    .chat-submit.is-loading .chat-spinner { display: inline-block; }
    @keyframes chat-spin { to { transform: rotate(360deg); } }
    @media (prefers-reduced-motion: reduce) { .chat-spinner { animation-duration: 1.5s; } }
    @media (max-width: 600px) { .chat-user, .chat-assistant { margin-left: 0; margin-right: 0; } }
</style>
<section class="chat-shell">
    <header class="chat-header">
        <h1>Assistente locale</h1>
        <nav class="chat-nav" aria-label="Navigazione chat">
            <a href="<?= $this->Url->build(['controller' => 'Conversations', 'action' => 'index']) ?>">Conversazioni salvate</a>
            <a href="<?= $this->Url->build(['controller' => 'Chat', 'action' => 'index', '?' => ['new' => 1]]) ?>">Nuova conversazione</a>
        </nav>
    </header>
    <p class="chat-subtitle">CakePHP AI → Ollama → qwen3.5:4b. La cronologia è salvata in PostgreSQL.</p>

    <?php if ($error): ?>
        <p class="chat-error" role="alert"><?= h($error) ?></p>
    <?php endif; ?>

    <?php foreach ($messages as $message): ?>
        <article class="chat-message <?= $message['role'] === 'user' ? 'chat-user' : 'chat-assistant' ?>">
            <span class="chat-role"><?= $message['role'] === 'user' ? 'Tu' : 'Assistente' ?></span>
            <?= h($message['content']) ?>
        </article>
    <?php endforeach; ?>

    <div id="chat-end"></div>
    <?= $this->Form->create(null, ['url' => ['controller' => 'Chat', 'action' => 'index'], 'class' => 'chat-form']) ?>
        <?= $this->Form->control('message', [
            'type' => 'textarea',
            'label' => 'Il tuo messaggio',
            'required' => true,
            'autofocus' => true,
            'placeholder' => 'Scrivi qui e invia il messaggio…',
        ]) ?>
        <div class="chat-actions">
            <small>La prima risposta può richiedere un po’ di tempo se Ollama deve caricare il modello.</small>
            <?= $this->Form->button(
                '<span class="chat-spinner" aria-hidden="true"></span><span class="chat-submit-label">Invia</span>',
                ['class' => 'button button-primary chat-submit', 'escapeTitle' => false],
            ) ?>
        </div>
    <?= $this->Form->end() ?>
</section>
<script>
    document.querySelector('.chat-form')?.addEventListener('submit', function () {
        const button = this.querySelector('.chat-submit');
        if (!button) return;

        button.disabled = true;
        button.classList.add('is-loading');
        button.setAttribute('aria-busy', 'true');
        button.querySelector('.chat-submit-label').textContent = 'Elaborazione…';
    });
</script>
