@extends('layouts.app')

@section('title', 'Dashboard Docente')

@section('content')
<main class="container">
    <h1>Dashboard docente</h1>
    <p class="subtitle">
        Benvenuto, {{ auth()->user()->nome }}.
    </p>

    <section class="stats-grid stats-grid-docente">
        <article class="stat-card">
            <span class="stat-value">{{ $totInsegnamenti }}</span>
            <span class="stat-label">Insegnamenti assegnati</span>
        </article>

        <article class="stat-card">
            <span class="stat-value">{{ $totAppelli }}</span>
            <span class="stat-label">I miei appelli</span>
        </article>

        <article class="stat-card">
            <span class="stat-value">{{ $totSessioniAttive }}</span>
            <span class="stat-label">Sessioni attive</span>
        </article>

        <article class="stat-card {{ $totAvvisiScaduti > 0 ? 'stat-card-danger' : ($totAvvisi > 0 ? 'stat-card-warning' : 'stat-card-success') }}">
            <span class="stat-value">{{ $totAvvisi }}</span>
            <span class="stat-label">Avvisi appelli</span>
        </article>
    </section>

    <section class="panel dashboard-alerts-panel">
        <div class="panel-header-inline">
            <div>
                <h2>Avvisi appelli</h2>
                <p class="subtitle">
                    Controllo automatico sugli appelli mancanti nelle
                    sessioni attive.
                </p>
            </div>

            <a
                class="btn btn-secondary"
                href="{{ route('docente.appelli.index') }}"
            >
                Gestisci appelli
            </a>
        </div>

        @if (empty($avvisiAppelli))
            <div class="alert alert-success">
                <strong>Tutto in ordine.</strong>
                Non risultano appelli mancanti per le sessioni attive
                il cui periodo di inserimento è già iniziato.
            </div>
        @else
            <div class="dashboard-alert-list">
                @foreach ($avvisiAppelli as $avviso)
                    @php
                        $scaduto =
                            $avviso['stato_periodo'] === 'scaduto';
                        $mancanti = $avviso['appelli_mancanti'];
                    @endphp

                    <article class="dashboard-alert-card {{ $scaduto ? 'dashboard-alert-card-danger' : 'dashboard-alert-card-warning' }}">
                        <div class="dashboard-alert-main">
                            <div class="dashboard-alert-title-row">
                                <h3>
                                    {{ $avviso['nome_insegnamento'] }}
                                </h3>

                                <span class="badge {{ $scaduto ? 'badge-danger' : 'badge-warning' }}">
                                    {{ $scaduto ? 'Scaduto' : 'Da completare' }}
                                </span>
                            </div>

                            <p class="dashboard-alert-meta">
                                {{ $avviso['nome_corso'] }} —
                                {{ $avviso['anno'] }}° anno,
                                {{ $avviso['semestre'] }}° semestre
                            </p>

                            <p>
                                Sessione:
                                <strong>
                                    {{ $avviso['nome_sessione'] }}
                                </strong>
                            </p>

                            <p>
                                Appelli inseriti:
                                <strong>
                                    {{ $avviso['appelli_inseriti'] }}/{{ $avviso['appelli_richiesti'] }}
                                </strong>
                                — mancano
                                <strong>{{ $mancanti }}</strong>
                                {{ $mancanti === 1 ? 'appello' : 'appelli' }}.
                            </p>

                            <p class="dashboard-alert-deadline">
                                Periodo inserimento:
                                {{ $avviso['inizio_inserimento']->format('d/m/Y') }}
                                -
                                {{ $avviso['fine_inserimento']->format('d/m/Y') }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</main>
@endsection
