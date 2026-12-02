# RegOps

RegOps-modificato usa Laravel 13.44.1 con PHP 8.4.2, Composer 2.11.2 e Apache con `mod_php` in Docker Compose. L'applicazione risponde su [localhost:8001](http://localhost:8001). Le versioni delle dipendenze e le modifiche della migrazione sono in [MIGRATION.md](MIGRATION.md).

---

## Prerequisiti

Per eseguire il progetto, devi installare i seguenti strumenti:

1. **PHP** (^8.4) con le estensioni richieste.

    Ctype PHP Extension,   
    cURL PHP Extension,  
    DOM PHP Extension,   
    Fileinfo PHP Extension,  
    Filter PHP Extension,  
    Hash PHP Extension,  
    Mbstring PHP Extension,  
    OpenSSL PHP Extension,  
    PCRE PHP Extension,  
    PDO PHP Extension,  
    Session PHP Extension,  
    Tokenizer PHP Extension,  
    XML PHP Extension,  

2. **Composer** (Dependency Manager per PHP)
3. **Apache** con `mod_php` per l’avvio tramite virtual host
4. **MySQL** o un altro database supportato
5. **Node.js** (per gestire i pacchetti frontend con npm)

---

## Installazione No Docker

1. **Clona il repository**

   ```bash
   git clone <repository-url>
   cd <repository-directory>
   ```

2. **Installa le dipendenze PHP con Composer**

   Assicurati di avere Composer installato, poi esegui:

   ```bash
   composer install
   ```

3. **Installa i pacchetti frontend con npm**

   ```bash
   npm install
   ```

4. **Configura il file `.env`**

   Copia `env.example` in `.env` se `.env` non esiste già.

   ```bash
   test -e .env || cp env.example .env
   ```
   In PowerShell usa `if (-not (Test-Path .env)) { Copy-Item env.example .env }`.

5. **Configura il database e altre impostazioni**

   Crea uno schema MySQL e un utente applicativo con accesso allo schema. Apri il file `.env` e imposta i valori corrispondenti:

   - **Connessione e nome del database**:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=localhost
     DB_PORT=3306
     DB_DATABASE=regops
     ```
   - **Username e password del database**:
     ```env
     DB_USERNAME=regops_user
     DB_PASSWORD=<password-dell-utente-applicativo>
     ```
     Sostituisci il segnaposto con la password assegnata all'utente. `DB_ROOT_PASSWORD` può restare vuota per l'installazione senza Docker.
   - **URL dell'applicazione** (assicurati che sia corretto):
     ```env
     APP_URL=http://localhost
     ```
   - **Nome dell'applicazione**:
     ```env
     APP_NAME="NomeApplicazione"
     ```

6. **Genera l'app key**

   Questo comando genererà una chiave di crittografia unica per il tuo progetto:

   ```bash
   php artisan key:generate
   ```

7. **Esegui le migrazioni del database**

   Per creare tutte le tabelle necessarie nel database:

   ```bash
   php artisan migrate
   ```

8. **Compila i file frontend** (consigliato per le risorse come CSS e JavaScript):

   ```bash
   npm run dev
   ```
   Per la produzione:
   ```bash
   npm run build
   ```

---

## Avvio del server

1. **Avvia il server Laravel**

   Puoi utilizzare il server integrato di Laravel per eseguire il progetto:

   ```bash
   php artisan serve
   ```

   Il progetto sarà disponibile su `http://localhost:8000`.

2. **(Opzionale) Configura Apache**

   Nel virtual host imposta `DocumentRoot` su `public/`, abilita `mod_php`, `mod_rewrite` e `mod_headers` e consenti le direttive `FileInfo` di `public/.htaccess`.

---

## Dipendenze Laravel con Docker Compose

Il servizio `laravel` monta il codice di lavoro in `/var/www/html` e usa il volume Docker `laravel_vendor` per `/var/www/html/vendor`. Lo sviluppo del codice rimane sul bind mount. Il `vendor` locale resta disponibile per gli strumenti sull'host.

Al primo avvio Docker popola un volume nuovo con le dipendenze presenti nell'immagine. Prima di avviare Apache, il servizio controlla le impronte di `composer.json` e `composer.lock`. Se l'impronta è assente o è cambiata, esegue `composer install` e ricostruisce il manifest Laravel dei pacchetti con l'utente `www-data`. Una nuova impronta viene registrata solo dopo il completamento di entrambi i passaggi.

