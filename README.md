# LaravelSamdCoplianceManager Project Setup Guide

Questo documento ti guiderà passo passo nell'installazione e configurazione del progetto Laravel. Assicurati di seguire tutti i passaggi per far funzionare correttamente l'applicazione.

---

## Prerequisiti

Per eseguire il progetto, devi installare i seguenti strumenti:

1. **PHP** (>= 8.2) e tutte le estensioni richieste: 

    PHP >= 8.2,  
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
3. **Apache** o un altro server compatibile (es. Nginx)
4. **MySQL** o un altro database supportato
5. **Node.js** (per gestire i pacchetti frontend con npm)

---

## Installazione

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

   Copia il file `.env.example` e rinominalo come `.env`:

   ```bash
   cp .env.example .env
   ```

5. **Configura il database e altre impostazioni**

   Apri il file `.env` e modifica le seguenti variabili:

   - **Nome del database**:
     ```env
     DB_DATABASE=nome_database
     ```
   - **Username e password del database**:
     ```env
     DB_USERNAME=tuo_username
     DB_PASSWORD=tua_password
     ```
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

2. **(Opzionale) Configura Apache o Nginx**

   Per eseguire il progetto su Apache, configura il tuo file di virtual host puntando alla directory `public/` del progetto.

---

## Risoluzione dei problemi

- **Errore di permessi**: Assicurati che i file nelle directory `storage` e `bootstrap/cache` abbiano i permessi corretti:

  ```bash
  chmod -R 775 storage bootstrap/cache
  ```

- **Mancano estensioni PHP**: Verifica che le estensioni richieste siano installate (es. `mbstring`, `openssl`, `pdo`, ecc.).

- **Errore 500**: Controlla i log in `storage/logs/` per dettagli.

---

## Note aggiuntive

- **Per aggiornare le dipendenze**:
  ```bash
  composer update
  ```

- **Per eseguire i test** (se sono stati configurati):
  ```bash
  php artisan test
  ```

---

# Struttura
- `database/migrations` contiene la struttura del database  
- `app/models` contiene i modelli
- `app/Http/controllers` contiene le funzioni
- `routes/app` contiene gli URI 

Se hai ulteriori domande o problemi, fai riferimento alla [documentazione ufficiale di Laravel](https://laravel.com/docs).

## Installazione con DockerFile

Verifica di aver installato [Docker] (https://docs.docker.com/get-started/get-docker/)

Esegui i seguenti comandi:

1. **Esegui il seguente comando per installare tutte le immagini necessarie per i conteiner**
   
   Questo comando costruirà le immagini Docker per l'applicazione (Gitlab, GitlabRunner, PHP, MySQL e Nginx), usando il Dockerfile e le configurazioni definite nel docker-compose.yml.

   ```bash
  docker-compose build
  ```
---

2. **Una volta che le immagini sono state costruiti avvia i contenitori in modalità detached (in background)**

   ```bash
  docker-compose up -d
  ```
---

3. **Nella bash del contenitore regops_app in esecuzione eseguire i seguenti comandi:**

  Per generare la chiave dell'app:

  ```bash
  php artisan key:generate
  ```

  Per eseguire le migrazioni del database:
  ```bash
  php artisan migrate
  ```

  Per generare la ultima versione dei file statici javascript e css:

   ```bash
  npm run build
  ```

  Opzionale per la modalità sviluppo:

  ```bash
  npm run dev
  ```
---

4. **Altri comandi utili:**

  Per fermare i Container:

   ```bash
  docker-compose stop
  ```

   Per rimuovere i volumi contenente i dati associati ai Container:
   ```bash
  docker-compose down --volumes
  ```

## Accedere a Gitlab con la password generata la primo avvio e configurare un Gitlab Runner
