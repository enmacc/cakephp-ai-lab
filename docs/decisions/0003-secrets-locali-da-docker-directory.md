# 0003. Segreti locali in `.docker/` montati come secrets Compose

Data: 2026-11-28

## Stato

Accettato

## Contesto

La configurazione locale conteneva il `SECURITY_SALT` e le credenziali
PostgreSQL nella root (`.env` e `config/app_local.php`). Il progetto segue il
pattern dei progetti fratelli: valori locali sotto `.docker/`, esclusi da Git,
passati ai container tramite i secrets di Docker Compose.

Il file `.env` usato automaticamente da Compose per l'interpolazione e quello
letto da CakePHP hanno ruoli diversi. Per evitare che Compose carichi
implicitamente credenziali dalla root, i valori locali vengono letti da
`.docker/env` solo dal comando esplicito di avvio. Il file CakePHP locale è
montato separatamente e selezionato tramite `APP_LOCAL_CONFIG`.

## Decisione

1. Le variabili CakePHP, incluso `SECURITY_SALT`, risiedono in `.docker/env`.
   PostgreSQL e pgAdmin hanno env separati in `.docker/db.env` e
   `.docker/pgadmin.env`.
2. La password PostgreSQL è definita in `.docker/db.env`. L'app importa quel
   secret all'avvio per connettersi; `app_local.php` legge `DB_PASSWORD` senza
   duplicare il valore nel proprio env.
3. La configurazione CakePHP locale risiede in `.docker/app_local.php`; Compose
   la monta come secret e la copia in `config/app_local.php` prima dell'avvio.
   Il file PHP legge salt e credenziali dall'ambiente, senza valori segreti
   incorporati.
4. Ogni container riceve solo i secrets necessari. L'app importa env applicativo
   e DB prima di Composer/PHP; PostgreSQL e pgAdmin importano i propri file
   prima dell'entrypoint. Il healthcheck PostgreSQL importa il file DB.
5. `.docker/env.example`, `.docker/db.env.example`,
   `.docker/pgadmin.env.example` e `.docker/app_local.example.php` sono esempi
   versionabili. I file reali in `.docker/` hanno permessi locali `0600` e sono
   esclusi da Git e dal contesto build.

## Conseguenze

- Le credenziali non sono incorporate nel repository né nell'immagine costruita.
- Compose richiede quattro file locali in `.docker/`; crearli copiando i
  rispettivi esempi versionabili. L'app riceve env CakePHP, env DB e config PHP;
  PostgreSQL e pgAdmin ricevono ciascuno solo il proprio env.
- I secrets Compose con sorgente file sono montati sotto `/run/secrets` e non
  diventano automaticamente variabili d'ambiente; i command dei servizi li
  importano esplicitamente prima di avviare entrypoint e applicazione.
- Il healthcheck PostgreSQL legge il secret DB prima di invocare `pg_isready`.
- `.env` nella root non viene usato per la configurazione dell'app o per
  interpolare Compose.
- I valori negli esempi sono segnaposto: sostituire salt e password prima di
  condividere l'ambiente.

## Riferimenti

- `.docker/env.example`
- `.docker/db.env.example`
- `.docker/pgadmin.env.example`
- `.docker/app_local.example.php`
- `docker-compose.yml`
- `.gitignore` e `.dockerignore`
- `config/bootstrap.php`
- [ADR-0001](0001-chat-ai-locale-con-ollama-e-postgresql.md)
