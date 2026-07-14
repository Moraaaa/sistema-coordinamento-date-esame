<?php

namespace App\Services;

use App\Models\Appello;
use App\Models\CorsoStudio;
use App\Models\DocenteInsegnamento;
use App\Models\Insegnamento;
use App\Models\Utente;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use RuntimeException;
use Throwable;

class ExcelImportService
{
    private const FOGLI = [
        'Corsi' => [
            'nome',
            'descrizione',
            'attivo',
        ],
        'Docenti' => [
            'nome',
            'cognome',
            'email',
            'password',
            'attivo',
        ],
        'Insegnamenti' => [
            'corso',
            'nome',
            'anno',
            'semestre',
            'cfu',
            'attivo',
        ],
        'Associazioni' => [
            'email_docente',
            'corso',
            'insegnamento',
            'anno',
        ],
    ];

    public function importa(string $percorsoFile): array
    {
        if (! class_exists(IOFactory::class)) {
            throw new RuntimeException(
                'La libreria PhpSpreadsheet non è installata. '
                . 'Esegui: composer require phpoffice/phpspreadsheet'
            );
        }

        $spreadsheet = null;

        try {
            $reader = IOFactory::createReader('Xlsx');
            $reader->setReadDataOnly(true);
            $reader->setLoadSheetsOnly(array_keys(self::FOGLI));

            $spreadsheet = $reader->load($percorsoFile);
            $dati = $this->leggiTuttiIFogli($spreadsheet);

            return DB::transaction(function () use ($dati): array {
                $errori = [];
                $risultato = $this->risultatoVuoto();

                $this->importaCorsi(
                    $dati['Corsi'],
                    $risultato['corsi'],
                    $errori
                );

                $this->importaDocenti(
                    $dati['Docenti'],
                    $risultato['docenti'],
                    $errori
                );

                $this->importaInsegnamenti(
                    $dati['Insegnamenti'],
                    $risultato['insegnamenti'],
                    $errori
                );

                $this->importaAssociazioni(
                    $dati['Associazioni'],
                    $risultato['associazioni'],
                    $errori
                );

                if ($errori !== []) {
                    throw ValidationException::withMessages([
                        'file_excel' => $errori,
                    ]);
                }

                return $risultato;
            });
        } catch (ValidationException $eccezione) {
            throw $eccezione;
        } catch (Throwable $eccezione) {
            throw new RuntimeException(
                'Impossibile leggere il file Excel. '
                . 'Controlla che sia un file .xlsx valido e '
                . 'che utilizzi il modello fornito.',
                previous: $eccezione
            );
        } finally {
            if ($spreadsheet instanceof Spreadsheet) {
                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);
            }
        }
    }

    private function leggiTuttiIFogli(
        Spreadsheet $spreadsheet
    ): array {
        $dati = [];
        $errori = [];

        foreach (self::FOGLI as $nomeFoglio => $intestazioni) {
            $foglio = $spreadsheet->getSheetByName($nomeFoglio);

            if ($foglio === null) {
                $errori[] =
                    'Manca il foglio obbligatorio "' . $nomeFoglio . '".';
                continue;
            }

            $righe = $foglio->toArray(
                null,
                true,
                true,
                false
            );

            if ($righe === []) {
                $errori[] =
                    'Il foglio "' . $nomeFoglio . '" è vuoto.';
                continue;
            }

            $intestazioniTrovate = array_map(
                fn ($valore) => $this->normalizzaIntestazione(
                    $valore
                ),
                $righe[0]
            );

            $intestazioniTrovate = array_slice(
                $intestazioniTrovate,
                0,
                count($intestazioni)
            );

            if ($intestazioniTrovate !== $intestazioni) {
                $errori[] =
                    'Le intestazioni del foglio "' . $nomeFoglio
                    . '" non corrispondono al modello. Attese: '
                    . implode(', ', $intestazioni)
                    . '.';
                continue;
            }

            $righeMappate = [];

            foreach (array_slice($righe, 1) as $indice => $riga) {
                $numeroRiga = $indice + 2;
                $valori = array_slice(
                    array_pad($riga, count($intestazioni), null),
                    0,
                    count($intestazioni)
                );

                if ($this->rigaVuota($valori)) {
                    continue;
                }

                $rigaAssociativa = array_combine(
                    $intestazioni,
                    array_map(
                        fn ($valore) => $this->normalizzaValore(
                            $valore
                        ),
                        $valori
                    )
                );

                $rigaAssociativa['_riga'] = $numeroRiga;
                $righeMappate[] = $rigaAssociativa;
            }

            $dati[$nomeFoglio] = $righeMappate;
        }

        if ($errori !== []) {
            throw ValidationException::withMessages([
                'file_excel' => $errori,
            ]);
        }

        return $dati;
    }

    private function importaCorsi(
        array $righe,
        array &$conteggi,
        array &$errori
    ): void {
        $chiaviViste = [];

        foreach ($righe as $riga) {
            $numero = $riga['_riga'];

            $validator = Validator::make(
                $riga,
                [
                    'nome' => [
                        'required',
                        'string',
                        'max:150',
                    ],
                    'descrizione' => [
                        'nullable',
                        'string',
                        'max:500',
                    ],
                ],
                [
                    'nome.required' =>
                        'il nome del corso è obbligatorio',
                    'nome.max' =>
                        'il nome del corso supera 150 caratteri',
                    'descrizione.max' =>
                        'la descrizione supera 500 caratteri',
                ]
            );

            if ($validator->fails()) {
                $this->aggiungiErroriValidazione(
                    'Corsi',
                    $numero,
                    $validator->errors()->all(),
                    $errori
                );
                continue;
            }

            try {
                $attivo = $this->leggiBooleano(
                    $riga['attivo'],
                    true
                );
            } catch (RuntimeException $eccezione) {
                $errori[] =
                    'Foglio Corsi, riga ' . $numero . ': '
                    . $eccezione->getMessage();
                continue;
            }

            $nome = trim($riga['nome']);
            $chiave = Str::lower($nome);

            if (isset($chiaviViste[$chiave])) {
                $errori[] =
                    'Foglio Corsi, riga ' . $numero
                    . ': corso duplicato nel file; era già presente '
                    . 'alla riga ' . $chiaviViste[$chiave] . '.';
                continue;
            }

            $chiaviViste[$chiave] = $numero;

            $descrizione = trim((string) $riga['descrizione']);

            $esistente = CorsoStudio::query()
                ->where('nome', $nome)
                ->first();

            if (
                $esistente
                && $esistente->attivo
                && ! $attivo
                && $this->corsoHaAppelliFuturi(
                    $esistente->id_corso
                )
            ) {
                $errori[] =
                    'Foglio Corsi, riga ' . $numero
                    . ': non puoi disattivare il corso perché '
                    . 'contiene insegnamenti con appelli futuri.';
                continue;
            }

            $modello = CorsoStudio::updateOrCreate(
                ['nome' => $nome],
                [
                    'descrizione' =>
                        $descrizione === '' ? null : $descrizione,
                    'attivo' => $attivo,
                ]
            );

            $this->aggiornaConteggiModello(
                $modello,
                $conteggi
            );
        }
    }

    private function importaDocenti(
        array $righe,
        array &$conteggi,
        array &$errori
    ): void {
        $chiaviViste = [];

        foreach ($righe as $riga) {
            $numero = $riga['_riga'];

            $validator = Validator::make(
                $riga,
                [
                    'nome' => [
                        'required',
                        'string',
                        'max:100',
                    ],
                    'cognome' => [
                        'required',
                        'string',
                        'max:100',
                    ],
                    'email' => [
                        'required',
                        'email',
                        'max:150',
                    ],
                    'password' => [
                        'nullable',
                        'string',
                        'min:6',
                        'max:255',
                    ],
                ],
                [
                    'nome.required' =>
                        'il nome del docente è obbligatorio',
                    'cognome.required' =>
                        'il cognome del docente è obbligatorio',
                    'email.required' =>
                        'l’email del docente è obbligatoria',
                    'email.email' =>
                        'l’email del docente non è valida',
                    'password.min' =>
                        'la password deve contenere almeno 6 caratteri',
                ]
            );

            if ($validator->fails()) {
                $this->aggiungiErroriValidazione(
                    'Docenti',
                    $numero,
                    $validator->errors()->all(),
                    $errori
                );
                continue;
            }

            try {
                $attivo = $this->leggiBooleano(
                    $riga['attivo'],
                    true
                );
            } catch (RuntimeException $eccezione) {
                $errori[] =
                    'Foglio Docenti, riga ' . $numero . ': '
                    . $eccezione->getMessage();
                continue;
            }

            $email = Str::lower(trim($riga['email']));

            if (isset($chiaviViste[$email])) {
                $errori[] =
                    'Foglio Docenti, riga ' . $numero
                    . ': email duplicata nel file; era già presente '
                    . 'alla riga ' . $chiaviViste[$email] . '.';
                continue;
            }

            $chiaviViste[$email] = $numero;

            $esistente = Utente::query()
                ->where('email', $email)
                ->first();

            if ($esistente && $esistente->ruolo !== 'docente') {
                $errori[] =
                    'Foglio Docenti, riga ' . $numero
                    . ': l’email appartiene già a un amministratore.';
                continue;
            }

            $password = trim((string) $riga['password']);

            if (! $esistente && $password === '') {
                $errori[] =
                    'Foglio Docenti, riga ' . $numero
                    . ': per un nuovo docente la password '
                    . 'è obbligatoria.';
                continue;
            }

            if (
                $esistente
                && $esistente->attivo
                && ! $attivo
                && $this->docenteHaAppelliFuturi(
                    $esistente->id_utente
                )
            ) {
                $errori[] =
                    'Foglio Docenti, riga ' . $numero
                    . ': non puoi disattivare il docente perché '
                    . 'ha appelli previsti da oggi in avanti.';
                continue;
            }

            $attributi = [
                'nome' => trim($riga['nome']),
                'cognome' => trim($riga['cognome']),
                'ruolo' => 'docente',
                'attivo' => $attivo,
            ];

            if ($password !== '') {
                $attributi['password_hash'] =
                    Hash::make($password);
            }

            $modello = Utente::updateOrCreate(
                ['email' => $email],
                $attributi
            );

            $this->aggiornaConteggiModello(
                $modello,
                $conteggi
            );
        }
    }

    private function importaInsegnamenti(
        array $righe,
        array &$conteggi,
        array &$errori
    ): void {
        $chiaviViste = [];

        foreach ($righe as $riga) {
            $numero = $riga['_riga'];

            $validator = Validator::make(
                $riga,
                [
                    'corso' => [
                        'required',
                        'string',
                        'max:150',
                    ],
                    'nome' => [
                        'required',
                        'string',
                        'max:150',
                    ],
                    'anno' => [
                        'required',
                        'integer',
                        'between:1,5',
                    ],
                    'semestre' => [
                        'required',
                        'integer',
                        'in:1,2',
                    ],
                    'cfu' => [
                        'required',
                        'integer',
                        'between:1,30',
                    ],
                ],
                [
                    'corso.required' =>
                        'il corso di studio è obbligatorio',
                    'nome.required' =>
                        'il nome dell’insegnamento è obbligatorio',
                    'anno.integer' =>
                        'l’anno deve essere un numero intero',
                    'anno.between' =>
                        'l’anno deve essere compreso tra 1 e 5',
                    'semestre.in' =>
                        'il semestre deve essere 1 oppure 2',
                    'cfu.between' =>
                        'i CFU devono essere compresi tra 1 e 30',
                ]
            );

            if ($validator->fails()) {
                $this->aggiungiErroriValidazione(
                    'Insegnamenti',
                    $numero,
                    $validator->errors()->all(),
                    $errori
                );
                continue;
            }

            try {
                $attivo = $this->leggiBooleano(
                    $riga['attivo'],
                    true
                );
            } catch (RuntimeException $eccezione) {
                $errori[] =
                    'Foglio Insegnamenti, riga ' . $numero . ': '
                    . $eccezione->getMessage();
                continue;
            }

            $nomeCorso = trim($riga['corso']);
            $nome = trim($riga['nome']);
            $anno = (int) $riga['anno'];

            $chiave = Str::lower(
                $nomeCorso . '|' . $nome . '|' . $anno
            );

            if (isset($chiaviViste[$chiave])) {
                $errori[] =
                    'Foglio Insegnamenti, riga ' . $numero
                    . ': insegnamento duplicato nel file; '
                    . 'era già presente alla riga '
                    . $chiaviViste[$chiave] . '.';
                continue;
            }

            $chiaviViste[$chiave] = $numero;

            $corso = CorsoStudio::query()
                ->where('nome', $nomeCorso)
                ->first();

            if (! $corso) {
                $errori[] =
                    'Foglio Insegnamenti, riga ' . $numero
                    . ': il corso "' . $nomeCorso
                    . '" non esiste.';
                continue;
            }

            if ($attivo && ! $corso->attivo) {
                $errori[] =
                    'Foglio Insegnamenti, riga ' . $numero
                    . ': non puoi attivare un insegnamento '
                    . 'appartenente a un corso inattivo.';
                continue;
            }

            $esistente = Insegnamento::query()
                ->where('id_corso', $corso->id_corso)
                ->where('nome', $nome)
                ->where('anno', $anno)
                ->first();

            if (
                $esistente
                && $esistente->attivo
                && ! $attivo
                && $this->insegnamentoHaAppelliFuturi(
                    $esistente->id_insegnamento
                )
            ) {
                $errori[] =
                    'Foglio Insegnamenti, riga ' . $numero
                    . ': non puoi disattivare l’insegnamento '
                    . 'perché ha appelli futuri.';
                continue;
            }

            $modello = Insegnamento::updateOrCreate(
                [
                    'id_corso' => $corso->id_corso,
                    'nome' => $nome,
                    'anno' => $anno,
                ],
                [
                    'semestre' => (int) $riga['semestre'],
                    'cfu' => (int) $riga['cfu'],
                    'attivo' => $attivo,
                ]
            );

            $this->aggiornaConteggiModello(
                $modello,
                $conteggi
            );
        }
    }

    private function importaAssociazioni(
        array $righe,
        array &$conteggi,
        array &$errori
    ): void {
        $chiaviViste = [];

        foreach ($righe as $riga) {
            $numero = $riga['_riga'];

            $validator = Validator::make(
                $riga,
                [
                    'email_docente' => [
                        'required',
                        'email',
                        'max:150',
                    ],
                    'corso' => [
                        'required',
                        'string',
                        'max:150',
                    ],
                    'insegnamento' => [
                        'required',
                        'string',
                        'max:150',
                    ],
                    'anno' => [
                        'required',
                        'integer',
                        'between:1,5',
                    ],
                ],
                [
                    'email_docente.required' =>
                        'l’email del docente è obbligatoria',
                    'email_docente.email' =>
                        'l’email del docente non è valida',
                    'corso.required' =>
                        'il corso di studio è obbligatorio',
                    'insegnamento.required' =>
                        'il nome dell’insegnamento è obbligatorio',
                    'anno.between' =>
                        'l’anno deve essere compreso tra 1 e 5',
                ]
            );

            if ($validator->fails()) {
                $this->aggiungiErroriValidazione(
                    'Associazioni',
                    $numero,
                    $validator->errors()->all(),
                    $errori
                );
                continue;
            }

            $email = Str::lower(
                trim($riga['email_docente'])
            );
            $nomeCorso = trim($riga['corso']);
            $nomeInsegnamento = trim(
                $riga['insegnamento']
            );
            $anno = (int) $riga['anno'];

            $chiave = Str::lower(
                $email
                . '|'
                . $nomeCorso
                . '|'
                . $nomeInsegnamento
                . '|'
                . $anno
            );

            if (isset($chiaviViste[$chiave])) {
                $errori[] =
                    'Foglio Associazioni, riga ' . $numero
                    . ': associazione duplicata nel file; '
                    . 'era già presente alla riga '
                    . $chiaviViste[$chiave] . '.';
                continue;
            }

            $chiaviViste[$chiave] = $numero;

            $docente = Utente::query()
                ->where('email', $email)
                ->where('ruolo', 'docente')
                ->first();

            if (! $docente) {
                $errori[] =
                    'Foglio Associazioni, riga ' . $numero
                    . ': il docente con email "' . $email
                    . '" non esiste.';
                continue;
            }

            if (! $docente->attivo) {
                $errori[] =
                    'Foglio Associazioni, riga ' . $numero
                    . ': il docente indicato non è attivo.';
                continue;
            }

            $corso = CorsoStudio::query()
                ->where('nome', $nomeCorso)
                ->first();

            if (! $corso) {
                $errori[] =
                    'Foglio Associazioni, riga ' . $numero
                    . ': il corso "' . $nomeCorso
                    . '" non esiste.';
                continue;
            }

            if (! $corso->attivo) {
                $errori[] =
                    'Foglio Associazioni, riga ' . $numero
                    . ': il corso indicato non è attivo.';
                continue;
            }

            $insegnamento = Insegnamento::query()
                ->where('id_corso', $corso->id_corso)
                ->where('nome', $nomeInsegnamento)
                ->where('anno', $anno)
                ->first();

            if (! $insegnamento) {
                $errori[] =
                    'Foglio Associazioni, riga ' . $numero
                    . ': l’insegnamento "' . $nomeInsegnamento
                    . '" non esiste nel corso indicato '
                    . 'per l’anno ' . $anno . '.';
                continue;
            }

            if (! $insegnamento->attivo) {
                $errori[] =
                    'Foglio Associazioni, riga ' . $numero
                    . ': l’insegnamento indicato non è attivo.';
                continue;
            }

            $associazione = DocenteInsegnamento::firstOrCreate([
                'id_docente' => $docente->id_utente,
                'id_insegnamento' =>
                    $insegnamento->id_insegnamento,
            ]);

            if ($associazione->wasRecentlyCreated) {
                $conteggi['creati']++;
            } else {
                $conteggi['invariati']++;
            }
        }
    }

    private function corsoHaAppelliFuturi(int $idCorso): bool
    {
        return Appello::query()
            ->whereDate('data_appello', '>=', today())
            ->whereHas(
                'insegnamento',
                fn ($query) => $query->where(
                    'id_corso',
                    $idCorso
                )
            )
            ->exists();
    }

    private function docenteHaAppelliFuturi(int $idDocente): bool
    {
        return Appello::query()
            ->where('id_docente', $idDocente)
            ->whereDate('data_appello', '>=', today())
            ->exists();
    }

    private function insegnamentoHaAppelliFuturi(
        int $idInsegnamento
    ): bool {
        return Appello::query()
            ->where('id_insegnamento', $idInsegnamento)
            ->whereDate('data_appello', '>=', today())
            ->exists();
    }

    private function aggiornaConteggiModello(
        $modello,
        array &$conteggi
    ): void {
        if ($modello->wasRecentlyCreated) {
            $conteggi['creati']++;

            return;
        }

        if ($modello->wasChanged()) {
            $conteggi['aggiornati']++;

            return;
        }

        $conteggi['invariati']++;
    }

    private function aggiungiErroriValidazione(
        string $foglio,
        int $numeroRiga,
        array $messaggi,
        array &$errori
    ): void {
        foreach ($messaggi as $messaggio) {
            $errori[] =
                'Foglio ' . $foglio
                . ', riga ' . $numeroRiga
                . ': ' . $messaggio . '.';
        }
    }

    private function leggiBooleano(
        mixed $valore,
        bool $predefinito
    ): bool {
        if ($valore === null || trim((string) $valore) === '') {
            return $predefinito;
        }

        if (is_bool($valore)) {
            return $valore;
        }

        if (is_numeric($valore)) {
            if ((int) $valore === 1) {
                return true;
            }

            if ((int) $valore === 0) {
                return false;
            }
        }

        $testo = Str::lower(
            Str::ascii(trim((string) $valore))
        );

        if (in_array(
            $testo,
            ['si', 's', 'true', 'vero', 'attivo', 'attiva', 'yes'],
            true
        )) {
            return true;
        }

        if (in_array(
            $testo,
            ['no', 'n', 'false', 'falso', 'inattivo', 'inattiva'],
            true
        )) {
            return false;
        }

        throw new RuntimeException(
            'il valore della colonna attivo deve essere Sì oppure No'
        );
    }

    private function normalizzaIntestazione(
        mixed $valore
    ): string {
        $testo = Str::lower(
            Str::ascii(trim((string) $valore))
        );

        $testo = preg_replace(
            '/[^a-z0-9]+/',
            '_',
            $testo
        );

        return trim((string) $testo, '_');
    }

    private function normalizzaValore(
        mixed $valore
    ): mixed {
        if (is_string($valore)) {
            return trim($valore);
        }

        return $valore;
    }

    private function rigaVuota(array $valori): bool
    {
        foreach ($valori as $valore) {
            if (
                $valore !== null
                && trim((string) $valore) !== ''
            ) {
                return false;
            }
        }

        return true;
    }

    private function risultatoVuoto(): array
    {
        return [
            'corsi' => [
                'creati' => 0,
                'aggiornati' => 0,
                'invariati' => 0,
            ],
            'docenti' => [
                'creati' => 0,
                'aggiornati' => 0,
                'invariati' => 0,
            ],
            'insegnamenti' => [
                'creati' => 0,
                'aggiornati' => 0,
                'invariati' => 0,
            ],
            'associazioni' => [
                'creati' => 0,
                'aggiornati' => 0,
                'invariati' => 0,
            ],
        ];
    }
}
