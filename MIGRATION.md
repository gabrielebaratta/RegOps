# Migrazione di RegOps a Laravel 13

In `RegOps-modificato` la migrazione è passata da Laravel 11.41.3 a 12.74.0 e poi a 13.44.1. [Guida Laravel 12](https://laravel.com/docs/12.x/upgrade) · [Guida Laravel 13](https://laravel.com/docs/13.x/upgrade) · [Release Laravel 13.44.1](https://github.com/laravel/framework/releases/tag/v13.44.1)

## Versioni

| Componente | Baseline | Passaggio Laravel 12 | Laravel 13 |
| --- | --- | --- | --- |
| Laravel Framework | 11.41.3 | 12.74.0 | 13.44.1 |
| PHP nel container | 8.4.2 | 8.4.2 | 8.4.2 |
| Composer nel container | 2.11.2 | 2.11.2 | 2.11.2 |
| Breeze | 2.3.3 | 2.4.2 | 2.4.2 |
| Sanctum | 4.0.8 | 4.5.0 | 4.5.0 |
| Wrapper Laravel DomPDF | 3.1.0 | 3.1.2 | 3.1.2 |
| Dompdf | 3.1.0 | 3.1.6 | 3.1.6 |
| Tinker | 2.10.1 | 2.11.1 | 3.2.0 |
| PHPUnit | 11.5.6 | 11.5.58 | 12.5.45 |
| Collision | 8.6.1 | 8.9.6 | 8.9.6 |
| Carbon | 3.8.4 | 3.15.1 | 3.15.1 |
| Symfony HttpFoundation | 7.2.3 | 7.4.25 | 8.2.0 |

L'ambiente Docker usa Apache con `php_module` e `mpm_prefork`, MySQL 8.0, GitLab CE 17.7.7 e GitLab Runner 17.7.1. L'applicazione è esposta su [localhost:8001](http://localhost:8001).

## Modifiche e compatibilità

- **Dipendenze.** `composer.json` dichiara Laravel `^13.0`, Tinker `^3.0` e PHPUnit `^12.0`. Il requisito PHP `^8.4` corrisponde al lockfile risolto sul container, che include Symfony 8. I vincoli minimi di Breeze, Sanctum, DomPDF e Collision fanno riferimento alle versioni verificate. Composer ha generato il lockfile in due passaggi, con le verifiche di piattaforma e sicurezza attive. Breeze resta una dipendenza di sviluppo e il codice di autenticazione locale continua a essere servito dai controller e dalle viste del progetto.
- **Laravel 12.** Il progetto usava già Carbon 3 e definiva esplicitamente la directory del disco locale. Il controllo delle guide e del codice ha incluso UUID, validazione delle immagini, risoluzione delle dipendenze e precedenza delle rotte.
- **Laravel 13.** `bootstrap/app.php` adotta `preventRequestForgery` con l'esclusione esistente `api/git/*`. `config/sanctum.php` usa la classe `PreventRequestForgery`. Il browser beneficia anche della verifica dell'origine prevista dal framework. Restano in uso i nomi e i prefissi di sessione e cache definiti dall'applicazione e il formato di sessione PHP. Il controllo del codice ha incluso `upsert`, eliminazioni con join, cache di oggetti, classi personalizzate e cambiamenti nei valori predefiniti. Laravel 13 cambia il testo predefinito dell'oggetto dell'e-mail di reset password.
- **Rotte.** `routes/web.php` importa `TemporaryPasswordNotificationController` dal namespace corretto, necessario per elencare le rotte con `php artisan route:list --except-vendor`. Per rigenerare le cache di rotte ed eventi, esegui i comandi Artisan come `www-data`.
- **Test originali.** Registrazione e profilo inviano `firstname` e `lastname`, come richiesto dalle regole in uso. Il test della notifica usa un modello utente con l'e-mail attesa e converte il rendering HTML in stringa prima dell'asserzione.
- **Avvio.** Il servizio Laravel usa l'impronta dei manifest Composer per aggiornare le dipendenze nel volume `laravel_vendor` quando cambia `composer.json` o `composer.lock`.

## Test isolati

La migrazione di `systems` richiede la collation MySQL `utf8mb4_general_ci`. Per eseguire i test, sostituisci `regops_test_dedicato` con uno schema MySQL vuoto e riservato ai test. L'account applicativo deve avere accesso allo schema dal container. Il blocco PowerShell verifica lo schema selezionato prima di avviare la suite, poiché `RefreshDatabase` può ricrearne le tabelle.

```powershell
$schema = 'regops_test_dedicato'
$testArgs = @(
    'compose', 'exec', '-T', '--user', 'www-data',
    '-e', 'APP_ENV=testing', '-e', 'APP_CONFIG_CACHE=/tmp/regops-test-config.php',
    '-e', 'APP_ROUTES_CACHE=/tmp/regops-test-routes.php',
    '-e', 'APP_EVENTS_CACHE=/tmp/regops-test-events.php',
    '-e', 'DB_CONNECTION=mysql', '-e', "DB_DATABASE=$schema",
    '-e', 'DB_URL=(null)', '-e', 'LOG_CHANNEL=null', 'laravel'
)

@'
<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$actual = $app['db']->connection()->getPdo()->query('SELECT DATABASE()')->fetchColumn();
if ($actual !== getenv('DB_DATABASE') || $actual === 'regops_apache') {
    exit(1);
}
echo $actual, PHP_EOL;
'@ | docker @testArgs php
if ($LASTEXITCODE -ne 0) { throw 'Verifica dello schema di test fallita' }
docker @testArgs php artisan test --compact --do-not-cache-result
```

## Controlli HTTP

Per controllare le risposte HTTP senza autenticazione, esegui da PowerShell:

```powershell
foreach ($path in '/up', '/', '/login', '/dashboard') {
    curl.exe --silent --show-error --output NUL --write-out "$path %{http_code}`n" "http://localhost:8001$path"
}
```

## Controlli Composer

Il [README](README.md#controlli-con-docker-compose) riporta i comandi per validare i manifest, controllare i requisiti della piattaforma ed eseguire l'audit del lockfile. Per simulare l'installazione delle dipendenze usa `docker compose exec -T laravel composer install --dry-run`.
