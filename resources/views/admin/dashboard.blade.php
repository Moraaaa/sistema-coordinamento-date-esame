@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<main class="container">
    <h1>Dashboard amministratore</h1>
    <p class="subtitle">
        Benvenuto, {{ auth()->user()->nome }}.
    </p>

    <section class="stats-grid">
        <article class="stat-card">
            <span class="stat-value">{{ $totDocenti }}</span>
            <span class="stat-label">Docenti attivi</span>
        </article>

        <article class="stat-card">
            <span class="stat-value">{{ $totCorsi }}</span>
            <span class="stat-label">Corsi di studio</span>
        </article>

        <article class="stat-card">
            <span class="stat-value">{{ $totInsegnamenti }}</span>
            <span class="stat-label">Insegnamenti</span>
        </article>

        <article class="stat-card">
            <span class="stat-value">{{ $totAule }}</span>
            <span class="stat-label">Aule disponibili</span>
        </article>

        <article class="stat-card">
            <span class="stat-value">{{ $totSessioni }}</span>
            <span class="stat-label">Sessioni d’esame</span>
        </article>

        <article class="stat-card">
            <span class="stat-value">{{ $totAppelli }}</span>
            <span class="stat-label">Appelli inseriti</span>
        </article>

        <article class="stat-card {{ $sessioniDaCompletare > 0 ? 'stat-card-warning' : 'stat-card-success' }}">
            <span class="stat-value">{{ $sessioniDaCompletare }}</span>
            <span class="stat-label">Sessioni da completare</span>
        </article>
    </section>

    <section class="panel">
        <h2>Sessioni attive</h2>
        <p class="subtitle">
            Lo stato operativo distingue sessione visibile, periodo
            di inserimento e periodo effettivo degli esami.
        </p>

        @if ($sessioniAttive->isEmpty())
            <p>Non sono presenti sessioni attive.</p>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sessione</th>
                            <th>Stato operativo</th>
                            <th>Periodo esami</th>
                            <th>Periodo inserimento</th>
                            <th>Min. appelli/materia</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($sessioniAttive as $sessione)
                            @php
                                $stato = $statiSessioni[
                                    $sessione->id_sessione
                                ];
                            @endphp

                            <tr>
                                <td>{{ $sessione->nome }}</td>
                                <td>
                                    <span class="status-badge status-{{ $stato['class'] }}">
                                        {{ $stato['label'] }}
                                    </span>
                                    <br>
                                    <small>{{ $stato['descrizione'] }}</small>
                                </td>
                                <td>
                                    {{ $sessione->data_inizio->format('d/m/Y') }}
                                    -
                                    {{ $sessione->data_fine->format('d/m/Y') }}
                                </td>
                                <td>
                                    {{ $sessione->inizio_inserimento->format('d/m/Y') }}
                                    -
                                    {{ $sessione->fine_inserimento->format('d/m/Y') }}
                                </td>
                                <td>
                                    {{ $sessione->min_appelli_per_insegnamento }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="panel">
        <h2>Completamento sessioni</h2>
        <p class="subtitle">
            Riepilogo degli insegnamenti già completati e di quelli
            ancora sotto il minimo richiesto.
        </p>

        @if (empty($completamentoSessioni))
            <p>Non sono presenti sessioni attive da monitorare.</p>
        @else
            <div class="completion-list">
                @foreach ($completamentoSessioni as $riepilogo)
                    @php
                        $sessione = $riepilogo['sessione'];
                        $stato = $riepilogo['stato_operativo'];
                    @endphp

                    <article class="completion-item">
                        <div class="completion-header">
                            <div>
                                <h3>{{ $sessione->nome }}</h3>
                                <p>
                                    Minimo richiesto:
                                    <strong>
                                        {{ $sessione->min_appelli_per_insegnamento }}
                                    </strong>
                                    appelli per insegnamento
                                </p>
                            </div>

                            <span class="status-badge status-{{ $stato['class'] }}">
                                {{ $stato['label'] }}
                            </span>
                        </div>

                        <div
                            class="completion-progress"
                            aria-label="Completamento {{ $riepilogo['percentuale'] }}%"
                        >
                            <div
                                class="completion-progress-bar"
                                style="width: {{ $riepilogo['percentuale'] }}%;"
                            ></div>
                        </div>

                        <div class="completion-meta">
                            <span>
                                <strong>{{ $riepilogo['percentuale'] }}%</strong>
                                completata
                            </span>
                            <span>
                                {{ $riepilogo['insegnamenti_completi'] }}/{{ $riepilogo['totale_insegnamenti'] }}
                                insegnamenti completi
                            </span>
                            <span>
                                {{ $riepilogo['insegnamenti_incompleti'] }}
                                da completare
                            </span>
                            <span>
                                {{ $riepilogo['totale_appelli'] }}
                                appelli totali
                            </span>
                        </div>

                        <div class="completion-detail-grid">
                            <div class="completion-detail-box completion-detail-missing completion-detail-{{ $riepilogo['classe_criticita'] }}">
                                <h4>Da completare</h4>

                                @if (empty($riepilogo['incompleti']))
                                    <p class="completion-empty">
                                        Nessun insegnamento mancante.
                                    </p>
                                @else
                                    <ul class="completion-sublist">
                                        @foreach ($riepilogo['incompleti'] as $riga)
                                            <li>
                                                <strong>
                                                    {{ $riga['nome_insegnamento'] }}
                                                </strong>
                                                <span>
                                                    {{ $riga['nome_corso'] }},
                                                    {{ $riga['anno'] }}° anno —
                                                    {{ $riga['numero_appelli'] }}/{{ $riga['min_appelli'] }}
                                                    appelli, mancano
                                                    {{ $riga['appelli_mancanti'] }}.
                                                </span>

                                                @if ($riga['docenti_associati'] !== '')
                                                    <small>
                                                        Docenti:
                                                        {{ $riga['docenti_associati'] }}
                                                    </small>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <div class="completion-detail-box completion-detail-missing completion-detail-success">
                                <h4>Completati</h4>

                                @if (empty($riepilogo['completi']))
                                    <p class="completion-empty">
                                        Nessun insegnamento ancora completo.
                                    </p>
                                @else
                                    <ul class="completion-sublist">
                                        @foreach ($riepilogo['completi'] as $riga)
                                            <li>
                                                <strong>
                                                    {{ $riga['nome_insegnamento'] }}
                                                </strong>
                                                <span>
                                                    {{ $riga['nome_corso'] }},
                                                    {{ $riga['anno'] }}° anno —
                                                    {{ $riga['numero_appelli'] }}/{{ $riga['min_appelli'] }}
                                                    appelli.
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</main>
@endsection
