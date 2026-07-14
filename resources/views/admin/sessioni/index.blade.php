@extends('layouts.app')

@section('title', 'Gestione Sessioni d’Esame')

@section('content')
<main class="container">
    <h1>Gestione sessioni d’esame</h1>
    <p class="subtitle">
        Da questa pagina l’amministratore configura sessioni,
        periodo di inserimento e regole organizzative sui conflitti.
    </p>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Operazione non completata.</strong>
            <ul>
                @foreach ($errors->all() as $errore)
                    <li>{{ $errore }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="panel">
        <h2>Nuova sessione</h2>

        <form
            method="POST"
            action="{{ route('admin.sessioni.store') }}"
            class="form-grid"
        >
            @csrf
            <input type="hidden" name="_form" value="create">

            <div class="form-group">
                <label for="nome">Nome sessione *</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    required
                    maxlength="150"
                    placeholder="Es. Sessione Autunnale 2026"
                    value="{{ old('_form') === 'create' ? old('nome') : '' }}"
                >
            </div>

            <div class="form-group">
                <label for="stato">Stato *</label>
                <select id="stato" name="stato" required>
                    <option
                        value="programmata"
                        @selected(
                            old('_form') !== 'create'
                            || old('stato') === 'programmata'
                        )
                    >
                        Programmata
                    </option>
                    <option
                        value="attiva"
                        @selected(
                            old('_form') === 'create'
                            && old('stato') === 'attiva'
                        )
                    >
                        Attiva
                    </option>
                    <option
                        value="chiusa"
                        @selected(
                            old('_form') === 'create'
                            && old('stato') === 'chiusa'
                        )
                    >
                        Chiusa
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="min_appelli_per_insegnamento">
                    Minimo appelli per materia *
                </label>
                <input
                    type="number"
                    id="min_appelli_per_insegnamento"
                    name="min_appelli_per_insegnamento"
                    min="1"
                    max="5"
                    required
                    value="{{ old('_form') === 'create' ? old('min_appelli_per_insegnamento', 1) : 1 }}"
                >
            </div>

            <div class="form-group">
                <label for="data_inizio">
                    Data inizio sessione *
                </label>
                <input
                    type="date"
                    id="data_inizio"
                    name="data_inizio"
                    required
                    value="{{ old('_form') === 'create' ? old('data_inizio') : '' }}"
                >
            </div>

            <div class="form-group">
                <label for="data_fine">
                    Data fine sessione *
                </label>
                <input
                    type="date"
                    id="data_fine"
                    name="data_fine"
                    required
                    value="{{ old('_form') === 'create' ? old('data_fine') : '' }}"
                >
            </div>

            <div class="form-group">
                <label for="inizio_inserimento">
                    Inizio periodo inserimento *
                </label>
                <input
                    type="date"
                    id="inizio_inserimento"
                    name="inizio_inserimento"
                    required
                    value="{{ old('_form') === 'create' ? old('inizio_inserimento') : '' }}"
                >
            </div>

            <div class="form-group">
                <label for="fine_inserimento">
                    Fine periodo inserimento *
                </label>
                <input
                    type="date"
                    id="fine_inserimento"
                    name="fine_inserimento"
                    required
                    value="{{ old('_form') === 'create' ? old('fine_inserimento') : '' }}"
                >
                <small class="form-help">
                    Il periodo di inserimento deve chiudersi prima
                    dell’inizio della sessione d’esame.
                </small>
            </div>

            <div class="rules-box">
                <p class="rules-box-title">Regole sui conflitti</p>
                <p class="form-help">
                    Se una regola è selezionata, il conflitto blocca
                    l’operazione; altrimenti viene solo segnalato.
                </p>

                @include('partials.session-conflict-help')

                <div class="form-group checkbox-group">
                    <label>
                        <input
                            type="checkbox"
                            name="blocca_conflitto_anno"
                            value="1"
                            @checked(
                                old('_form') === 'create'
                                    ? old('blocca_conflitto_anno')
                                    : true
                            )
                        >
                        Blocca conflitti stesso corso/anno
                    </label>
                </div>

                <div class="form-group checkbox-group">
                    <label>
                        <input
                            type="checkbox"
                            name="blocca_conflitto_docente"
                            value="1"
                            @checked(
                                old('_form') === 'create'
                                    ? old('blocca_conflitto_docente')
                                    : true
                            )
                        >
                        Blocca conflitti stesso docente
                    </label>
                </div>

                <div class="form-group checkbox-group">
                    <label>
                        <input
                            type="checkbox"
                            name="blocca_conflitto_aula"
                            value="1"
                            @checked(
                                old('_form') === 'create'
                                    ? old('blocca_conflitto_aula')
                                    : true
                            )
                        >
                        Blocca conflitti stessa aula
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Aggiungi sessione
                </button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Elenco sessioni</h2>

        @if ($sessioni->isEmpty())
            <p>Non sono ancora presenti sessioni d’esame.</p>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Periodo esami</th>
                            <th>Periodo inserimento</th>
                            <th>Stato</th>
                            <th>Regole conflitti</th>
                            <th>Min. appelli/materia</th>
                            <th>Appelli</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($sessioni as $sessione)
                            @php
                                $formModifica =
                                    old('_form') ===
                                    'edit-' . $sessione->id_sessione;

                                $regole = [
                                    'Corso/anno' =>
                                        $sessione->blocca_conflitto_anno,
                                    'Docente' =>
                                        $sessione->blocca_conflitto_docente,
                                    'Aula' =>
                                        $sessione->blocca_conflitto_aula,
                                ];

                                $bloccanti = collect($regole)
                                    ->filter()
                                    ->keys();

                                $segnalati = collect($regole)
                                    ->reject()
                                    ->keys();
                            @endphp

                            <tr>
                                <td>{{ $sessione->nome }}</td>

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
                                    @if ($sessione->stato === 'attiva')
                                        <span class="badge badge-success">
                                            Attiva
                                        </span>
                                    @elseif ($sessione->stato === 'chiusa')
                                        <span class="badge badge-muted">
                                            Chiusa
                                        </span>
                                    @else
                                        <span class="badge badge-info">
                                            Programmata
                                        </span>
                                    @endif
                                </td>

                                <td class="rules-summary-cell">
                                    <div class="rules-summary">
                                        <div class="rules-summary-row">
                                            <span class="rules-summary-label">
                                                Bloccano
                                            </span>

                                            <div class="rule-tags">
                                                @forelse ($bloccanti as $regola)
                                                    <span class="rule-tag rule-tag-block">
                                                        {{ $regola }}
                                                    </span>
                                                @empty
                                                    <span class="rule-tag rule-tag-muted">
                                                        Nessuna
                                                    </span>
                                                @endforelse
                                            </div>
                                        </div>

                                        @if ($segnalati->isNotEmpty())
                                            <div class="rules-summary-row">
                                                <span class="rules-summary-label">
                                                    Segnalati
                                                </span>

                                                <div class="rule-tags">
                                                    @foreach ($segnalati as $regola)
                                                        <span class="rule-tag rule-tag-warn">
                                                            {{ $regola }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    {{ $sessione->min_appelli_per_insegnamento }}
                                </td>

                                <td>{{ $sessione->appelli_count }}</td>

                                <td class="actions-cell">
                                    <button
                                        type="button"
                                        class="btn btn-secondary btn-small"
                                        onclick="toggleEditForm({{ $sessione->id_sessione }})"
                                    >
                                        Modifica
                                    </button>

                                    @if ($sessione->stato !== 'attiva')
                                        <form
                                            method="POST"
                                            action="{{ route('admin.sessioni.status', $sessione->id_sessione) }}"
                                            class="inline-form"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <input
                                                type="hidden"
                                                name="nuovo_stato"
                                                value="attiva"
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-success btn-small"
                                            >
                                                Attiva
                                            </button>
                                        </form>
                                    @endif

                                    @if ($sessione->stato !== 'chiusa')
                                        <form
                                            method="POST"
                                            action="{{ route('admin.sessioni.status', $sessione->id_sessione) }}"
                                            class="inline-form"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <input
                                                type="hidden"
                                                name="nuovo_stato"
                                                value="chiusa"
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-small"
                                            >
                                                Chiudi
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>

                            <tr
                                id="edit-row-{{ $sessione->id_sessione }}"
                                class="edit-row {{ $formModifica ? '' : 'hidden' }}"
                            >
                                <td colspan="8">
                                    <form
                                        method="POST"
                                        action="{{ route('admin.sessioni.update', $sessione->id_sessione) }}"
                                        class="form-grid"
                                    >
                                        @csrf
                                        @method('PUT')
                                        <input
                                            type="hidden"
                                            name="_form"
                                            value="edit-{{ $sessione->id_sessione }}"
                                        >

                                        <div class="form-group">
                                            <label>Nome sessione *</label>
                                            <input
                                                type="text"
                                                name="nome"
                                                required
                                                maxlength="150"
                                                value="{{ $formModifica ? old('nome') : $sessione->nome }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>Stato *</label>
                                            @php
                                                $statoScelto =
                                                    $formModifica
                                                        ? old('stato')
                                                        : $sessione->stato;
                                            @endphp

                                            <select name="stato" required>
                                                <option
                                                    value="programmata"
                                                    @selected(
                                                        $statoScelto
                                                        === 'programmata'
                                                    )
                                                >
                                                    Programmata
                                                </option>
                                                <option
                                                    value="attiva"
                                                    @selected(
                                                        $statoScelto
                                                        === 'attiva'
                                                    )
                                                >
                                                    Attiva
                                                </option>
                                                <option
                                                    value="chiusa"
                                                    @selected(
                                                        $statoScelto
                                                        === 'chiusa'
                                                    )
                                                >
                                                    Chiusa
                                                </option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                Minimo appelli per materia *
                                            </label>
                                            <input
                                                type="number"
                                                name="min_appelli_per_insegnamento"
                                                min="1"
                                                max="5"
                                                required
                                                value="{{ $formModifica ? old('min_appelli_per_insegnamento') : $sessione->min_appelli_per_insegnamento }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                Data inizio sessione *
                                            </label>
                                            <input
                                                type="date"
                                                name="data_inizio"
                                                required
                                                value="{{ $formModifica ? old('data_inizio') : $sessione->data_inizio->format('Y-m-d') }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                Data fine sessione *
                                            </label>
                                            <input
                                                type="date"
                                                name="data_fine"
                                                required
                                                value="{{ $formModifica ? old('data_fine') : $sessione->data_fine->format('Y-m-d') }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                Inizio periodo inserimento *
                                            </label>
                                            <input
                                                type="date"
                                                name="inizio_inserimento"
                                                required
                                                value="{{ $formModifica ? old('inizio_inserimento') : $sessione->inizio_inserimento->format('Y-m-d') }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                Fine periodo inserimento *
                                            </label>
                                            <input
                                                type="date"
                                                name="fine_inserimento"
                                                required
                                                value="{{ $formModifica ? old('fine_inserimento') : $sessione->fine_inserimento->format('Y-m-d') }}"
                                            >
                                            <small class="form-help">
                                                Deve terminare prima
                                                dell’inizio degli esami.
                                            </small>
                                        </div>

                                        <div class="rules-box">
                                            <p class="rules-box-title">
                                                Regole sui conflitti
                                            </p>
                                            <p class="form-help">
                                                Se una regola è selezionata,
                                                il conflitto blocca
                                                l’operazione; altrimenti
                                                viene solo segnalato.
                                            </p>

                                            @include('partials.session-conflict-help')

                                            <div class="form-group checkbox-group">
                                                <label>
                                                    <input
                                                        type="checkbox"
                                                        name="blocca_conflitto_anno"
                                                        value="1"
                                                        @checked(
                                                            $formModifica
                                                                ? old('blocca_conflitto_anno')
                                                                : $sessione->blocca_conflitto_anno
                                                        )
                                                    >
                                                    Blocca conflitti stesso
                                                    corso/anno
                                                </label>
                                            </div>

                                            <div class="form-group checkbox-group">
                                                <label>
                                                    <input
                                                        type="checkbox"
                                                        name="blocca_conflitto_docente"
                                                        value="1"
                                                        @checked(
                                                            $formModifica
                                                                ? old('blocca_conflitto_docente')
                                                                : $sessione->blocca_conflitto_docente
                                                        )
                                                    >
                                                    Blocca conflitti stesso
                                                    docente
                                                </label>
                                            </div>

                                            <div class="form-group checkbox-group">
                                                <label>
                                                    <input
                                                        type="checkbox"
                                                        name="blocca_conflitto_aula"
                                                        value="1"
                                                        @checked(
                                                            $formModifica
                                                                ? old('blocca_conflitto_aula')
                                                                : $sessione->blocca_conflitto_aula
                                                        )
                                                    >
                                                    Blocca conflitti stessa
                                                    aula
                                                </label>
                                            </div>
                                        </div>

                                        <div class="form-actions">
                                            <button
                                                type="submit"
                                                class="btn btn-primary"
                                            >
                                                Salva modifiche
                                            </button>

                                            <button
                                                type="button"
                                                class="btn btn-secondary"
                                                onclick="toggleEditForm({{ $sessione->id_sessione }})"
                                            >
                                                Annulla
                                            </button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</main>

<script>
function toggleEditForm(id) {
    const row = document.getElementById('edit-row-' + id);

    if (row) {
        row.classList.toggle('hidden');
    }
}
</script>
@endsection
