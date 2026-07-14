<nav class="navbar">
    <div class="navbar-title">Area Amministratore</div>

    <div class="navbar-links">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.docenti.index') }}">Docenti</a>
        <a href="{{ route('admin.corsi.index') }}">Corsi</a>
        <a href="{{ route('admin.insegnamenti.index') }}">
            Insegnamenti
        </a>
        <a href="{{ route('admin.associazioni.index') }}">
            Associazioni
        </a>
        <a href="{{ route('admin.importazione.index') }}">
            Importa Excel
        </a>
        <a href="{{ route('admin.aule.index') }}">Aule</a>
        <a href="{{ route('admin.sessioni.index') }}">Sessioni</a>
        <a href="{{ route('admin.appelli.index') }}">Appelli</a>
        <a href="{{ route('admin.calendario.index') }}">Calendario</a>

        <form
            method="POST"
            action="{{ route('logout') }}"
            class="navbar-logout-form"
        >
            @csrf

            <button type="submit" class="navbar-link-button">
                Logout
            </button>
        </form>
    </div>
</nav>
