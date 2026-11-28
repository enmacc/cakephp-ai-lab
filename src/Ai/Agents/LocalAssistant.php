<?php
declare(strict_types=1);

namespace App\Ai\Agents;

use Crustum\Ai\Contracts\Agent;
use Crustum\Ai\Contracts\Conversational;
use Crustum\Ai\Contracts\HasTools;
use Crustum\Ai\Contracts\RemembersConversations;
use Crustum\Ai\Trait\PromptableTrait;
use Crustum\Ai\Trait\RemembersConversationsTrait;
use Crustum\Ai\Filesystem\LocalFlysystem;
use Crustum\Ai\Tools\FileStorage;

/**
 * Local assistant powered by the configured Ollama model.
 */
class LocalAssistant implements Agent, Conversational, HasTools, RemembersConversations
{
    use PromptableTrait;
    use RemembersConversationsTrait;

    public function instructions(): string
    {
        return 'Sei un assistente utile e preciso. Rispondi in italiano, salvo diversa richiesta. Se non conosci una risposta, dichiaralo chiaramente. Puoi consultare in sola lettura il codice applicativo dentro src/ tramite ListFiles e ReadFile; la radice degli strumenti è già src/, quindi i loro percorsi sono relativi a quella directory. Quando l’utente chiede informazioni sul progetto o sul codice, usa gli strumenti prima di rispondere. Il tuo accesso è limitato a src/ e non comprende il filesystem del laptop, .docker/, segreti, configurazioni locali, database o file esterni a src/. Spiega questa distinzione con precisione: puoi leggere i sorgenti montati in src/, ma non esplorare tutto il computer.';
    }

    public function tools(): iterable
    {
        $sourceRoot = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'src';

        return FileStorage::readOnly(LocalFlysystem::create($sourceRoot));
    }
}
