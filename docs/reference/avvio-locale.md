# Avvio locale

Questa guida avvia Ollama sull'host, poi i container dell'app CakePHP e
PostgreSQL. Presuppone Docker Compose, PHP CLI e Ollama già installati.
Esegui i comandi dalla root del progetto.

## Preparare i file locali

I segreti non sono versionati. Crea i file locali dagli esempi una sola volta:

```sh
mkdir -p .docker
umask 077
cp .docker/env.example .docker/env
cp .docker/db.env.example .docker/db.env
cp .docker/pgadmin.env.example .docker/pgadmin.env
cp .docker/app_local.example.php .docker/app_local.php
chmod 600 .docker/env .docker/db.env .docker/pgadmin.env .docker/app_local.php
```

Modifica i file in `.docker/` e sostituisci i segnaposto:

- `.docker/env`: imposta un `SECURITY_SALT` casuale, per esempio con
  `php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'`. Se Ollama usa un
  modello diverso, aggiorna `OLLAMA_TEXT_MODEL` e `LOCAL_AI_MODEL`.
- `.docker/db.env`: imposta `POSTGRES_PASSWORD`.
- `.docker/pgadmin.env`: imposta email e `PGADMIN_DEFAULT_PASSWORD`.
- `.docker/app_local.php`: definisce datasource e salt leggendo le variabili
  fornite al container; normalmente non occorre personalizzarlo.

I quattro file reali sono esclusi da Git e dal contesto di build. Non
aggiungerli al repository.

## Avviare Ollama sull'host

Ollama deve essere in esecuzione sul laptop: Compose non avvia processi
sull'host. Se non è già attivo come servizio, avvia il server:

```sh
ollama serve
```

In un'altra shell verifica o scarica il modello configurato:

```sh
ollama list
ollama pull qwen3.5:4b
```

Se usi `ollama run qwen3.5:4b`, Ollama avvia il server insieme al modello e
puoi lasciare quella shell aperta. Non lanciare un secondo `ollama serve` se
il server è già attivo.

## Avviare app e PostgreSQL

```sh
docker compose --profile web up --build --pull always
```

Apri la chat in <http://localhost:8765>. Per verificare i servizi:

```sh
docker compose --profile web ps
docker compose logs -f app db
```

PostgreSQL è disponibile dall'host su `localhost:5432`; dalla rete Compose il
nome host è `db`. I dati restano nel volume `postgres_data` anche dopo un
normale arresto dei container.

## pgAdmin opzionale

Avvia l'interfaccia pgAdmin insieme all'app:

```sh
docker compose --profile web --profile tools up --build --pull always
```

Apri <http://localhost:8991> e accedi usando le credenziali impostate in
`.docker/pgadmin.env`. Registra un server PostgreSQL con questi parametri:

- Host: `db`
- Porta: `5432`
- Manutenzione/database: valore di `POSTGRES_DB` in `.docker/db.env`
- Username: valore di `POSTGRES_USER` in `.docker/db.env`
- Password: valore di `POSTGRES_PASSWORD` in `.docker/db.env`

`db` è il nome del servizio sulla rete Compose. In pgAdmin non usare
`localhost` come host PostgreSQL: lì si riferirebbe al container pgAdmin.

## Arrestare

Ferma i servizi senza cancellare la cronologia:

```sh
docker compose --profile web --profile tools down
```

Non aggiungere `-v` se vuoi conservare il volume PostgreSQL e le conversazioni.

## Modificare il codice

Il progetto è montato nel container con `.:/app`: le modifiche a controller,
model, template e agli altri sorgenti diventano visibili senza ricostruire o
riavviare il container. Ricostruisci solo se cambi `Dockerfile` o dipendenze;
ricrea i servizi se cambi Compose, secrets o variabili caricate all'avvio.
