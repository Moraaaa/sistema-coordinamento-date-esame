# Sistema Web per il Coordinamento delle Date di Esame

Applicazione web sviluppata con **Laravel 12**, PHP, MySQL/MariaDB, Blade, JavaScript e Fetch API.

Il sistema supporta la pianificazione degli appelli universitari, distingue i permessi tra amministratore e docente e controlla automaticamente i principali conflitti di calendario.

## Funzionalità principali

### Amministratore

- gestione docenti;
- gestione corsi di studio;
- gestione insegnamenti;
- associazione tra docenti e insegnamenti;
- gestione aule;
- gestione sessioni d’esame;
- configurazione del numero minimo di appelli;
- configurazione dei conflitti bloccanti o solo informativi;
- inserimento, modifica ed eliminazione di tutti gli appelli;
- calendario completo;
- importazione iniziale da file Excel `.xlsx`.

### Docente

- visualizzazione degli insegnamenti assegnati;
- inserimento, modifica ed eliminazione dei propri appelli;
- operazioni consentite solo durante il periodo di inserimento della sessione;
- calendario con dettagli completi dei propri appelli;
- visualizzazione dei soli intervalli occupati per gli appelli altrui.

## Controlli dei conflitti

Il sistema verifica:

1. **stesso corso di studio e stesso anno:** non sono consentiti due esami nello stesso giorno quando il relativo controllo è bloccante;
2. **stesso docente:** non sono consentiti appelli con orari sovrapposti;
3. **stessa aula:** non sono consentiti appelli con orari sovrapposti;
4. i controlli vengono eseguiti anche tra sessioni differenti;
5. ogni conflitto può essere configurato come bloccante oppure come semplice segnalazione.

La verifica viene eseguita sia lato server sia tramite Fetch API mentre si compila il form.

## Requisiti

- PHP 8.2 o successivo;
- Composer;
- MySQL o MariaDB;
- estensioni PHP richieste da Laravel e PhpSpreadsheet, in particolare `gd`, `zip`, `mbstring`, `xml` e `fileinfo`;
- XAMPP è sufficiente per l’esecuzione locale.

Il progetto non richiede `npm install` per funzionare: CSS e JavaScript utilizzati dall’applicazione sono già presenti nella cartella `public`.

## Installazione con XAMPP

### 1. Copiare il progetto

Copiare la cartella dentro:

```text
C:\xampp\htdocs\coordinamento-esami-laravel
```

### 2. Creare il database

Da phpMyAdmin creare un database con nome:

```text
coordinamento_esami_laravel
```

Collation consigliata:

```text
utf8mb4_unicode_ci
```

### 3. Preparare il file `.env`

Dal Prompt dei comandi:

```bat
cd /d C:\xampp\htdocs\coordinamento-esami-laravel
copy .env.example .env
```

La configurazione predefinita usa:

```text
DB_DATABASE=coordinamento_esami_laravel
DB_USERNAME=root
DB_PASSWORD=
```

Modificare questi valori solo se MySQL utilizza credenziali differenti.

### 4. Installare le dipendenze

```bat
composer install
```

### 5. Generare la chiave applicativa

```bat
php artisan key:generate
```

### 6. Creare e popolare il database

```bat
php artisan migrate:fresh --seed
```

Il comando elimina eventuali tabelle presenti nel database selezionato e ricrea i dati dimostrativi.

### 7. Pulire le cache

```bat
php artisan optimize:clear
```

### 8. Avviare il progetto

```bat
php artisan serve
```

Aprire:

```text
http://127.0.0.1:8000
```

## Account dimostrativi

### Amministratore

```text
Email: admin@uni.it
Password: password
```

### Docenti

```text
mario.rossi@uni.it
luca.bianchi@uni.it
anna.verdi@uni.it
```

Per tutti gli account dimostrativi:

```text
Password: password
```

## Importazione Excel

L’amministratore può aprire:

```text
Admin → Importa Excel
```

Il modello contiene quattro fogli:

- `Corsi`;
- `Docenti`;
- `Insegnamenti`;
- `Associazioni`.

L’importazione è **atomica**: se una riga contiene un errore, nessun dato del file viene salvato.

Il file modello è disponibile anche in:

```text
public/modelli/modello_importazione_configurazione.xlsx
```

## Struttura principale

```text
app/Http/Controllers     controller Laravel
app/Http/Middleware      controllo dei ruoli e degli account attivi
app/Models               modelli Eloquent
app/Services             logica conflitti e importazione Excel
database/migrations      struttura del database
database/seeders         dati dimostrativi
public/css                fogli di stile
public/js                 Fetch API e aggiornamento calendario
resources/views           pagine Blade
routes/web.php            route web e protezione per ruolo
```

## Sicurezza e coerenza

- password memorizzate tramite hashing;
- autenticazione tramite sessione Laravel;
- protezione CSRF sui form;
- route separate per amministratore e docente;
- un docente può modificare solo i propri appelli;
- un account disattivato viene escluso dalle aree riservate;
- non è possibile disattivare entità collegate ad appelli futuri;
- non è possibile rimuovere un’associazione utilizzata da appelli;
- i dettagli degli appelli altrui non vengono esposti ai docenti.

## Test rapidi

Controllo della sintassi e dei test automatici:

```bat
php artisan test
```

Controllo delle route:

```bat
php artisan route:list
```

Per i test funzionali manuali consultare `CHECKLIST_TEST.md`.
