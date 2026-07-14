@extends('layouts.app')

@section('title', 'I miei Appelli')

@section('content')
<main class="container">
    <h1>I miei appelli</h1>
    <p class="subtitle">
        Puoi inserire, modificare ed eliminare gli appelli dei tuoi
        insegnamenti soltanto durante il periodo di inserimento
        configurato dall’amministratore.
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
            <p>Non sono presenti sessioni attive.</p>
        @elseif ($insegnamenti->isEmpty())
            <p>Non hai insegnamenti attivi assegnati.</p>
        @elseif ($aule->isEmpty())
            <p>Non sono presenti aule attive.</p>
        @else
            <form
                method="POST"
                action="{{ route('docente.appelli.store') }}"
                class="form-grid js-appello-form"
                id="form-nuovo-appello"
                data-conflict-url="{{ route('appelli.conflitti') }}"
                data-role="docente"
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
                                — inserimento
                                {{ $sessione->inizio_inserimento->format('d/m/Y') }}
                                -
                                {{ $sessione->fine_inserimento->format('d/m/Y') }}
                                {{ $sessioniOperabili[$sessione->id_sessione]
                                    ? ''
                                    : ' (non operabile oggi)' }}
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
                        Compila sessione, insegnamento, aula,
                        data e orari per verificare i conflitti.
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

    <section class="panel">
        <h2>Elenco dei miei appelli</h2>

        @if ($appelli->isEmpty())
            <p>Non hai ancora inserito appelli.</p>
        @else
            <div class="table-wrapper table-wrapper-fit">
                <table
                    class="table table-fixed table-appelli table-appelli-docente"
                >
                    <thead>
                        <tr>
                            <th class="date-cell">Data</th>
                            <th class="time-cell">Ora</th>
                            <th class="type-cell">Tipo</th>
                            <th>Insegnamento</th>
                            <th>Corso</th>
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

                                $operabile =
                                    $operabilita[$appello->id_appello];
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
                                    @if ($operabile)
                                        <button
                                            type="button"
                                            class="btn btn-secondary btn-small"
                                            data-edit-target="edit-row-{{ $appello->id_appello }}"
                                        >
                                            Modifica
                                        </button>

                                        <form
                                            method="POST"
                                            action="{{ route('docente.appelli.destroy', $appello->id_appello) }}"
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
                                    @else
                                        <span class="badge badge-muted">
                                            Periodo chiuso
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            @if ($operabile)
                                <tr
                                    id="edit-row-{{ $appello->id_appello }}"
                                    class="edit-row {{ $formModifica ? '' : 'hidden' }}"
                                >
                                    <td colspan="9">
                                        <form
                                            method="POST"
                                            action="{{ route('docente.appelli.update', $appello->id_appello) }}"
                                            class="form-grid js-appello-form"
                                            data-conflict-url="{{ route('appelli.conflitti') }}"
                                            data-role="docente"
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
                                                <select
                                                    name="id_sessione"
                                                    required
                                                >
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
                                                <select
                                                    name="tipologia"
                                                    required
                                                >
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
                                                <select
                                                    name="id_aula"
                                                    required
                                                >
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
                                                <select
                                                    name="ora_inizio"
                                                    required
                                                >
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
                                                <select
                                                    name="ora_fine"
                                                    required
                                                >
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
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/appelli.js') }}"></script>
@endpush
