@extends('layouts.app')

@section('title', 'Gestione Insegnamenti')

@section('content')
<main class="container">
    <h1>Gestione insegnamenti</h1>
    <p class="subtitle">
        Da questa pagina l’amministratore può creare, modificare
        e disattivare gli insegnamenti.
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
        <h2>Nuovo insegnamento</h2>

        <form
            method="POST"
            action="{{ route('admin.insegnamenti.store') }}"
            class="form-grid"
        >
            @csrf
            <input type="hidden" name="_form" value="create">

            <div class="form-group">
                <label for="nome">Nome insegnamento *</label>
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
                <label for="id_corso">Corso di studio *</label>
                <select id="id_corso" name="id_corso" required>
                    <option value="">Seleziona corso</option>

                    @foreach ($corsi->where('attivo', true) as $corso)
                        <option
                            value="{{ $corso->id_corso }}"
                            @selected(
                                old('_form') === 'create'
                                && (int) old('id_corso')
                                    === $corso->id_corso
                            )
                        >
                            {{ $corso->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="anno">Anno *</label>
                <select id="anno" name="anno" required>
                    <option value="">Seleziona anno</option>

                    @for ($anno = 1; $anno <= 5; $anno++)
                        <option
                            value="{{ $anno }}"
                            @selected(
                                old('_form') === 'create'
                                && (int) old('anno') === $anno
                            )
                        >
                            {{ $anno }}° anno
                        </option>
                    @endfor
                </select>
            </div>

            <div class="form-group">
                <label for="semestre">Semestre *</label>
                <select id="semestre" name="semestre" required>
                    <option value="">Seleziona semestre</option>
                    <option
                        value="1"
                        @selected(
                            old('_form') === 'create'
                            && (int) old('semestre') === 1
                        )
                    >
                        1° semestre
                    </option>
                    <option
                        value="2"
                        @selected(
                            old('_form') === 'create'
                            && (int) old('semestre') === 2
                        )
                    >
                        2° semestre
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="cfu">CFU *</label>
                <input
                    type="number"
                    id="cfu"
                    name="cfu"
                    min="1"
                    max="30"
                    required
                    value="{{ old('_form') === 'create' ? old('cfu') : '' }}"
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Aggiungi insegnamento
                </button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Elenco insegnamenti</h2>

        @if ($insegnamenti->isEmpty())
            <p>Non sono ancora presenti insegnamenti.</p>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Insegnamento</th>
                            <th>Corso</th>
                            <th>Anno</th>
                            <th>Semestre</th>
                            <th>CFU</th>
                            <th>Docenti associati</th>
                            <th>Stato</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($insegnamenti as $insegnamento)
                            @php
                                $formModifica =
                                    old('_form') ===
                                    'edit-' .
                                    $insegnamento->id_insegnamento;
                            @endphp

                            <tr>
                                <td>{{ $insegnamento->nome }}</td>
                                <td>{{ $insegnamento->corso->nome }}</td>
                                <td>{{ $insegnamento->anno }}°</td>
                                <td>{{ $insegnamento->semestre }}°</td>
                                <td>{{ $insegnamento->cfu }}</td>
                                <td>
                                    {{ $insegnamento->docenti_count }}
                                </td>
                                <td>
                                    @if ($insegnamento->attivo)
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
                                        onclick="toggleEditForm({{ $insegnamento->id_insegnamento }})"
                                    >
                                        Modifica
                                    </button>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.insegnamenti.toggle', $insegnamento->id_insegnamento) }}"
                                        class="inline-form"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        @if ($insegnamento->attivo)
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
                                id="edit-row-{{ $insegnamento->id_insegnamento }}"
                                class="edit-row {{ $formModifica ? '' : 'hidden' }}"
                            >
                                <td colspan="8">
                                    <form
                                        method="POST"
                                        action="{{ route('admin.insegnamenti.update', $insegnamento->id_insegnamento) }}"
                                        class="form-grid"
                                    >
                                        @csrf
                                        @method('PUT')
                                        <input
                                            type="hidden"
                                            name="_form"
                                            value="edit-{{ $insegnamento->id_insegnamento }}"
                                        >

                                        <div class="form-group">
                                            <label>
                                                Nome insegnamento *
                                            </label>
                                            <input
                                                type="text"
                                                name="nome"
                                                required
                                                maxlength="150"
                                                value="{{ $formModifica ? old('nome') : $insegnamento->nome }}"
                                            >
                                        </div>

                                        <div class="form-group">
                                            <label>Corso di studio *</label>
                                            <select
                                                name="id_corso"
                                                required
                                            >
                                                @foreach ($corsi as $corso)
                                                    @php
                                                        $idCorsoScelto =
                                                            $formModifica
                                                                ? (int) old('id_corso')
                                                                : $insegnamento->id_corso;
                                                    @endphp

                                                    <option
                                                        value="{{ $corso->id_corso }}"
                                                        @selected(
                                                            $idCorsoScelto
                                                            === $corso->id_corso
                                                        )
                                                    >
                                                        {{ $corso->nome }}
                                                        {{ $corso->attivo ? '' : ' (inattivo)' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Anno *</label>
                                            <select name="anno" required>
                                                @for ($anno = 1; $anno <= 5; $anno++)
                                                    @php
                                                        $annoScelto =
                                                            $formModifica
                                                                ? (int) old('anno')
                                                                : $insegnamento->anno;
                                                    @endphp

                                                    <option
                                                        value="{{ $anno }}"
                                                        @selected(
                                                            $annoScelto
                                                            === $anno
                                                        )
                                                    >
                                                        {{ $anno }}° anno
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Semestre *</label>
                                            @php
                                                $semestreScelto =
                                                    $formModifica
                                                        ? (int) old('semestre')
                                                        : $insegnamento->semestre;
                                            @endphp

                                            <select
                                                name="semestre"
                                                required
                                            >
                                                <option
                                                    value="1"
                                                    @selected(
                                                        $semestreScelto
                                                        === 1
                                                    )
                                                >
                                                    1° semestre
                                                </option>
                                                <option
                                                    value="2"
                                                    @selected(
                                                        $semestreScelto
                                                        === 2
                                                    )
                                                >
                                                    2° semestre
                                                </option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>CFU *</label>
                                            <input
                                                type="number"
                                                name="cfu"
                                                min="1"
                                                max="30"
                                                required
                                                value="{{ $formModifica ? old('cfu') : $insegnamento->cfu }}"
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
                                                            : $insegnamento->attivo
                                                    )
                                                >
                                                Insegnamento attivo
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
                                                onclick="toggleEditForm({{ $insegnamento->id_insegnamento }})"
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
