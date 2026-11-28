# 0001. Chat locale con Ollama e PostgreSQL

Data: 2026-11-28

## Stato

Accettato

## Contesto

Il progetto CakePHP include il plugin `crustum/cakephp-ai`, ma la pagina iniziale era quella dimostrativa del framework e non inviava richieste a un modello. Il laptop esegue Ollama e dispone del modello `qwen3.5:4b`. L'applicazione gira in un container Docker e ha bisogno di raggiungere sia Ollama sull'host sia un database persistente per le conversazioni.

Il datasource iniziale CakePHP era configurato per MySQL, ma il container non includeva `pdo_mysql` e il progetto non avviava un server MySQL. Le alternative considerate erano SQLite locale, PostgreSQL in un container Compose oppure un Ollama separato in un container. Si è preferito riutilizzare Ollama sull'host e adottare PostgreSQL in Compose, già coerente con le esigenze di persistenza e ispezione del progetto.

## Decisione

1. L'applicazione web è una chat CakePHP servita sulla porta `8765`; la route `/` usa `ChatController` e il template `templates/Chat/index.php`.
2. L'agente `App\Ai\Agents\LocalAssistant` usa i trait del plugin per generare risposte e ricordare la conversazione.
3. Il provider predefinito è Ollama, raggiunto dal container tramite `http://host.docker.internal:11434`. Il modello configurato è `qwen3.5:4b`, sovrascrivibile con `LOCAL_AI_MODEL`.
4. Ollama resta un processo del laptop; Compose non lo avvia né lo gestisce. Il modello deve essere già disponibile e il server Ollama in esecuzione.
5. PostgreSQL è il datasource CakePHP per le conversazioni. Il container PHP installa `pdo_pgsql`; Compose fornisce il servizio `db` e il volume persistente `postgres_data`.
6. Il plugin salva cronologia e metadati nelle tabelle `agent_conversations` e `agent_conversation_messages`. Le migrazioni si applicano con `bin/cake migrations migrate -p Crustum/Ai` nel container dell'applicazione.
7. L'ID della conversazione e un UUID pseudonimo del partecipante sono mantenuti nella sessione web. La pagina rilegge i messaggi salvati quando la conversazione viene riaperta.
8. pgAdmin è opzionale e appartiene al profilo Compose `tools`; l'applicazione usa il profilo `web`.

## Conseguenze

- La chat è locale e usa il modello presente sul laptop; non serve una chiave API cloud per la generazione testuale.
- Ollama deve rimanere attivo durante l'uso. Su macchine lente, il primo caricamento o la generazione possono richiedere tempo; il controller concede un timeout di cinque minuti.
- Le conversazioni persistono in PostgreSQL anche tra richieste HTTP; cookie e sessione identificano la conversazione corrente del browser.
- Il volume `postgres_data` mantiene i dati tra riavvii dei container. Eliminare quel volume rimuove anche la cronologia.
- Le credenziali PostgreSQL predefinite di Compose sono soltanto valori di sviluppo. Prima di un uso condiviso o di produzione vanno sostituite tramite variabili d'ambiente e il database non va esposto inutilmente.
- Questa configurazione non crea un'interfaccia per modificare istruzioni o strumenti: tali capacità restano definite nel codice dell'agente.

## Riferimenti

- `docker-compose.yml`
- `Dockerfile`
- `config/app.php` e `config/app_local.php` (quest'ultimo è locale e ignorato da Git)
- `config/ai.php`
- `src/Ai/Agents/LocalAssistant.php`
- `src/Controller/ChatController.php`
- `templates/Chat/index.php`
- Migrazione `CreateAgentConversations` fornita da `Crustum/Ai`
