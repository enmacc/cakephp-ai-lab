<?php
declare(strict_types=1);

namespace App\Controller;

use App\Ai\Agents\LocalAssistant;
use Cake\Datasource\ConnectionManager;
use Cake\Http\Response;
use Crustum\Ai\Ai;
use Cake\Utility\Text;
use stdClass;
use Throwable;

class ChatController extends AppController
{
    public function index(): ?Response
    {
        $session = $this->request->getSession();
        $messages = [];
        $error = null;
        $participantId = $session->read('Ai.participant_id');
        if (!is_string($participantId) || $participantId === '') {
            $participantId = Text::uuid();
            $session->write('Ai.participant_id', $participantId);
        }

        if ($this->request->getQuery('conversation') !== null && !$this->request->is('post')) {
            $conversationId = (string)$this->request->getQuery('conversation');
            if ($this->ownsConversation($conversationId)) {
                $session->write('Ai.conversation_id', $conversationId);
                return $this->redirect(['controller' => 'Chat', 'action' => 'index']);
            }
            $error = 'Conversazione non trovata.';
        }

        if ($this->request->getQuery('new') === '1') {
            $session->delete('Ai.conversation_id');
        } elseif (!$this->request->is('post')) {
            $conversationId = $session->read('Ai.conversation_id');
            if (is_string($conversationId) && $conversationId !== '') {
                try {
                    $messages = $this->loadConversationMessages($conversationId);
                } catch (Throwable $exception) {
                    $error = 'Non riesco a rileggere la conversazione salvata: ' . $exception->getMessage();
                }
            }
        }

        if ($this->request->is('post')) {
            $message = trim((string)$this->request->getData('message', ''));

            if ($message === '') {
                $error = 'Scrivi un messaggio prima di inviarlo.';
            } else {
                try {
                    $assistant = new LocalAssistant();
                    $participant = new stdClass();
                    $participant->id = $participantId;
                    $conversationId = $session->read('Ai.conversation_id');
                    if (is_string($conversationId) && $conversationId !== '') {
                        $assistant->continue($conversationId, as: $participant);
                    } else {
                        $assistant->forParticipant($participant);
                    }

                    $response = $assistant->prompt($message, timeout: 300);
                    $conversationId = $response->conversationId ?? $assistant->currentConversation();
                    if (is_string($conversationId) && $conversationId !== '') {
                        $session->write('Ai.conversation_id', $conversationId);
                        $messages = $this->loadConversationMessages($conversationId);
                    } else {
                        $messages = [
                            ['role' => 'user', 'content' => $message],
                            ['role' => 'assistant', 'content' => $response->text],
                        ];
                    }
                } catch (Throwable $exception) {
                    $conversationId = $session->read('Ai.conversation_id');
                    if (is_string($conversationId) && $conversationId !== '') {
                        try {
                            $messages = $this->loadConversationMessages($conversationId);
                        } catch (Throwable) {
                            // Preserve the original provider or storage error for display.
                        }
                    }
                    $error = 'Non riesco a contattare Ollama o a salvare la conversazione: ' . $exception->getMessage();
                }
            }
        }

        $this->set(compact('messages', 'error'));

        return null;
    }

    /**
     * @return list<array{role: string, content: string}>
     */
    private function loadConversationMessages(string $conversationId): array
    {
        $messages = [];
        $storedMessages = Ai::manager()->conversationStore()
            ->getLatestConversationMessages($conversationId, 100);

        foreach ($storedMessages as $storedMessage) {
            $messages[] = [
                'role' => $storedMessage->role->value,
                'content' => (string)$storedMessage->content,
            ];
        }

        return $messages;
    }

    private function ownsConversation(string $conversationId): bool
    {
        return ConnectionManager::get('default')->execute(
            'SELECT id FROM agent_conversations WHERE id = :id',
            ['id' => $conversationId],
        )->fetch('assoc') !== false;
    }
}
