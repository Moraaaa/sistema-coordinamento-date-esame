<?php

namespace App\Services;

use App\Models\Appello;
use App\Models\Aula;
use App\Models\Insegnamento;
use App\Models\SessioneEsame;
use App\Models\Utente;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AppelloService
{
    public const TIPOLOGIE = [
        'Scritto',
        'Orale',
        'Scritto + orale',
        'Laboratorio',
        'Progetto',
        'Altro',
    ];

    public function preparaDati(
        Request $request,
        Utente $utente,
        bool $conDettagliEsame = true
    ): array {
        if (! $utente->isAdmin() && ! $utente->isDocente()) {
            abort(403, 'Ruolo non autorizzato.');
        }

        $regole = [
            'id_sessione' => [
                'required',
                'integer',
                Rule::exists('sessioni_esame', 'id_sessione'),
            ],
            'id_insegnamento' => [
                'required',
                'integer',
                Rule::exists('insegnamenti', 'id_insegnamento'),
            ],
            'id_aula' => [
                'required',
                'integer',
                Rule::exists('aule', 'id_aula'),
            ],
            'data_appello' => ['required', 'date_format:Y-m-d'],
            'ora_inizio' => [
                'required',
                'date_format:H:i',
                Rule::in($this->timeSlots()),
            ],
            'ora_fine' => [
                'required',
                'date_format:H:i',
                Rule::in($this->timeSlots()),
            ],
        ];

        if ($utente->isAdmin()) {
            $regole['id_docente'] = [
                'required',
                'integer',
                Rule::exists('utenti', 'id_utente')
                    ->where(fn ($query) => $query
                        ->where('ruolo', 'docente')
                        ->where('attivo', true)),
            ];
        }

        if ($conDettagliEsame) {
            $regole['tipologia'] = [
                'required',
                Rule::in(self::TIPOLOGIE),
            ];

            $regole['note'] = [
                'nullable',
                'string',
                'max:300',
            ];
        }

        $dati = $request->validate(
            $regole,
            $this->messaggiValidazione()
        );

        $idDocente = $utente->isDocente()
            ? $utente->id_utente
            : (int) $dati['id_docente'];

        $sessione = SessioneEsame::findOrFail(
            (int) $dati['id_sessione']
        );

        $insegnamento = Insegnamento::query()
            ->with('corso')
            ->findOrFail((int) $dati['id_insegnamento']);

        $docente = Utente::query()
            ->where('ruolo', 'docente')
            ->findOrFail($idDocente);

        $aula = Aula::findOrFail((int) $dati['id_aula']);

        $this->controllaEntitaAttive(
            $insegnamento,
            $docente,
            $aula
        );

        $this->controllaAssociazione(
            $docente,
            $insegnamento
        );

        $this->controllaDataSessione(
            $sessione,
            $dati['data_appello']
        );

        $this->controllaOrari(
            $dati['ora_inizio'],
            $dati['ora_fine']
        );

        if ($utente->isDocente()) {
            $this->controllaPeriodoDocente($sessione);
        }

        $attributi = [
            'id_sessione' => $sessione->id_sessione,
            'id_insegnamento' =>
                $insegnamento->id_insegnamento,
            'id_docente' => $docente->id_utente,
            'id_aula' => $aula->id_aula,
            'data_appello' => $dati['data_appello'],
            'ora_inizio' =>
                $this->normalizzaOra($dati['ora_inizio']),
            'ora_fine' =>
                $this->normalizzaOra($dati['ora_fine']),
        ];

        if ($conDettagliEsame) {
            $note = trim((string) ($dati['note'] ?? ''));

            $attributi['tipologia'] = $dati['tipologia'];
            $attributi['note'] = $note === '' ? null : $note;
        }

        return [
            'attributi' => $attributi,
            'sessione' => $sessione,
            'insegnamento' => $insegnamento,
            'docente' => $docente,
            'aula' => $aula,
            'richiedente_admin' => $utente->isAdmin(),
        ];
    }

    public function verificaConflitti(
        array $datiRisolti,
        ?int $idAppelloDaEscludere = null
    ): array {
        $attributi = $datiRisolti['attributi'];
        $sessioneNuova = $datiRisolti['sessione'];
        $insegnamentoNuovo = $datiRisolti['insegnamento'];
        $richiedenteAdmin = (bool) (
            $datiRisolti['richiedente_admin'] ?? false
        );

        /*
         * Il controllo parte da tutti gli appelli della stessa data,
         * senza limitarsi alla sessione scelta. In questo modo vengono
         * rilevati anche conflitti tra sessioni differenti.
         */
        $queryData = Appello::query()
            ->with([
                'sessione',
                'insegnamento',
                'docente',
                'aula',
            ])
            ->whereDate(
                'data_appello',
                $attributi['data_appello']
            );

        if ($idAppelloDaEscludere !== null) {
            $queryData->where(
                'id_appello',
                '<>',
                $idAppelloDaEscludere
            );
        }

        $conflitti = [];

        /*
         * Stesso corso di studio e stesso anno:
         * la giornata è considerata occupata indipendentemente
         * dalla sovrapposizione degli orari.
         */
        $appelliAnno = (clone $queryData)
            ->whereHas(
                'insegnamento',
                fn ($query) => $query
                    ->where(
                        'id_corso',
                        $insegnamentoNuovo->id_corso
                    )
                    ->where(
                        'anno',
                        $insegnamentoNuovo->anno
                    )
            )
            ->orderBy('ora_inizio')
            ->get();

        foreach ($appelliAnno as $appello) {
            $messaggio = $richiedenteAdmin
                ? 'Conflitto di giornata con un esame dello stesso '
                    . 'corso di studio e anno: '
                    . $appello->insegnamento->nome
                    . ' ('
                    . $this->oraBreve($appello->ora_inizio)
                    . '-'
                    . $this->oraBreve($appello->ora_fine)
                    . ', sessione '
                    . $appello->sessione->nome
                    . ').'
                : 'Conflitto di giornata: esiste già un altro '
                    . 'appello dello stesso corso di studio e anno '
                    . 'nella data selezionata.';

            $conflitti[] = [
                'tipo' => 'corso_anno',
                'bloccante' =>
                    (bool) $sessioneNuova->blocca_conflitto_anno,
                'id_appello' => $richiedenteAdmin
                    ? $appello->id_appello
                    : null,
                'messaggio' => $messaggio,
            ];
        }

        /*
         * Stesso docente:
         * conflitto soltanto quando gli intervalli si sovrappongono.
         */
        $appelliDocente = (clone $queryData)
            ->where(
                'id_docente',
                $attributi['id_docente']
            )
            ->where(
                'ora_inizio',
                '<',
                $attributi['ora_fine']
            )
            ->where(
                'ora_fine',
                '>',
                $attributi['ora_inizio']
            )
            ->orderBy('ora_inizio')
            ->get();

        foreach ($appelliDocente as $appello) {
            $conflitti[] = [
                'tipo' => 'docente',
                'bloccante' =>
                    (bool) $sessioneNuova->blocca_conflitto_docente,
                'id_appello' => $appello->id_appello,
                'messaggio' =>
                    'Conflitto docente: il docente ha già '
                    . 'un appello di '
                    . $appello->insegnamento->nome
                    . ' ('
                    . $this->oraBreve($appello->ora_inizio)
                    . '-'
                    . $this->oraBreve($appello->ora_fine)
                    . ', sessione '
                    . $appello->sessione->nome
                    . ').',
            ];
        }

        /*
         * Stessa aula:
         * conflitto soltanto quando gli intervalli si sovrappongono.
         */
        $appelliAula = (clone $queryData)
            ->where(
                'id_aula',
                $attributi['id_aula']
            )
            ->where(
                'ora_inizio',
                '<',
                $attributi['ora_fine']
            )
            ->where(
                'ora_fine',
                '>',
                $attributi['ora_inizio']
            )
            ->orderBy('ora_inizio')
            ->get();

        foreach ($appelliAula as $appello) {
            $messaggio = $richiedenteAdmin
                ? 'Conflitto aula: l’aula è già occupata da '
                    . $appello->insegnamento->nome
                    . ' ('
                    . $this->oraBreve($appello->ora_inizio)
                    . '-'
                    . $this->oraBreve($appello->ora_fine)
                    . ', sessione '
                    . $appello->sessione->nome
                    . ').'
                : 'Conflitto aula: l’aula è già occupata nella '
                    . 'fascia oraria selezionata.';

            $conflitti[] = [
                'tipo' => 'aula',
                'bloccante' =>
                    (bool) $sessioneNuova->blocca_conflitto_aula,
                'id_appello' => $richiedenteAdmin
                    ? $appello->id_appello
                    : null,
                'messaggio' => $messaggio,
            ];
        }

        return $conflitti;
    }

    public function haConflittiBloccanti(array $conflitti): bool
    {
        foreach ($conflitti as $conflitto) {
            if (! empty($conflitto['bloccante'])) {
                return true;
            }
        }

        return false;
    }

    public function docentePuoOperare(
        SessioneEsame $sessione
    ): bool {
        $oggi = Carbon::today();

        return $sessione->stato === 'attiva'
            && $oggi->betweenIncluded(
                $sessione->inizio_inserimento,
                $sessione->fine_inserimento
            );
    }

    public function messaggioPeriodoDocente(
        SessioneEsame $sessione
    ): string {
        if ($sessione->stato !== 'attiva') {
            return 'La sessione selezionata non è attiva.';
        }

        $oggi = Carbon::today();

        if ($oggi->lessThan($sessione->inizio_inserimento)) {
            return 'Il periodo di inserimento per questa '
                . 'sessione non è ancora iniziato.';
        }

        if ($oggi->greaterThan($sessione->fine_inserimento)) {
            return 'Il periodo di inserimento per questa '
                . 'sessione è terminato.';
        }

        return '';
    }

    public function timeSlots(): array
    {
        $slots = [];

        for (
            $minuti = 8 * 60;
            $minuti <= 20 * 60;
            $minuti += 15
        ) {
            $ore = intdiv($minuti, 60);
            $resto = $minuti % 60;

            $slots[] = sprintf(
                '%02d:%02d',
                $ore,
                $resto
            );
        }

        return $slots;
    }

    private function controllaEntitaAttive(
        Insegnamento $insegnamento,
        Utente $docente,
        Aula $aula
    ): void {
        if (
            ! $insegnamento->attivo
            || ! $insegnamento->corso
            || ! $insegnamento->corso->attivo
        ) {
            throw ValidationException::withMessages([
                'id_insegnamento' =>
                    'L’insegnamento selezionato non è valido '
                    . 'o non è attivo.',
            ]);
        }

        if (! $docente->attivo) {
            throw ValidationException::withMessages([
                'id_docente' =>
                    'Il docente selezionato non è valido '
                    . 'o non è attivo.',
            ]);
        }

        if (! $aula->attiva) {
            throw ValidationException::withMessages([
                'id_aula' =>
                    'L’aula selezionata non è valida '
                    . 'o non è attiva.',
            ]);
        }
    }

    private function controllaAssociazione(
        Utente $docente,
        Insegnamento $insegnamento
    ): void {
        $associato = $docente->insegnamenti()
            ->where(
                'insegnamenti.id_insegnamento',
                $insegnamento->id_insegnamento
            )
            ->exists();

        if (! $associato) {
            throw ValidationException::withMessages([
                'id_insegnamento' =>
                    'Il docente selezionato non è associato '
                    . 'a questo insegnamento.',
            ]);
        }
    }

    private function controllaDataSessione(
        SessioneEsame $sessione,
        string $dataAppello
    ): void {
        $data = Carbon::createFromFormat(
            'Y-m-d',
            $dataAppello
        )->startOfDay();

        if (! $data->betweenIncluded(
            $sessione->data_inizio,
            $sessione->data_fine
        )) {
            throw ValidationException::withMessages([
                'data_appello' =>
                    'La data dell’appello deve essere compresa '
                    . 'nel periodo della sessione.',
            ]);
        }
    }

    private function controllaOrari(
        string $oraInizio,
        string $oraFine
    ): void {
        if ($oraFine <= $oraInizio) {
            throw ValidationException::withMessages([
                'ora_fine' =>
                    'L’orario di fine deve essere successivo '
                    . 'all’orario di inizio.',
            ]);
        }
    }

    private function controllaPeriodoDocente(
        SessioneEsame $sessione
    ): void {
        if ($this->docentePuoOperare($sessione)) {
            return;
        }

        throw ValidationException::withMessages([
            'id_sessione' =>
                $this->messaggioPeriodoDocente($sessione),
        ]);
    }

    private function normalizzaOra(string $ora): string
    {
        return strlen($ora) === 5
            ? $ora . ':00'
            : $ora;
    }

    private function oraBreve(?string $ora): string
    {
        return substr((string) $ora, 0, 5);
    }

    private function messaggiValidazione(): array
    {
        return [
            'id_sessione.required' =>
                'Seleziona una sessione.',
            'id_sessione.exists' =>
                'La sessione selezionata non esiste.',
            'id_insegnamento.required' =>
                'Seleziona un insegnamento.',
            'id_insegnamento.exists' =>
                'L’insegnamento selezionato non esiste.',
            'id_docente.required' =>
                'Seleziona un docente.',
            'id_docente.exists' =>
                'Il docente selezionato non è valido o non è attivo.',
            'id_aula.required' =>
                'Seleziona un’aula.',
            'id_aula.exists' =>
                'L’aula selezionata non esiste.',
            'data_appello.required' =>
                'Inserisci la data dell’appello.',
            'data_appello.date_format' =>
                'La data dell’appello non è valida.',
            'ora_inizio.required' =>
                'Seleziona l’ora di inizio.',
            'ora_inizio.date_format' =>
                'L’ora di inizio non è valida.',
            'ora_inizio.in' =>
                'L’ora di inizio deve rispettare gli intervalli '
                . 'di 15 minuti previsti dal sistema.',
            'ora_fine.required' =>
                'Seleziona l’ora di fine.',
            'ora_fine.date_format' =>
                'L’ora di fine non è valida.',
            'ora_fine.in' =>
                'L’ora di fine deve rispettare gli intervalli '
                . 'di 15 minuti previsti dal sistema.',
            'tipologia.required' =>
                'Seleziona la tipologia dell’esame.',
            'tipologia.in' =>
                'La tipologia selezionata non è valida.',
            'note.max' =>
                'Le note non possono superare 300 caratteri.',
        ];
    }
}
