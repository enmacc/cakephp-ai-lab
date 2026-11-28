# 0006. La chat mantiene visibile lo storico dopo ogni invio

Data: 2026-11-28

## Stato

Accettato

## Contesto

Il controller caricava da PostgreSQL lo storico solo sulle richieste GET. Dopo
un POST sostituiva la lista dei messaggi con il solo scambio appena completato,
anche se l'agente aveva correttamente salvato tutti i turni e li riutilizzava
come contesto.

## Decisione

Dopo ogni risposta, il controller rilegge i messaggi della conversazione attiva
tramite il conversation store del plugin AI e rende l'intera cronologia salvata.
Se un turno successivo fallisce, mantiene visibili i messaggi già persistiti e
mostra anche l'errore del nuovo invio.

## Conseguenze

- I turni precedenti restano visibili dopo ogni invio nella conversazione
  selezionata.
- La cronologia mostrata viene dal database, non da una lista temporanea nella
  sola request.
- La pagina mostra gli ultimi 100 messaggi, come il recupero esistente dello
  storico.

## Riferimenti

- `src/Controller/ChatController.php`
- `templates/Chat/index.php`
- [ADR-0001](0001-chat-ai-locale-con-ollama-e-postgresql.md)
