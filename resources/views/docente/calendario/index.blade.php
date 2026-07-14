@extends('layouts.app')

@section('title', 'Calendario Docente')

@section('content')
<main
    class="container js-calendario-page"
    data-role="docente"
    data-endpoint="{{ route('docente.calendario.data') }}"
>
    <h1>Calendario degli appelli</h1>
    <p class="subtitle">
        I tuoi appelli sono mostrati con dettaglio completo, mentre
        quelli degli altri docenti sono indicati solo come date
        e fasce orarie occupate.
    </p>

    <section class="panel">
        <h2>Filtro calendario</h2>

        <div class="form-grid">
            <div class="form-group">
                <label for="filtro-sessione">Sessione</label>

                <select id="filtro-sessione">
                    <option value="">Tutte le sessioni</option>

                    @foreach ($sessioni as $sessione)
                        <option value="{{ $sessione->id_sessione }}">
                            {{ $sessione->nome }}
                            —
                            {{ $sessione->data_inizio->format('d/m/Y') }}
                            /
                            {{ $sessione->data_fine->format('d/m/Y') }}
                            —
                            {{ $sessione->stato }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions">
                <button
                    type="button"
                    class="btn btn-primary"
                    id="btn-carica-calendario"
                >
                    Carica calendario
                </button>
            </div>
        </div>
    </section>

    <section class="panel">
        <h2>Risultati</h2>

        <div class="legend">
            <span class="badge badge-success">
                Mio appello
            </span>

            <span class="badge badge-muted">
                Occupato
            </span>
        </div>

        <div id="calendario-status" class="calendar-status">
            Caricamento calendario...
        </div>

        <div id="calendario-container"></div>
    </section>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/calendario.js') }}"></script>
@endpush
