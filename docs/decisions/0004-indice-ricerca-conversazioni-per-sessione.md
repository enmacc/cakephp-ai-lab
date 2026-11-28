# 0004. Indice e ricerca globale delle conversazioni locali

Data: 2026-11-28

## Stato

Accettato

## Contesto

La chat salvava le conversazioni in PostgreSQL, ma non offriva un modo per
elencarle, cercarle o riaprirle. I record sono associati a un UUID partecipante conservato nella sessione
browser. Il database PostgreSQL persiste fra i riavvii, perciò un filtro sulla
sola sessione nascondeva conversazioni valide create in sessioni precedenti.
L'app è un ambiente locale senza autenticazione né separazione fra utenti.

## Decisione

1. L'indice vive nella pagina `/conversations`, collegata visibilmente alla chat.
2. L'indice mostra tutte le conversazioni nel database e consente di cercare
   titolo e messaggi con parametri SQL bindati.
3. La pagina chat verifica che l'ID selezionato esista prima di caricarlo.
4. L'indice mostra al massimo le 100 conversazioni più recenti, il primo prompt,
   il conteggio dei messaggi e la data di modifica.

## Conseguenze

- Le conversazioni già salvate in PostgreSQL sono visibili anche da nuove
  sessioni browser e si possono riaprire.
- Chiunque abbia accesso all'app locale può leggere tutte le conversazioni. Non
  esporre l'app a reti condivise o a Internet senza autenticazione e controlli
  di autorizzazione per utente.
- Titolo e messaggi sono ricercabili; i valori della ricerca sono bindati nella
  query SQL.

## Riferimenti

- `src/Controller/ChatController.php`
- `src/Controller/ConversationsController.php`
- `templates/Chat/index.php`
- `templates/Conversations/index.php`
- `config/routes.php`
- [ADR-0001](0001-chat-ai-locale-con-ollama-e-postgresql.md)
