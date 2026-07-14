@extends('layouts.app')

@section('title', 'Gestione Aule')

@section('content')
<main class="container">
    <h1>Gestione aule</h1>
    <p class="subtitle">
        Da questa pagina l’amministratore può creare, modificare
        e disattivare le aule.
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
        <h2>Nuova aula</h2>

        <form
            method="POST"
            action="{{ route('admin.aule.store') }}"
            class="form-grid"
        >
            @csrf
            <input type="hidden" name="_form" value="create">

            <div class="form-group">
                <label for="nome">Nome aula *</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    required
                    maxlength="100"
                    value="{{ old('_form') === 'create' ? old('nome') : '' }}"
                >
            </div>

            <div class="form-group">
                <label for="edificio">Edificio</label>
                <input
                    type="text"
                    id="edificio"
                    name="edificio"
                    maxlength="100"
                    value="{{ old('_form') === 'create' ? old('edificio') : '' }}"
                >
            </div>

            <div class="form-group">
                <label for="capienza">Capienza *</label>
                <input
                    type="number"
                    id="capienza"
                    name="capienza"
                    min="1"
                    required
                    value="{{ old('_form') === 'create' ? old('capienza') : '' }}"
                >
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

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Aggiungi aula
                </button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Elenco aule</h2>

        @if ($aule->isEmpty())
            <p>Non sono ancora presenti aule.</p>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Edificio</th>
                            <th>Capienza</th>
                            <th>Note</th>
                            <th>Appelli collegati</th>
                            <th>Stato</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($aule as $aula)
                            @php
                                $formModifica =
                                    old('_form') ===
                                    'edit-' . $aula->id_aula;
                            @endphp

                            <tr>
                                <td>{{ $aula->nome }}</td>
                                <td>{{ $aula->edificio }}</td>
                                <td>{{ $aula->capienza }}</td>
                                <td class="notes-cell">
                                    {{ $aula->note }}
                                </td>
                                <td>{{ $aula->appelli_count }}</td>
                                <td>
                                    @if ($aula->attiva)
                                        <span class="badge badge-success">
                                            Attiva
                                        </span>
                                    @else
                                        <span class="badge badge-muted">
                                            Inattiva
                                        </span>
                                    @endif
                                </td>
                                <td class="actions-cell">
                                    <button
                                        type="button"
                                        class="btn btn-secondary btn-small"
                                        onclick="toggleEditForm({{ $aula->id_aula }})"
                                    >
                                        Modifica
                                    </button>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.aule.toggle', $aula->id_aula) }}"
                                        class="inline-form"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        @if ($aula->attiva)
                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-small"
                                            >
                                                Disattiva
                                            </button>
                                        @else
                                            <button
                                                type="submit"
                                                class="btn btn-success btn-small"
                                            >
                                                Riattiva
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>

                            <tr
                                id="edit-row-{{ $aula->id_aula }}"
                                class="edit-row {{ $formModifica ? '' : 'hidden' }}"
                            >
                                <td colspan="7">
                                    <form
                                        method="POST"
                                        action="{{ route('admin.aule.update', $aula->id_aula) }}"
                                        class="form-grid"
                                    >
                                        @csrf
                                        @method('PUT')
                                        <input
                                            type="hidden"
                                            name="_form"
                                            value="edit-{{ $aula->id_aula }}"
                                        >

                                        <div class="form-group">
                                            <label>Nome aula *</label>
                                            <input
                                                type="text"
                                                name="nome"
                                                required
                                                maxlength="100"
                                                value="{{ $formModifica ? old('nome') : $aula->nome }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>Edificio</label>
                                            <input
                                                type="text"
                                                name="edificio"
                                                maxlength="100"
                                                value="{{ $formModifica ? old('edificio') : $aula->edificio }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>Capienza *</label>
                                            <input
                                                type="number"
                                                name="capienza"
                                                min="1"
                                                required
                                                value="{{ $formModifica ? old('capienza') : $aula->capienza }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>Note</label>
                                            <textarea
                                                name="note"
                                                rows="3"
                                                maxlength="300"
                                                class="textarea-limited js-limited-textarea"
                                                data-maxlength="300"
                                            >{{ $formModifica ? old('note') : $aula->note }}</textarea>
                                            <small class="char-counter">
                                                0 / 300 caratteri
                                            </small>
                                        </div>

                                        <div class="form-group checkbox-group">
                                            <label>
                                                <input
                                                    type="checkbox"
                                                    name="attiva"
                                                    value="1"
                                                    @checked(
                                                        $formModifica
                                                            ? old('attiva')
                                                            : $aula->attiva
                                                    )
                                                >
                                                Aula attiva
                                            </label>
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
                                                onclick="toggleEditForm({{ $aula->id_aula }})"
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
function aggiornaContatoreTextarea(textarea) {
    const max = parseInt(
        textarea.dataset.maxlength
            || textarea.getAttribute('maxlength')
            || '0',
        10
    );

    const counter = textarea.parentElement.querySelector(
        '.char-counter'
    );

    if (!counter || max <= 0) {
        return;
    }

    counter.textContent =
        textarea.value.length + ' / ' + max + ' caratteri';
}

document.querySelectorAll('.js-limited-textarea').forEach(
    function (textarea) {
        aggiornaContatoreTextarea(textarea);

        textarea.addEventListener('input', function () {
            aggiornaContatoreTextarea(textarea);
        });
    }
);

function toggleEditForm(id) {
    const row = document.getElementById('edit-row-' + id);

    if (row) {
        row.classList.toggle('hidden');
    }
}
</script>
@endsection
