<?php
declare(strict_types=1);

namespace App\Ai\Agents;

use Crustum\Ai\Contracts\Agent;
use Crustum\Ai\Contracts\Conversational;
use Crustum\Ai\Contracts\RemembersConversations;
use Crustum\Ai\Trait\PromptableTrait;
use Crustum\Ai\Trait\RemembersConversationsTrait;

/**
 * Local assistant powered by the configured Ollama model.
 */
class LocalAssistant implements Agent, Conversational, RemembersConversations
{
    use PromptableTrait;
    use RemembersConversationsTrait;

    public function instructions(): string
    {
        return 'Sei un assistente utile e preciso. Rispondi in italiano, salvo diversa richiesta. Se non conosci una risposta, dichiaralo chiaramente.';
    }
}
