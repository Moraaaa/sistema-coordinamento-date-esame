@if (session('conflict_warnings'))
    <div class="alert alert-warning">
        <strong>Dettaglio conflitti:</strong>

        <ul class="conflict-warnings-list">
            @foreach (session('conflict_warnings') as $conflitto)
                <li>
                    {{ $conflitto['messaggio'] }}

                    <strong>
                        {{ ! empty($conflitto['bloccante'])
                            ? '[bloccante]'
                            : '[segnalazione]' }}
                    </strong>
                </li>
            @endforeach
        </ul>
    </div>
@endif
