@extends('layouts.app')

@section('title', 'Associazioni Docenti-Insegnamenti')

@section('content')
<main class="container">
    <h1>Associazioni docenti-insegnamenti</h1>
    <p class="subtitle">
        Da questa pagina l’amministratore assegna gli insegnamenti
        ai docenti.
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
        <h2>Nuova associazione</h2>

        @if ($docenti->isEmpty())
            <p>
                Non sono presenti docenti attivi.
                Prima crea o riattiva un docente.
            </p>
        @elseif ($insegnamentiAttivi->isEmpty())
            <p>
                Non sono presenti insegnamenti attivi.
                Prima crea o riattiva un insegnamento.
            </p>
        @else
            <form
                method="POST"
                action="{{ route('admin.associazioni.store') }}"
                class="form-grid"
            >
                @csrf

                <div class="form-group">
                    <label for="id_docente">Docente *</label>
                    <select
                        id="id_docente"
                        name="id_docente"
                        required
                    >
                        <option value="">Seleziona docente</option>

                        @foreach ($docenti as $docente)
                            <option
                                value="{{ $docente->id_utente }}"
                                @selected(
                                    (int) old('id_docente')
                                    === $docente->id_utente
                                )
                            >
                                {{ $docente->cognome }}
                                {{ $docente->nome }}
                                — {{ $docente->email }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_insegnamento">
                        Insegnamento *
                    </label>
                    <select
                        id="id_insegnamento"
                        name="id_insegnamento"
                        required
                    >
                        <option value="">
                            Seleziona insegnamento
                        </option>

                        @foreach ($insegnamentiAttivi as $insegnamento)
                            <option
                                value="{{ $insegnamento->id_insegnamento }}"
                                @selected(
                                    (int) old('id_insegnamento')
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

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Crea associazione
                    </button>
                </div>
            </form>
        @endif
    </section>

    <section class="panel">
        <h2>Associazioni esistenti</h2>

        @if ($associazioni->isEmpty())
            <p>Non sono ancora presenti associazioni.</p>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Docente</th>
                            <th>Email</th>
                            <th>Insegnamento</th>
                            <th>Corso</th>
                            <th>Anno</th>
                            <th>Semestre</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($associazioni as $associazione)
                            <tr>
                                <td>
                                    {{ $associazione->docente->cognome }}
                                    {{ $associazione->docente->nome }}
                                </td>
                                <td>
                                    {{ $associazione->docente->email }}
                                </td>
                                <td>
                                    {{ $associazione->insegnamento->nome }}
                                </td>
                                <td>
                                    {{ $associazione->insegnamento->corso->nome }}
                                </td>
                                <td>
                                    {{ $associazione->insegnamento->anno }}°
                                </td>
                                <td>
                                    {{ $associazione->insegnamento->semestre }}°
                                </td>
                                <td class="actions-cell">
                                    <form
                                        method="POST"
                                        action="{{ route('admin.associazioni.destroy', $associazione->id_associazione) }}"
                                        class="inline-form"
                                        onsubmit="return confirm('Vuoi eliminare questa associazione?');"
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
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</main>
@endsection
