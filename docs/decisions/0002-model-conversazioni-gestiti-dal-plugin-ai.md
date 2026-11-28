# 0002. Model delle conversazioni gestiti dal plugin AI

Data: 2026-11-28

## Stato

Accettato

## Contesto

PostgreSQL contiene le tabelle `agent_conversations` e
`agent_conversation_messages`, create dalla migrazione del plugin `Crustum/Ai`.
L'app usa lo store `DatabaseConversationStore` del plugin per leggere e
scrivere la cronologia. CakePHP Bake può generare classi Table ed Entity per
le tabelle applicative, ma duplicare nell'app le classi già fornite dal plugin
rischierebbe divergenze dal comportamento previsto e conflitti di risoluzione.

## Decisione

Usiamo i model e le entity forniti da `Crustum/Ai` per le tabelle delle
conversazioni. Non generiamo copie con Bake nell'applicazione. Usiamo Bake per
nuove tabelle di proprietà dell'app, oppure per database con tabelle prive di
model forniti dal plugin.

Per ispezionare PostgreSQL usiamo `psql` nel container `db` oppure pgAdmin,
avviato dal profilo Compose `tools` e disponibile localmente sulla porta `8991`.

## Conseguenze

- La persistenza delle conversazioni resta implementata e mantenuta dal plugin.
- Le modifiche allo schema si gestiscono con le migrazioni del plugin o con
  nuove migrazioni applicative, non con copie generate delle stesse classi.
- Per accedere da pgAdmin, il server PostgreSQL si chiama `db` sulla rete
  Compose; dalla macchina host è esposto sulla porta `5432`.
- Le credenziali di sviluppo sono configurabili con `POSTGRES_USER`,
  `POSTGRES_PASSWORD`, `PGADMIN_DEFAULT_EMAIL` e `PGADMIN_DEFAULT_PASSWORD`.
  I valori predefiniti di sviluppo non sono adatti alla produzione.

## Riferimenti

- `vendor/crustum/cakephp-ai/src/Model/Table/ConversationsTable.php`
- `vendor/crustum/cakephp-ai/src/Model/Table/ConversationMessagesTable.php`
- `vendor/crustum/cakephp-ai/src/Model/Entity/Conversation.php`
- `vendor/crustum/cakephp-ai/src/Model/Entity/ConversationMessage.php`
- `vendor/crustum/cakephp-ai/src/Storage/DatabaseConversationStore.php`
- `docker-compose.yml`