Dopo una modifica a `composer.lock` o `composer.json`, dalla radice di RegOps-modificato ricrea solo Laravel usando l'immagine locale già presente. Se usi la cache di configurazione e cambiano i provider dei pacchetti, esegui prima `docker compose exec --user www-data -T laravel php artisan config:clear` sul container corrente.

```bash
docker compose up -d --no-deps --no-build --pull never --force-recreate laravel
```

Verifica `http://localhost:8001/up` prima di riprendere il lavoro. Se usi le cache Laravel di configurazione, eventi o rotte, rigenera quelle attive dopo un cambio dei pacchetti con i comandi Artisan `config:cache`, `event:cache` e `route:cache` come `www-data`. Dentro il container, `www-data` deve poter leggere `vendor/autoload.php` e scrivere in `bootstrap/cache`, `storage/framework/views` e `storage/logs`.

Per tornare al `vendor` della copia di lavoro, verifica che le dipendenze sull'host corrispondano al lockfile. Rimuovi da Compose il mount `laravel_vendor`, il blocco `command` del servizio Laravel e la definizione del volume. Esegui di nuovo il comando precedente. Il contenuto del volume Docker resta disponibile per un ripristino successivo.

OPcache rivalida i timestamp ogni 2 secondi e dispone di 128 MiB di memoria. `bootstrap/cache` e `storage/framework/views` usano il bind mount del progetto.

---

## Risoluzione dei problemi

- **Errore di permessi**: Assicurati che i file nelle directory `storage` e `bootstrap/cache` abbiano i permessi corretti:

  ```bash
  chmod -R 775 storage bootstrap/cache
  ```

- **Mancano estensioni PHP**: Verifica che le estensioni richieste siano installate (es. `mbstring`, `openssl`, `pdo`, ecc.).

- **Errore 500**: Controlla i log in `storage/logs/` per dettagli.

---

## Controlli con Docker Compose

Esegui dalla cartella `RegOps-modificato`.

```bash
docker compose exec -T laravel php artisan --version
docker compose exec -T laravel composer validate --strict
docker compose exec -T laravel composer check-platform-reqs
docker compose exec -T laravel composer audit --locked
```

