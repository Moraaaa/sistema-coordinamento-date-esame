<nav class="navbar">
    <div class="navbar-title">Area Docente</div>

    <div class="navbar-links">
        <a href="{{ route('docente.dashboard') }}">Dashboard</a>
        <a href="{{ route('docente.insegnamenti.index') }}">
            I miei insegnamenti
        </a>
        <a href="{{ route('docente.appelli.index') }}">
            I miei appelli
        </a>
        <a href="{{ route('docente.calendario.index') }}">
            Calendario
        </a>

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
