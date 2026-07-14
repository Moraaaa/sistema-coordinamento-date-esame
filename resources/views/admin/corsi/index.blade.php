@extends('layouts.app')

@section('title', 'Gestione Corsi di Studio')

@section('content')
<main class="container">
    <h1>Gestione corsi di studio</h1>
    <p class="subtitle">
        Da questa pagina l’amministratore può creare, modificare
        e disattivare i corsi di studio.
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
        <h2>Nuovo corso di studio</h2>

        <form
            method="POST"
            action="{{ route('admin.corsi.store') }}"
            class="form-grid"
        >
            @csrf
            <input type="hidden" name="_form" value="create">

            <div class="form-group">
                <label for="nome">Nome corso *</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    required
                    maxlength="150"
                    value="{{ old('_form') === 'create' ? old('nome') : '' }}"
                >
            </div>

            <div class="form-group">
                <label for="descrizione">Descrizione</label>
                <textarea
                    id="descrizione"
                    name="descrizione"
                    rows="3"
                    maxlength="500"
                    class="textarea-limited js-limited-textarea"
                    data-maxlength="500"
                >{{ old('_form') === 'create' ? old('descrizione') : '' }}</textarea>
                <small class="char-counter">0 / 500 caratteri</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Aggiungi corso
                </button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Elenco corsi di studio</h2>

        @if ($corsi->isEmpty())
            <p>Non sono ancora presenti corsi di studio.</p>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Descrizione</th>
                            <th>Insegnamenti</th>
                            <th>Stato</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($corsi as $corso)
                            @php
                                $formModifica =
                                    old('_form') ===
                                    'edit-' . $corso->id_corso;
                            @endphp

                            <tr>
                                <td>{{ $corso->nome }}</td>
                                <td class="text-cell-limited">
                                    {{ $corso->descrizione }}
                                </td>
                                <td>{{ $corso->insegnamenti_count }}</td>
                                <td>
                                    @if ($corso->attivo)
                                        <span class="badge badge-success">
                                            Attivo
                                        </span>
                                    @else
                                        <span class="badge badge-muted">
                                            Inattivo
                                        </span>
                                    @endif
                                </td>
                                <td class="actions-cell">
                                    <button
                                        type="button"
                                        class="btn btn-secondary btn-small"
                                        onclick="toggleEditForm({{ $corso->id_corso }})"
                                    >
                                        Modifica
                                    </button>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.corsi.toggle', $corso->id_corso) }}"
                                        class="inline-form"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        @if ($corso->attivo)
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
                                id="edit-row-{{ $corso->id_corso }}"
                                class="edit-row {{ $formModifica ? '' : 'hidden' }}"
                            >
                                <td colspan="5">
                                    <form
                                        method="POST"
                                        action="{{ route('admin.corsi.update', $corso->id_corso) }}"
                                        class="form-grid"
                                    >
                                        @csrf
                                        @method('PUT')
                                        <input
                                            type="hidden"
                                            name="_form"
                                            value="edit-{{ $corso->id_corso }}"
                                        >

                                        <div class="form-group">
                                            <label>Nome corso *</label>
                                            <input
                                                type="text"
                                                name="nome"
                                                required
                                                maxlength="150"
                                                value="{{ $formModifica ? old('nome') : $corso->nome }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>Descrizione</label>
                                            <textarea
                                                name="descrizione"
                                                rows="3"
                                                maxlength="500"
                                                class="textarea-limited js-limited-textarea"
                                                data-maxlength="500"
                                            >{{ $formModifica ? old('descrizione') : $corso->descrizione }}</textarea>
                                            <small class="char-counter">
                                                0 / 500 caratteri
                                            </small>
                                        </div>

                                        <div class="form-group checkbox-group">
                                            <label>
                                                <input
                                                    type="checkbox"
                                                    name="attivo"
                                                    value="1"
                                                    @checked(
                                                        $formModifica
                                                            ? old('attivo')
                                                            : $corso->attivo
                                                    )
                                                >
                                                Corso attivo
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
                                                onclick="toggleEditForm({{ $corso->id_corso }})"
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
