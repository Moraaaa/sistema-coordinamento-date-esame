@extends('layouts.app')

@section('title', 'I miei Insegnamenti')

@section('content')
<main class="container">
    <h1>I miei insegnamenti</h1>
    <p class="subtitle">
        In questa pagina visualizzi esclusivamente gli insegnamenti
        assegnati dall’amministratore.
    </p>

    <section class="panel">
        <h2>Elenco insegnamenti assegnati</h2>

        @if ($insegnamenti->isEmpty())
            <p>
                Non hai ancora insegnamenti assegnati.
                Contatta l’amministratore per completare
                la configurazione.
            </p>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Insegnamento</th>
                            <th>Corso di studio</th>
                            <th>Anno</th>
                            <th>Semestre</th>
                            <th>CFU</th>
                            <th>Appelli inseriti</th>
                            <th>Stato</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($insegnamenti as $insegnamento)
                            <tr>
                                <td>{{ $insegnamento->nome }}</td>

                                <td>
                                    {{ $insegnamento->corso->nome }}

                                    @if ($insegnamento->corso->descrizione)
                                        <br>
                                        <small>
                                            {{ $insegnamento->corso->descrizione }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    {{ $insegnamento->anno }}° anno
                                </td>

                                <td>
                                    {{ $insegnamento->semestre }}° semestre
                                </td>

                                <td>{{ $insegnamento->cfu }}</td>

                                <td>
                                    {{ $insegnamento->numero_appelli }}
                                </td>

                                <td>
                                    @if (
                                        $insegnamento->attivo
                                        && $insegnamento->corso->attivo
                                    )
                                        <span class="badge badge-success">
                                            Attivo
                                        </span>
                                    @else
                                        <span class="badge badge-muted">
                                            Non attivo
                                        </span>
                                    @endif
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