La suite usa `RefreshDatabase`. Predisponi uno schema MySQL vuoto e dedicato ai test e verifica la connessione prima di eseguire la suite. La procedura e i comandi sono nella [sezione sui test isolati](MIGRATION.md#test-isolati).

---

# Struttura
- `database/migrations` contiene la struttura del database  
- `app/models` contiene i modelli
- `app/Http/controllers` contiene le funzioni
- `routes/app` contiene gli URI 

Se hai ulteriori domande o problemi, fai riferimento alla [documentazione ufficiale di Laravel](https://laravel.com/docs).

# Installazione con Docker

Esegui i comandi dalla cartella `RegOps-modificato`, con Docker e il plugin Docker Compose.

## Architettura e indirizzi

RegOps-originale serve Laravel sulla porta host `8000` con Nginx e PHP-FPM via FastCGI. RegOps-modificato usa il servizio `laravel` con l’immagine `php:8.4.2-apache` e pubblica `8001:80`. Apache esegue PHP tramite `mod_php` e abilita `mod_rewrite` e `mod_headers`. Il virtual host in `apache.conf` serve `/var/www/html/public`. Il servizio Nginx di RegOps e la porta PHP-FPM `9000` sono stati rimossi.

| Servizio | Dal computer host | Dalla rete Docker |
| --- | --- | --- |
| RegOps | `http://localhost:8001` | `http://laravel` |
| GitLab HTTP | `http://gitlab-regops-apache.test:8081` | `http://gitlab-regops-apache.test:8081` |
| GitLab SSH | `gitlab-regops-apache.test:2222` | `gitlab:22` |
| MySQL | `127.0.0.1:3307` | `mysql:3306` |

Il progetto Compose `regops-apache` usa la rete `regops-apache_app_network`. I volumi di MySQL, GitLab e GitLab Runner appartengono a questo progetto Compose. Il database Laravel è `regops_apache`. GitLab CE (`17.7.7-ce.0`), GitLab Runner (`v17.7.1`) e MySQL (`8.0`) hanno servizi dedicati.

## Prima installazione e avvio di RegOps

Copia `env.example` in `.env` solo se `.env` non esiste già. Per una nuova installazione, imposta i valori seguenti e sostituisci i due segnaposto con password robuste e distinte. `DB_USERNAME` deve essere un utente applicativo distinto da `root`.

```env
APP_URL=http://localhost:8001
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=regops_apache
DB_USERNAME=regops_user
DB_PASSWORD=<password-dell-utente-applicativo>
DB_ROOT_PASSWORD=<password-dell-utente-root>
SESSION_COOKIE=regops_apache_session
```

MySQL usa questi valori per creare lo schema e gli account quando il volume dati è vuoto. Se il volume è già inizializzato, usa le credenziali esistenti.

```bash
docker compose -p regops-apache config --quiet
docker compose -p regops-apache up -d --build laravel mysql
docker compose -p regops-apache ps
```

Il bind mount `./:/var/www/html` rende visibile nel container la copia locale del progetto. Il servizio prepara le dipendenze PHP nel volume `laravel_vendor` all'avvio. Installa le dipendenze frontend nel servizio `laravel`:

```bash
docker compose -p regops-apache exec laravel npm install
```

Se devi ripetere manualmente l'installazione delle dipendenze PHP, esegui:

```bash
docker compose -p regops-apache exec --user www-data -e COMPOSER_HOME=/tmp/regops-composer laravel composer install
```

Genera `APP_KEY` solo su una nuova installazione con chiave vuota. Quando MySQL è pronto, applica le migrazioni al database del progetto modificato e compila gli asset Vite in `public/build`.

```bash
docker compose -p regops-apache exec laravel php artisan key:generate
docker compose -p regops-apache exec laravel php artisan migrate
docker compose -p regops-apache exec laravel npm run build
```

Per consultare i log di Apache usa `docker compose -p regops-apache logs --tail 100 laravel`. Per fermare questo stack conservando i volumi usa `docker compose -p regops-apache stop`.

## Riavvio di un ambiente già configurato

Se i container esistono già e sono fermi, riavviali dalla cartella `RegOps-modificato`.

```bash
docker compose -p regops-apache start laravel mysql
docker compose -p regops-apache ps
```

Se usi anche GitLab, avvia `gitlab` e, quando è pronto, `gitlab-runner`.

```bash
docker compose -p regops-apache start gitlab
docker compose -p regops-apache start gitlab-runner
```

`start` riutilizza i container e i volumi esistenti. Usa lo stesso `.env` e conserva la chiave applicativa già configurata.

## Configurazione GitLab e Runner

Sul computer host associa `gitlab-regops-apache.test` a `127.0.0.1` nel file hosts. Usa `http://gitlab-regops-apache.test:8081` nel browser, in **Configure GIT** di RegOps e per registrare il Runner. Il nome coincide con `external_url` e con l’alias DNS nella rete Docker.

```bash
docker compose -p regops-apache up -d gitlab
```

Quando GitLab è pronto, accedi con l’utente `root` e la password iniziale in `/etc/gitlab/initial_root_password` se il file è ancora disponibile. Crea o importa il repository e crea un Runner dedicato al progetto.

```bash
docker compose -p regops-apache up -d --no-deps gitlab-runner
docker compose -p regops-apache exec gitlab-runner gitlab-runner register
```

Inserisci il token di autenticazione `glrt-` al prompt di registrazione. Scegli l’executor `docker` e l’immagine predefinita `python:3.8`. Nel `config.toml` del volume del Runner, imposta `network_mode = "regops-apache_app_network"` nella sezione `[runners.docker]`. Verifica che il Runner risulti online nel progetto.

In **Configure GIT**, inserisci il PAT GitLab, l’URL dell’istanza e l’ID del progetto GitLab. Copia il token Sanctum dal riquadro **Personal Secret Token** subito dopo la generazione. Configura le seguenti variabili nel progetto GitLab.

- `CI_PUSH_TOKEN` è il PAT GitLab con scope `write_repository`. Salvalo come variabile mascherata.
- `REGOPS_API_ENTRY` usa l’URL interno `http://laravel/api/git/v1/<id-progetto-regops>/tag`.
- `REGOPS_API_TOKEN` è il token Sanctum completo nel formato `ID|segreto`, senza prefisso `Bearer`. Salvalo come variabile mascherata.

Per una MR sul branch di prova non protetto, le variabili necessarie devono essere disponibili a quel branch. GitLab fornisce automaticamente `CI_SERVER_URL` e `CI_PROJECT_PATH`.
