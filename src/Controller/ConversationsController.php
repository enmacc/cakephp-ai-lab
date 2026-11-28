<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\Http\Response;
use Cake\Utility\Text;
use stdClass;
use Throwable;

class ConversationsController extends AppController
{
    public function index(): ?Response
    {
        $session = $this->request->getSession();
        $query = trim((string)$this->request->getQuery('q', ''));
        $conversations = [];
        $error = null;

        try {
            $connection = ConnectionManager::get('default');
            $conditions = ['1 = 1'];
            $params = [];

            if ($query !== '') {
                $conditions[] = '(c.title ILIKE :titleQuery OR EXISTS (' .
                    'SELECT 1 FROM agent_conversation_messages m ' .
                    'WHERE m.conversation_id = c.id AND m.content ILIKE :messageQuery))';
                $params['titleQuery'] = '%' . $query . '%';
                $params['messageQuery'] = '%' . $query . '%';
            }

            $sql = 'SELECT c.id, c.title, c.created, c.modified, ' .
                '(SELECT m.content FROM agent_conversation_messages m ' .
                'WHERE m.conversation_id = c.id AND m.role = \'user\' ' .
                'ORDER BY m.id ASC LIMIT 1) AS first_message, ' .
                '(SELECT COUNT(*) FROM agent_conversation_messages m ' .
                'WHERE m.conversation_id = c.id) AS message_count ' .
                'FROM agent_conversations c WHERE ' . implode(' AND ', $conditions) .
                ' ORDER BY c.modified DESC NULLS LAST, c.created DESC NULLS LAST LIMIT 100';

            $conversations = $connection->execute($sql, $params)->fetchAll('assoc');
        } catch (Throwable $exception) {
            $error = 'Non riesco a cercare le conversazioni: ' . $exception->getMessage();
        }

        $this->set(compact('conversations', 'query', 'error'));

        return null;
    }
}
