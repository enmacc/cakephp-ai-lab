<?php
declare(strict_types=1);

namespace App\Controller;

use App\Ai\Agents\LocalAssistant;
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

        if ($this->request->getQuery('new') === '1') {
            $session->delete('Ai.conversation_id');
        } elseif (!$this->request->is('post')) {
            $conversationId = $session->read('Ai.conversation_id');
            if (is_string($conversationId) && $conversationId !== '') {
                try {
                    $storedMessages = Ai::manager()->conversationStore()
                        ->getLatestConversationMessages($conversationId, 100);
                    foreach ($storedMessages as $storedMessage) {
                        $messages[] = [
                            'role' => $storedMessage->role->value,
                            'content' => (string)$storedMessage->content,
                        ];
                    }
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
                    $participantId = $session->read('Ai.participant_id');
                    if (!is_string($participantId) || $participantId === '') {
                        $participantId = Text::uuid();
                        $session->write('Ai.participant_id', $participantId);
                    }

                    $participant = new stdClass();
                    $participant->id = $participantId;
                    $conversationId = $session->read('Ai.conversation_id');
                    if (is_string($conversationId) && $conversationId !== '') {
                        $assistant->continue($conversationId, as: $participant);
                    } else {
                        $assistant->forParticipant($participant);
                    }

                    $response = $assistant->prompt($message, timeout: 300);
                    $session->write('Ai.conversation_id', $response->conversationId);
                    $messages = [
                        ['role' => 'user', 'content' => $message],
                        ['role' => 'assistant', 'content' => $response->text],
                    ];
                } catch (Throwable $exception) {
                    $error = 'Non riesco a contattare Ollama o a salvare la conversazione: ' . $exception->getMessage();
                }
            }
        }

        $this->set(compact('messages', 'error'));

        return null;
    }
}
