@extends('layouts.app')

@section('title', 'Importazione Excel')

@section('content')
<main class="container">
    <h1>Importazione iniziale da Excel</h1>
    <p class="subtitle">
        Importa corsi di studio, docenti, insegnamenti e associazioni
        utilizzando il modello ufficiale del progetto.
    </p>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Importazione non completata.</strong>

            <ul class="import-errors-list">
                @foreach ($errors->all() as $errore)
                    <li>{{ $errore }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('import_result'))
        @php
            $risultato = session('import_result');

            $etichette = [
                'corsi' => 'Corsi di studio',
                'docenti' => 'Docenti',
                'insegnamenti' => 'Insegnamenti',
                'associazioni' => 'Associazioni',
            ];
        @endphp

        <section class="panel">
            <h2>Risultato dell’importazione</h2>

            <div class="table-wrapper">
                <table class="table import-result-table">
                    <thead>
                        <tr>
                            <th>Sezione</th>
                            <th>Creati</th>
                            <th>Aggiornati</th>
                            <th>Già invariati</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($etichette as $chiave => $etichetta)
                            <tr>
                                <td>{{ $etichetta }}</td>
                                <td>
                                    {{ $risultato[$chiave]['creati'] }}
                                </td>
                                <td>
                                    {{ $risultato[$chiave]['aggiornati'] }}
                                </td>
                                <td>
                                    {{ $risultato[$chiave]['invariati'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <section class="panel">
        <div class="panel-header-inline">
            <div>
                <h2>1. Scarica il modello</h2>
                <p class="subtitle">
                    Non modificare i nomi dei fogli o delle colonne.
                </p>
            </div>

            <a
                href="{{ route('admin.importazione.modello') }}"
                class="btn btn-secondary"
            >
                Scarica modello Excel
            </a>
        </div>

        <div class="import-sheet-grid">
            <article class="import-sheet-card">
                <h3>Corsi</h3>
                <p>
                    Nome, descrizione e stato del corso di studio.
                </p>
            </article>

            <article class="import-sheet-card">
                <h3>Docenti</h3>
                <p>
                    Nome, cognome, email, password iniziale e stato.
                </p>
            </article>

            <article class="import-sheet-card">
                <h3>Insegnamenti</h3>
                <p>
                    Corso, nome, anno, semestre, CFU e stato.
                </p>
            </article>

            <article class="import-sheet-card">
                <h3>Associazioni</h3>
                <p>
                    Collegamento tra email del docente
                    e insegnamento.
                </p>
            </article>
        </div>
    </section>

    <section class="panel">
        <h2>2. Carica il file compilato</h2>

        <form
            method="POST"
            action="{{ route('admin.importazione.import') }}"
            enctype="multipart/form-data"
            class="form-grid"
        >
            @csrf

            <div class="form-group">
                <label for="file_excel">
                    File Excel .xlsx *
                </label>

                <input
                    type="file"
                    id="file_excel"
                    name="file_excel"
                    accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                    required
                >

                <small class="form-help">
                    Dimensione massima: 5 MB.
                </small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Avvia importazione
                </button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Regole dell’importazione</h2>

        <div class="import-rules">
            <p>
                <strong>Ordine automatico:</strong>
                corsi, docenti, insegnamenti e infine associazioni.
            </p>

            <p>
                <strong>Aggiornamento:</strong>
                i dati già presenti vengono aggiornati,
                non duplicati.
            </p>

            <p>
                <strong>Password:</strong>
                è obbligatoria solo per i docenti nuovi.
                Lasciandola vuota per un docente esistente,
                la password attuale rimane invariata.
            </p>

            <p>
                <strong>Operazione atomica:</strong>
                se una sola riga contiene un errore,
                l’intero file viene rifiutato e il database
                non viene modificato.
            </p>
        </div>
    </section>
</main>
@endsection
