document.addEventListener('DOMContentLoaded', function () {
    const page = document.querySelector('.js-calendario-page');

    if (!page) {
        return;
    }

    const role = page.dataset.role;
    const endpoint = page.dataset.endpoint;
    const filtroSessione = document.getElementById(
        'filtro-sessione'
    );
    const btnCarica = document.getElementById(
        'btn-carica-calendario'
    );
    const status = document.getElementById(
        'calendario-status'
    );
    const container = document.getElementById(
        'calendario-container'
    );

    const intervalloAggiornamento = 15000;
    let controller = null;

    function escapeHtml(value) {
        if (value === null || value === undefined) {
            return '';
        }

        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function formatDateIt(dateString) {
        if (!dateString) {
            return '';
        }

        const parts = dateString.split('-');

        if (parts.length !== 3) {
            return dateString;
        }

        return `${parts[2]}/${parts[1]}/${parts[0]}`;
    }

    function oraAggiornamento() {
        return new Date().toLocaleTimeString(
            'it-IT',
            {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
            }
        );
    }

    function groupByDate(appelli) {
        return appelli.reduce(function (gruppi, appello) {
            const data = appello.data_appello;

            if (!gruppi[data]) {
                gruppi[data] = [];
            }

            gruppi[data].push(appello);

            return gruppi;
        }, {});
    }

    function renderAdminRow(appello) {
        return `
            <tr>
                <td>
                    ${escapeHtml(appello.ora_inizio)}
                    -
                    ${escapeHtml(appello.ora_fine)}
                </td>

                <td>
                    <span class="badge badge-info">
                        ${escapeHtml(appello.tipologia || 'Scritto')}
                    </span>
                </td>

                <td>
                    ${escapeHtml(appello.nome_insegnamento)}
                    <br>
                    <small>
                        ${escapeHtml(appello.anno)}° anno,
                        ${escapeHtml(appello.semestre)}° semestre,
                        ${escapeHtml(appello.cfu)} CFU
                    </small>
                </td>

                <td>${escapeHtml(appello.nome_corso)}</td>

                <td>
                    ${escapeHtml(appello.cognome_docente)}
                    ${escapeHtml(appello.nome_docente)}
                    <br>
                    <small>
                        ${escapeHtml(appello.email_docente)}
                    </small>
                </td>

                <td>
                    ${escapeHtml(appello.nome_aula)}
                    <br>
                    <small>
                        ${escapeHtml(appello.edificio_aula)}
                        —
                        capienza
                        ${escapeHtml(appello.capienza_aula)}
                    </small>
                </td>

                <td>
                    ${escapeHtml(appello.nome_sessione)}
                    <br>
                    <small>
                        ${escapeHtml(appello.stato_sessione)}
                    </small>
                </td>

                <td>${escapeHtml(appello.note)}</td>
            </tr>
        `;
    }

    function renderDocenteRow(appello) {
        if (!appello.proprio) {
            return `
                <tr>
                    <td>
                        ${escapeHtml(appello.ora_inizio)}
                        -
                        ${escapeHtml(appello.ora_fine)}
                    </td>

                    <td>
                        <span class="badge badge-muted">
                            Occupato
                        </span>
                    </td>

                    <td>
                        Data e fascia oraria già occupate
                        da un altro appello.
                        <br>
                        <small>
                            Tutti gli altri dettagli sono riservati.
                        </small>
                    </td>

                    <td>—</td>
                </tr>
            `;
        }

        const note = appello.note
            ? `
                <br>
                <small>
                    Note: ${escapeHtml(appello.note)}
                </small>
            `
            : '';

        return `
            <tr>
                <td>
                    ${escapeHtml(appello.ora_inizio)}
                    -
                    ${escapeHtml(appello.ora_fine)}
                </td>

                <td>
                    <span class="badge badge-success">
                        Mio appello
                    </span>
                </td>

                <td>
                    <strong>
                        ${escapeHtml(appello.nome_insegnamento)}
                    </strong>
                    <br>
                    <small>
                        Tipo:
                        <span class="badge badge-info">
                            ${escapeHtml(
                                appello.tipologia || 'Scritto'
                            )}
                        </span>
                    </small>
                    <br>
                    <small>
                        ${escapeHtml(appello.nome_corso)}
                        —
                        ${escapeHtml(appello.anno)}° anno,
                        ${escapeHtml(appello.semestre)}° semestre,
                        ${escapeHtml(appello.cfu)} CFU
                    </small>
                    <br>
                    <small>
                        Aula:
                        ${escapeHtml(appello.nome_aula)}
                        —
                        ${escapeHtml(appello.edificio_aula)}
                    </small>
                    ${note}
                </td>

                <td>
                    ${escapeHtml(appello.nome_sessione)}
                    <br>
                    <small>
                        ${escapeHtml(appello.stato_sessione)}
                    </small>
                </td>
            </tr>
        `;
    }

    function renderDay(data, appelli) {
        const dayBlock = document.createElement('div');
        dayBlock.className = 'calendar-day';

        const headers = role === 'admin'
            ? `
                <th>Ora</th>
                <th>Tipo</th>
                <th>Insegnamento</th>
                <th>Corso</th>
                <th>Docente</th>
                <th>Aula</th>
                <th>Sessione</th>
                <th>Note</th>
            `
            : `
                <th>Ora</th>
                <th>Stato</th>
                <th>Dettaglio</th>
                <th>Sessione</th>
            `;

        const righe = appelli.map(function (appello) {
            return role === 'admin'
                ? renderAdminRow(appello)
                : renderDocenteRow(appello);
        }).join('');

        dayBlock.innerHTML = `
            <h3>${escapeHtml(formatDateIt(data))}</h3>

            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>${headers}</tr>
                    </thead>
                    <tbody>${righe}</tbody>
                </table>
            </div>
        `;

        return dayBlock;
    }

    function renderCalendario(appelli) {
        container.innerHTML = '';

        if (!Array.isArray(appelli) || appelli.length === 0) {
            status.textContent =
                'Nessun appello trovato. Ultimo controllo: '
                + oraAggiornamento() + '.';
            return;
        }

        status.textContent = role === 'admin'
            ? `${appelli.length} appelli trovati. `
                + `Aggiornato alle ${oraAggiornamento()}.`
            : `${appelli.length} elementi trovati. `
                + `Aggiornato alle ${oraAggiornamento()}.`;

        const gruppi = groupByDate(appelli);

        Object.keys(gruppi)
            .sort()
            .forEach(function (data) {
                container.appendChild(
                    renderDay(data, gruppi[data])
                );
            });
    }

    function buildUrl() {
        const url = new URL(
            endpoint,
            window.location.origin
        );

        if (filtroSessione.value !== '') {
            url.searchParams.set(
                'id_sessione',
                filtroSessione.value
            );
        }

        return url.toString();
    }

    async function caricaCalendario(silenzioso = false) {
        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        if (!silenzioso) {
            status.textContent = 'Caricamento calendario...';
            container.innerHTML = '';
            btnCarica.disabled = true;
        }

        try {
            const response = await fetch(buildUrl(), {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                },
                signal: controller.signal,
            });

            const data = await response.json();

            if (!response.ok) {
                const primoErrore = data.errors
                    ? Object.values(data.errors)[0]?.[0]
                    : null;

                throw new Error(
                    primoErrore
                    || data.message
                    || 'Errore nella richiesta al server.'
                );
            }

            if (!data.success) {
                throw new Error(
                    'Errore durante il caricamento del calendario.'
                );
            }

            renderCalendario(data.appelli);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            status.textContent = 'Errore: ' + error.message;
        } finally {
            if (!silenzioso) {
                btnCarica.disabled = false;
            }
        }
    }

    btnCarica.addEventListener(
        'click',
        function () {
            caricaCalendario(false);
        }
    );

    filtroSessione.addEventListener(
        'change',
        function () {
            caricaCalendario(false);
        }
    );

    caricaCalendario(false);

    window.setInterval(function () {
        if (document.visibilityState === 'visible') {
            caricaCalendario(true);
        }
    }, intervalloAggiornamento);
});
