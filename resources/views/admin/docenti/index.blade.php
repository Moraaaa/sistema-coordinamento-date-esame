@extends('layouts.app')

@section('title', 'Gestione Docenti')

@section('content')
<main class="container">
    <h1>Gestione docenti</h1>
    <p class="subtitle">
        Da questa pagina l’amministratore può creare, modificare
        e disattivare i docenti.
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
        <h2>Nuovo docente</h2>

        <form
            method="POST"
            action="{{ route('admin.docenti.store') }}"
            class="form-grid"
        >
            @csrf
            <input type="hidden" name="_form" value="create">

            <div class="form-group">
                <label for="nome">Nome *</label>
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
                <label for="cognome">Cognome *</label>
                <input
                    type="text"
                    id="cognome"
                    name="cognome"
                    required
                    maxlength="100"
                    value="{{ old('_form') === 'create' ? old('cognome') : '' }}"
                >
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    maxlength="150"
                    value="{{ old('_form') === 'create' ? old('email') : '' }}"
                >
            </div>

            <div class="form-group">
                <label for="password">Password iniziale *</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    minlength="6"
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Aggiungi docente
                </button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Elenco docenti</h2>

        @if ($docenti->isEmpty())
            <p>Non sono ancora presenti docenti.</p>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Cognome</th>
                            <th>Email</th>
                            <th>Stato</th>
                            <th>Creato il</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($docenti as $docente)
                            @php
                                $formModifica =
                                    old('_form') ===
                                    'edit-' . $docente->id_utente;
                            @endphp

                            <tr>
                                <td>{{ $docente->nome }}</td>
                                <td>{{ $docente->cognome }}</td>
                                <td>{{ $docente->email }}</td>
                                <td>
                                    @if ($docente->attivo)
                                        <span class="badge badge-success">
                                            Attivo
                                        </span>
                                    @else
                                        <span class="badge badge-muted">
                                            Inattivo
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    {{ $docente->data_creazione?->format('d/m/Y') }}
                                </td>
                                <td class="actions-cell">
                                    <button
                                        type="button"
                                        class="btn btn-secondary btn-small"
                                        onclick="toggleEditForm({{ $docente->id_utente }})"
                                    >
                                        Modifica
                                    </button>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.docenti.toggle', $docente->id_utente) }}"
                                        class="inline-form"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        @if ($docente->attivo)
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
                                id="edit-row-{{ $docente->id_utente }}"
                                class="edit-row {{ $formModifica ? '' : 'hidden' }}"
                            >
                                <td colspan="6">
                                    <form
                                        method="POST"
                                        action="{{ route('admin.docenti.update', $docente->id_utente) }}"
                                        class="form-grid"
                                    >
                                        @csrf
                                        @method('PUT')
                                        <input
                                            type="hidden"
                                            name="_form"
                                            value="edit-{{ $docente->id_utente }}"
                                        >

                                        <div class="form-group">
                                            <label>Nome *</label>
                                            <input
                                                type="text"
                                                name="nome"
                                                required
                                                maxlength="100"
                                                value="{{ $formModifica ? old('nome') : $docente->nome }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>Cognome *</label>
                                            <input
                                                type="text"
                                                name="cognome"
                                                required
                                                maxlength="100"
                                                value="{{ $formModifica ? old('cognome') : $docente->cognome }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>Email *</label>
                                            <input
                                                type="email"
                                                name="email"
                                                required
                                                maxlength="150"
                                                value="{{ $formModifica ? old('email') : $docente->email }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>Nuova password</label>
                                            <input
                                                type="password"
                                                name="nuova_password"
                                                minlength="6"
                                                placeholder="Lascia vuoto per non cambiarla"
                                            >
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
                                                            : $docente->attivo
                                                    )
                                                >
                                                Docente attivo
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
                                                onclick="toggleEditForm({{ $docente->id_utente }})"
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
