# Changelog — CakePHP AI Lab

Timeline delle modifiche. Ogni voce rimanda al documento di dettaglio in
`docs/decisions/` (perché) o `docs/changes/` (cosa è successo).
Le voci più recenti sono in cima.

## Riferimenti

- [Avvio locale](docs/reference/avvio-locale.md) — setup dei file segreti,
  avvio di Ollama, app e PostgreSQL, accesso pgAdmin e arresto senza perdere i dati.

## Decisioni architetturali (ADR)

- [ADR-0006](docs/decisions/0006-chat-mantiene-visibile-lo-storico.md)
  (Accettato) — Dopo ogni invio la chat rilegge PostgreSQL e lascia visibili
  tutti i messaggi della conversazione, non solo l'ultimo scambio.
- [ADR-0005](docs/decisions/0005-accesso-sorgenti-in-sola-lettura-per-l-agente.md)
  (Accettato) — L'agente può elencare e leggere in sola lettura `src/`; i
  segreti `.docker/` restano esclusi e mascherati nel container.
- [ADR-0004](docs/decisions/0004-indice-ricerca-conversazioni-per-sessione.md)
  (Accettato) — Aggiunto indice globale con ricerca e riapertura delle
  conversazioni persistite nel database, anche da sessioni browser successive.
  L'app resta locale e senza autenticazione.
- [ADR-0003](docs/decisions/0003-secrets-locali-da-docker-directory.md)
  (Accettato) — Salt, credenziali PostgreSQL e pgAdmin sono separati in file
  locali `.docker/`, esclusi da Git e passati solo ai container interessati.
- [ADR-0002](docs/decisions/0002-model-conversazioni-gestiti-dal-plugin-ai.md)
  (Accettato) — Le tabelle conversazioni usano model ed entity forniti da
  `Crustum/Ai`; Bake resta per le tabelle applicative. Documentati accesso
  PostgreSQL e avvio di pgAdmin.
- [ADR-0001](docs/decisions/0001-chat-ai-locale-con-ollama-e-postgresql.md)
  (Accettato) — Chat CakePHP con il plugin AI, Ollama sull'host come provider
  locale, PostgreSQL in Compose per la cronologia persistente e sessione web
  per riprendere la conversazione dal browser.
