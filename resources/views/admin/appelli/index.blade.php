@extends('layouts.app')

@section('title', 'Gestione Appelli')

@section('content')
<main class="container">
    <h1>Gestione appelli</h1>
    <p class="subtitle">
        L’amministratore può inserire, modificare ed eliminare
        qualsiasi appello. Il sistema controlla automaticamente
        sovrapposizioni di corso/anno, docente e aula.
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

    @include('partials.conflict-warnings')

    <section class="panel">
        <h2>Nuovo appello</h2>

        @if ($sessioni->isEmpty())
            <p>Non sono presenti sessioni.</p>
        @elseif ($docenti->isEmpty())
            <p>Non sono presenti docenti attivi.</p>
        @elseif ($insegnamenti->isEmpty())
            <p>Non sono presenti insegnamenti attivi.</p>
        @elseif ($aule->isEmpty())
            <p>Non sono presenti aule attive.</p>
        @else
            <form
                method="POST"
                action="{{ route('admin.appelli.store') }}"
                class="form-grid js-appello-form"
                id="form-nuovo-appello"
                data-conflict-url="{{ route('appelli.conflitti') }}"
                data-role="admin"
            >
                @csrf
                <input type="hidden" name="_form" value="create">

                <div class="form-group">
                    <label for="id_sessione">Sessione *</label>
                    <select id="id_sessione" name="id_sessione" required>
                        <option value="">Seleziona sessione</option>

                        @foreach ($sessioni as $sessione)
                            <option
                                value="{{ $sessione->id_sessione }}"
                                data-start="{{ $sessione->data_inizio->format('Y-m-d') }}"
                                data-end="{{ $sessione->data_fine->format('Y-m-d') }}"
                                @selected(
                                    old('_form') === 'create'
                                    && (int) old('id_sessione')
                                        === $sessione->id_sessione
                                )
                            >
                                {{ $sessione->nome }}
                                — {{ $sessione->stato }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_docente">Docente *</label>
                    <select id="id_docente" name="id_docente" required>
                        <option value="">Seleziona docente</option>

                        @foreach ($docenti as $docente)
                            <option
                                value="{{ $docente->id_utente }}"
                                @selected(
                                    old('_form') === 'create'
                                    && (int) old('id_docente')
                                        === $docente->id_utente
                                )
                            >
                                {{ $docente->cognome }}
                                {{ $docente->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_insegnamento">Insegnamento *</label>
                    <select
                        id="id_insegnamento"
                        name="id_insegnamento"
                        required
                    >
                        <option value="">Seleziona insegnamento</option>

                        @foreach ($insegnamenti as $insegnamento)
                            <option
                                value="{{ $insegnamento->id_insegnamento }}"
                                @selected(
                                    old('_form') === 'create'
                                    && (int) old('id_insegnamento')
                                        === $insegnamento->id_insegnamento
                                )
                            >
                                {{ $insegnamento->nome }}
                                — {{ $insegnamento->corso->nome }}
                                — {{ $insegnamento->anno }}° anno
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tipologia">Tipologia *</label>
                    <select id="tipologia" name="tipologia" required>
                        @foreach ($tipologie as $tipologia)
                            <option
                                value="{{ $tipologia }}"
                                @selected(
                                    old('_form') === 'create'
                                    && old('tipologia', 'Scritto')
                                        === $tipologia
                                )
                            >
                                {{ $tipologia }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_aula">Aula *</label>
                    <select id="id_aula" name="id_aula" required>
                        <option value="">Seleziona aula</option>

                        @foreach ($aule as $aula)
                            <option
                                value="{{ $aula->id_aula }}"
                                @selected(
                                    old('_form') === 'create'
                                    && (int) old('id_aula')
                                        === $aula->id_aula
                                )
                            >
                                {{ $aula->nome }}
                                — {{ $aula->edificio }}
                                — capienza {{ $aula->capienza }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="data_appello">Data appello *</label>
                    <input
                        type="date"
                        id="data_appello"
                        name="data_appello"
                        required
                        value="{{ old('_form') === 'create' ? old('data_appello') : '' }}"
                    >
                </div>

                <div class="form-group">
                    <label for="ora_inizio">Ora inizio *</label>
                    <select id="ora_inizio" name="ora_inizio" required>
                        <option value="">Seleziona orario</option>

                        @foreach ($timeSlots as $slot)
                            <option
                                value="{{ $slot }}"
                                @selected(
                                    old('_form') === 'create'
                                    && old('ora_inizio') === $slot
                                )
                            >
                                {{ $slot }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="ora_fine">Ora fine *</label>
                    <select id="ora_fine" name="ora_fine" required>
                        <option value="">Seleziona orario</option>

                        @foreach ($timeSlots as $slot)
                            <option
                                value="{{ $slot }}"
                                @selected(
                                    old('_form') === 'create'
                                    && old('ora_fine') === $slot
                                )
                            >
                                {{ $slot }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="note">Note</label>
                    <textarea
                        id="note"
                        name="note"
                        rows="3"
                        maxlength="300"
                        class="textarea-limited js-limited-textarea"
                        data-maxlength="300"
                    >{{ old('_form') === 'create' ? old('note') : '' }}</textarea>
                    <small class="char-counter">0 / 300 caratteri</small>
                </div>

                <div class="form-actions form-actions-full">
                    <div
                        class="conflict-feedback conflict-neutral js-conflict-feedback"
                    >
                        Compila sessione, docente, insegnamento,
                        aula, data e orari per verificare i conflitti.
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Aggiungi appello
                    </button>
                </div>
            </form>
        @endif
    </section>

    <section class="panel" id="elenco-appelli">
        <h2>Elenco appelli</h2>

        <form
            method="GET"
            action="{{ route('admin.appelli.index') }}#elenco-appelli"
            class="filter-panel appelli-filter-form"
        >
            <div class="filter-grid filter-grid-appelli">
                <div class="form-group">
                    <label for="filtro_sessione">Sessione</label>
                    <select id="filtro_sessione" name="filtro_sessione">
                        <option value="">Tutte</option>
                        @foreach ($sessioni as $sessione)
                            <option
                                value="{{ $sessione->id_sessione }}"
                                @selected(
                                    $filtroSessione
                                    === $sessione->id_sessione
                                )
                            >
                                {{ $sessione->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="filtro_docente">Docente</label>
                    <select id="filtro_docente" name="filtro_docente">
                        <option value="">Tutti</option>
                        @foreach ($docenti as $docente)
                            <option
                                value="{{ $docente->id_utente }}"
                                @selected(
                                    $filtroDocente
                                    === $docente->id_utente
                                )
                            >
                                {{ $docente->cognome }}
                                {{ $docente->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="filtro_insegnamento">Insegnamento</label>
                    <select
                        id="filtro_insegnamento"
                        name="filtro_insegnamento"
                    >
                        <option value="">Tutti</option>
                        @foreach ($insegnamenti as $insegnamento)
                            <option
                                value="{{ $insegnamento->id_insegnamento }}"
                                @selected(
                                    $filtroInsegnamento
                                    === $insegnamento->id_insegnamento
                                )
                            >
                                {{ $insegnamento->nome }}
                                — {{ $insegnamento->corso->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="filtro_tipologia">Tipo</label>
                    <select
                        id="filtro_tipologia"
                        name="filtro_tipologia"
                    >
                        <option value="">Tutti</option>
                        @foreach ($tipologie as $tipologia)
                            <option
                                value="{{ $tipologia }}"
                                @selected(
                                    $filtroTipologia === $tipologia
                                )
                            >
                                {{ $tipologia }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="filtro_data">Data</label>
                    <input
                        type="date"
                        id="filtro_data"
                        name="filtro_data"
                        value="{{ $filtroData }}"
                    >
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        Filtra
                    </button>

                    @if ($filtriAttivi)
                        <a
                            href="{{ route('admin.appelli.index') }}#elenco-appelli"
                            class="btn btn-secondary"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </div>

            <div class="filter-summary">
                {{ $appelli->count() }}
                appelli trovati{{ $filtriAttivi
                    ? ' con i filtri selezionati'
                    : '' }}.
            </div>
        </form>

        @if ($appelli->isEmpty())
            <p>
                {{ $filtriAttivi
                    ? 'Nessun appello trovato con i filtri selezionati.'
                    : 'Non sono ancora presenti appelli.' }}
            </p>
        @else
            <div class="table-wrapper table-wrapper-fit">
                <table class="table table-fixed table-appelli">
                    <thead>
                        <tr>
                            <th class="date-cell">Data</th>
                            <th class="time-cell">Ora</th>
                            <th class="type-cell">Tipo</th>
                            <th>Insegnamento</th>
                            <th>Corso</th>
                            <th>Docente</th>
                            <th>Aula</th>
                            <th>Sessione</th>
                            <th class="notes-cell">Note</th>
                            <th class="actions-cell">Azioni</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($appelli as $appello)
                            @php
                                $formModifica =
                                    old('_form') ===
                                    'edit-' . $appello->id_appello;
                            @endphp

                            <tr>
                                <td class="date-cell">
                                    {{ $appello->data_appello->format('d/m/Y') }}
                                </td>
                                <td class="time-cell">
                                    <span class="time-line">
                                        {{ substr($appello->ora_inizio, 0, 5) }}
                                    </span>
                                    <span class="time-line">
                                        - {{ substr($appello->ora_fine, 0, 5) }}
                                    </span>
                                </td>
                                <td class="type-cell">
                                    <span class="badge badge-info type-badge">
                                        {{ $appello->tipologia }}
                                    </span>
                                </td>
                                <td>
                                    {{ $appello->insegnamento->nome }}
                                    <br>
                                    <small>
                                        {{ $appello->insegnamento->anno }}°
                                        anno,
                                        {{ $appello->insegnamento->semestre }}°
                                        semestre
                                    </small>
                                </td>
                                <td>
                                    {{ $appello->insegnamento->corso->nome }}
                                </td>
                                <td>
                                    {{ $appello->docente->cognome }}
                                    {{ $appello->docente->nome }}
                                </td>
                                <td>
                                    {{ $appello->aula->nome }}
                                    <br>
                                    <small>{{ $appello->aula->edificio }}</small>
                                </td>
                                <td>
                                    {{ $appello->sessione->nome }}
                                    <br>
                                    <small>{{ $appello->sessione->stato }}</small>
                                </td>
                                <td class="notes-cell">{{ $appello->note }}</td>
                                <td class="actions-cell">
                                    <button
                                        type="button"
                                        class="btn btn-secondary btn-small"
                                        data-edit-target="edit-row-{{ $appello->id_appello }}"
                                    >
                                        Modifica
                                    </button>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.appelli.destroy', $appello->id_appello) }}"
                                        class="inline-form js-confirm-delete"
                                        data-confirm="Vuoi eliminare questo appello?"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-small"
                                        >
                                            Elimina
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <tr
                                id="edit-row-{{ $appello->id_appello }}"
                                class="edit-row {{ $formModifica ? '' : 'hidden' }}"
                            >
                                <td colspan="10">
                                    <form
                                        method="POST"
                                        action="{{ route('admin.appelli.update', $appello->id_appello) }}"
                                        class="form-grid js-appello-form"
                                        data-conflict-url="{{ route('appelli.conflitti') }}"
                                        data-role="admin"
                                        data-appello-id="{{ $appello->id_appello }}"
                                    >
                                        @csrf
                                        @method('PUT')
                                        <input
                                            type="hidden"
                                            name="_form"
                                            value="edit-{{ $appello->id_appello }}"
                                        >

                                        <div class="form-group">
                                            <label>Sessione *</label>
                                            <select name="id_sessione" required>
                                                @foreach ($sessioni as $sessione)
                                                    @php
                                                        $sessioneScelta =
                                                            $formModifica
                                                                ? (int) old('id_sessione')
                                                                : $appello->id_sessione;
                                                    @endphp
                                                    <option
                                                        value="{{ $sessione->id_sessione }}"
                                                        data-start="{{ $sessione->data_inizio->format('Y-m-d') }}"
                                                        data-end="{{ $sessione->data_fine->format('Y-m-d') }}"
                                                        @selected(
                                                            $sessioneScelta
                                                            === $sessione->id_sessione
                                                        )
                                                    >
                                                        {{ $sessione->nome }}
                                                        — {{ $sessione->stato }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Docente *</label>
                                            <select name="id_docente" required>
                                                <option value="">
                                                    Seleziona docente
                                                </option>
                                                @foreach ($docenti as $docente)
                                                    @php
                                                        $docenteScelto =
                                                            $formModifica
                                                                ? (int) old('id_docente')
                                                                : $appello->id_docente;
                                                    @endphp
                                                    <option
                                                        value="{{ $docente->id_utente }}"
                                                        @selected(
                                                            $docenteScelto
                                                            === $docente->id_utente
                                                        )
                                                    >
                                                        {{ $docente->cognome }}
                                                        {{ $docente->nome }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Insegnamento *</label>
                                            <select
                                                name="id_insegnamento"
                                                required
                                            >
                                                <option value="">
                                                    Seleziona insegnamento
                                                </option>
                                                @foreach ($insegnamenti as $insegnamento)
                                                    @php
                                                        $insegnamentoScelto =
                                                            $formModifica
                                                                ? (int) old('id_insegnamento')
                                                                : $appello->id_insegnamento;
                                                    @endphp
                                                    <option
                                                        value="{{ $insegnamento->id_insegnamento }}"
                                                        @selected(
                                                            $insegnamentoScelto
                                                            === $insegnamento->id_insegnamento
                                                        )
                                                    >
                                                        {{ $insegnamento->nome }}
                                                        —
                                                        {{ $insegnamento->corso->nome }}
                                                        —
                                                        {{ $insegnamento->anno }}°
                                                        anno
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Tipologia *</label>
                                            @php
                                                $tipologiaScelta =
                                                    $formModifica
                                                        ? old('tipologia')
                                                        : $appello->tipologia;
                                            @endphp
                                            <select name="tipologia" required>
                                                @foreach ($tipologie as $tipologia)
                                                    <option
                                                        value="{{ $tipologia }}"
                                                        @selected(
                                                            $tipologiaScelta
                                                            === $tipologia
                                                        )
                                                    >
                                                        {{ $tipologia }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Aula *</label>
                                            <select name="id_aula" required>
                                                @foreach ($aule as $aula)
                                                    @php
                                                        $aulaScelta =
                                                            $formModifica
                                                                ? (int) old('id_aula')
                                                                : $appello->id_aula;
                                                    @endphp
                                                    <option
                                                        value="{{ $aula->id_aula }}"
                                                        @selected(
                                                            $aulaScelta
                                                            === $aula->id_aula
                                                        )
                                                    >
                                                        {{ $aula->nome }}
                                                        — {{ $aula->edificio }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Data appello *</label>
                                            <input
                                                type="date"
                                                name="data_appello"
                                                required
                                                value="{{ $formModifica ? old('data_appello') : $appello->data_appello->format('Y-m-d') }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>Ora inizio *</label>
                                            @php
                                                $oraInizioScelta =
                                                    $formModifica
                                                        ? old('ora_inizio')
                                                        : substr(
                                                            $appello->ora_inizio,
                                                            0,
                                                            5
                                                        );
                                            @endphp
                                            <select name="ora_inizio" required>
                                                @foreach ($timeSlots as $slot)
                                                    <option
                                                        value="{{ $slot }}"
                                                        @selected(
                                                            $oraInizioScelta
                                                            === $slot
                                                        )
                                                    >
                                                        {{ $slot }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Ora fine *</label>
                                            @php
                                                $oraFineScelta =
                                                    $formModifica
                                                        ? old('ora_fine')
                                                        : substr(
                                                            $appello->ora_fine,
                                                            0,
                                                            5
                                                        );
                                            @endphp
                                            <select name="ora_fine" required>
                                                @foreach ($timeSlots as $slot)
                                                    <option
                                                        value="{{ $slot }}"
                                                        @selected(
                                                            $oraFineScelta
                                                            === $slot
                                                        )
                                                    >
                                                        {{ $slot }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Note</label>
                                            <textarea
                                                name="note"
                                                rows="3"
                                                maxlength="300"
                                                class="textarea-limited js-limited-textarea"
                                                data-maxlength="300"
                                            >{{ $formModifica ? old('note') : $appello->note }}</textarea>
                                            <small class="char-counter">
                                                0 / 300 caratteri
                                            </small>
                                        </div>

                                        <div class="form-actions form-actions-full">
                                            <div
                                                class="conflict-feedback conflict-neutral js-conflict-feedback"
                                            >
                                                Modifica i dati per
                                                verificare i conflitti.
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
                                                data-edit-target="edit-row-{{ $appello->id_appello }}"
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

<script
    id="appelli-associazioni-data"
    type="application/json"
>@json($associazioni)</script>
@endsection

@push('scripts')
<script src="{{ asset('js/appelli.js') }}"></script>
@endpush
