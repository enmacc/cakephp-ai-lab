# Documentazione — CakePHP AI Lab

Questa cartella registra le decisioni architetturali e lo stato della
configurazione locale dell'applicazione. La cronologia delle modifiche è
tracciata da Git e indicizzata in [`CHANGELOG.md`](../CHANGELOG.md).

## Struttura

`CHANGELOG.md` nella root è la timeline: le decisioni e gli interventi più
recenti sono in cima e rimandano ai relativi documenti.

| Cartella | Contenuto | Manutenzione |
| --- | --- | --- |
| `decisions/` | ADR: decisioni architetturali, motivazioni e conseguenze | Immutabili; una nuova ADR supera quella precedente |
| `reference/` | Descrizione dello stato corrente, quando serve | Aggiornabile |
| `changes/` | Bugfix, indagini e interventi datati, quando serve | Immutabili |

Per preparare l'ambiente locale, avviare Ollama, Compose e pgAdmin, consulta
[Avvio locale](reference/avvio-locale.md).

## Regola pratica

1. Per una decisione architetturale, crea un ADR numerato in `decisions/` usando `0000-template.md`.
2. Non riscrivere un ADR accettato: registra un cambiamento con una nuova decisione.
3. Per un intervento o un'indagine puntuale, aggiungi un documento datato in `changes/`.
4. Per i documenti sullo stato attuale, aggiorna la pagina pertinente in `reference/`.

## Convenzioni

- ADR numerati progressivamente (`0001`, `0002`) e nomi in kebab-case.
- Un documento per argomento, con contesto, decisione, conseguenze e riferimenti.
- Il Markdown segue le regole in `.markdownlint.json` nella root.
