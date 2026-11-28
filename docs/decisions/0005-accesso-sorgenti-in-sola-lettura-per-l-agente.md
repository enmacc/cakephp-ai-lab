# 0005. Accesso ai sorgenti in sola lettura per l'agente

Data: 2026-11-28

## Stato

Accettato

## Contesto

Il modello Ollama rispondeva che non poteva leggere alcuna cartella, benché il
progetto fosse montato nel container. Il plugin AI fornisce strumenti per
elencare e leggere file, ma non li assegna automaticamente agli agenti.
Montare l'intero progetto come radice di un filesystem avrebbe inoltre reso
accessibili `.docker/` e le configurazioni locali.

## Decisione

1. `LocalAssistant` implementa `HasTools` e usa `FileStorage::readOnly()` per
   fornire strumenti di elenco, lettura e metadati.
2. La radice filesystem dei tool è limitata a `src/`, calcolata dal percorso
   della classe agente. Non vengono forniti strumenti di scrittura, copia o
   cancellazione.
3. Le istruzioni chiedono all'agente di usare gli strumenti per le domande sul
   codice e descrivono il limite preciso, senza attribuirgli accesso all'intero
   laptop.
4. Compose monta `.docker/` su un tmpfs vuoto nel container app. I file env e
   `app_local.php` sono montati separatamente sotto `/run/secrets`; il bootstrap
   carica la configurazione direttamente dal secret, senza copiarla nel bind
   mount del progetto.

## Conseguenze

- L'agente può elencare e leggere il codice applicativo in `src/` senza
  riavviare il container quando i sorgenti cambiano sul bind mount.
- Template, test, configurazioni e file fuori da `src/` non sono leggibili dai
  tool dell'agente.
- `.docker/`, password e salt non sono accessibili tramite la radice
  filesystem dell'agente e non vengono esposti nel percorso applicativo
  montato.
- Il modello può comunque sbagliare o ignorare un tool; la risposta va
  confrontata con i risultati restituiti dagli strumenti.

## Riferimenti

- `src/Ai/Agents/LocalAssistant.php`
- `vendor/crustum/cakephp-ai/src/Tools/FileStorage.php`
- `vendor/crustum/cakephp-ai/src/Filesystem/LocalFlysystem.php`
- `docker-compose.yml`
- `config/bootstrap.php`
- [ADR-0003](0003-secrets-locali-da-docker-directory.md)
