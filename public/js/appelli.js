document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content') || '';

    const associazioniElement = document.getElementById(
        'appelli-associazioni-data'
    );

    let associazioni = [];

    if (associazioniElement) {
        try {
            associazioni = JSON.parse(
                associazioniElement.textContent || '[]'
            );
        } catch (error) {
            associazioni = [];
        }
    }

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

    function campo(form, nome) {
        return form.querySelector(`[name="${nome}"]`);
    }

    function valore(form, nome) {
        return campo(form, nome)?.value || '';
    }

    function mostraNeutro(feedback, messaggio) {
        if (!feedback) {
            return;
        }

        feedback.className =
            'conflict-feedback conflict-neutral '
            + 'js-conflict-feedback';

        feedback.textContent = messaggio;
    }

    function mostraErrore(feedback, messaggio) {
        if (!feedback) {
            return;
        }

        feedback.className =
            'conflict-feedback conflict-error '
            + 'js-conflict-feedback';

        feedback.textContent = messaggio;
    }

    function mostraSuccesso(feedback, messaggio) {
        if (!feedback) {
            return;
        }

        feedback.className =
            'conflict-feedback conflict-success '
            + 'js-conflict-feedback';

        feedback.textContent = messaggio;
    }

    function mostraConflitti(feedback, dati) {
        if (!feedback) {
            return;
        }

        let html = `<strong>${escapeHtml(dati.messaggio)}</strong>`;

        if (
            Array.isArray(dati.conflitti)
            && dati.conflitti.length > 0
        ) {
            html += '<ul>';

            dati.conflitti.forEach(function (conflitto) {
                html += `
                    <li>
                        ${escapeHtml(conflitto.messaggio)}
                        <strong>
                            ${conflitto.bloccante
                                ? '[bloccante]'
                                : '[segnalazione]'}
                        </strong>
                    </li>
                `;
            });

            html += '</ul>';
        }

        feedback.className = dati.ha_conflitti_bloccanti
            ? 'conflict-feedback conflict-error '
                + 'js-conflict-feedback'
            : 'conflict-feedback conflict-warning '
                + 'js-conflict-feedback';

        feedback.innerHTML = html;
    }

    function campiMinimiCompilati(form) {
        const obbligatori = [
            'id_sessione',
            'id_insegnamento',
            'id_aula',
            'data_appello',
            'ora_inizio',
            'ora_fine',
        ];

        if (form.dataset.role === 'admin') {
            obbligatori.push('id_docente');
        }

        return obbligatori.every(function (nome) {
            return valore(form, nome) !== '';
        });
    }

    function primoErroreValidazione(dati) {
        if (!dati || !dati.errors) {
            return dati?.message
                || 'Errore durante la verifica.';
        }

        const chiavi = Object.keys(dati.errors);

        if (chiavi.length === 0) {
            return dati.message
                || 'Errore durante la verifica.';
        }

        const messaggi = dati.errors[chiavi[0]];

        return Array.isArray(messaggi)
            ? messaggi[0]
            : String(messaggi);
    }

    function aggiornaLimitiData(form) {
        const sessioneSelect = campo(form, 'id_sessione');
        const dataInput = campo(form, 'data_appello');

        if (!sessioneSelect || !dataInput) {
            return;
        }

        const option =
            sessioneSelect.options[
                sessioneSelect.selectedIndex
            ];

        const start = option?.dataset.start || '';
        const end = option?.dataset.end || '';

        if (start) {
            dataInput.min = start;
        } else {
            dataInput.removeAttribute('min');
        }

        if (end) {
            dataInput.max = end;
        } else {
            dataInput.removeAttribute('max');
        }

        if (
            dataInput.value
            && (
                (start && dataInput.value < start)
                || (end && dataInput.value > end)
            )
        ) {
            dataInput.value = '';
        }
    }

    function associazioneEsiste(idDocente, idInsegnamento) {
        return associazioni.some(function (associazione) {
            return String(associazione.id_docente)
                    === String(idDocente)
                && String(associazione.id_insegnamento)
                    === String(idInsegnamento);
        });
    }

    function filtraInsegnamentiPerDocente(form) {
        if (form.dataset.role !== 'admin') {
            return;
        }

        const docenteSelect = campo(form, 'id_docente');
        const insegnamentoSelect = campo(
            form,
            'id_insegnamento'
        );

        if (!docenteSelect || !insegnamentoSelect) {
            return;
        }

        const idDocente = docenteSelect.value;

        Array.from(insegnamentoSelect.options).forEach(
            function (option) {
                if (option.value === '') {
                    option.disabled = false;
                    return;
                }

                option.disabled = idDocente !== ''
                    && !associazioneEsiste(
                        idDocente,
                        option.value
                    );
            }
        );

        const selected =
            insegnamentoSelect.options[
                insegnamentoSelect.selectedIndex
            ];

        if (selected?.disabled) {
            insegnamentoSelect.value = '';
        }
    }

    function filtraDocentiPerInsegnamento(form) {
        if (form.dataset.role !== 'admin') {
            return;
        }

        const docenteSelect = campo(form, 'id_docente');
        const insegnamentoSelect = campo(
            form,
            'id_insegnamento'
        );

        if (!docenteSelect || !insegnamentoSelect) {
            return;
        }

        const idInsegnamento = insegnamentoSelect.value;

        Array.from(docenteSelect.options).forEach(
            function (option) {
                if (option.value === '') {
                    option.disabled = false;
                    return;
                }

                option.disabled = idInsegnamento !== ''
                    && !associazioneEsiste(
                        option.value,
                        idInsegnamento
                    );
            }
        );

        const selected =
            docenteSelect.options[
                docenteSelect.selectedIndex
            ];

        if (selected?.disabled) {
            docenteSelect.value = '';
        }
    }

    function inizializzaContatore(textarea) {
        const max = parseInt(
            textarea.dataset.maxlength
                || textarea.getAttribute('maxlength')
                || '0',
            10
        );

        const counter = textarea
            .parentElement
            ?.querySelector('.char-counter');

        function aggiorna() {
            if (!counter || max <= 0) {
                return;
            }

            counter.textContent =
                textarea.value.length
                + ' / '
                + max
                + ' caratteri';
        }

        aggiorna();
        textarea.addEventListener('input', aggiorna);
    }

    document
        .querySelectorAll('.js-limited-textarea')
        .forEach(inizializzaContatore);

    document
        .querySelectorAll('[data-edit-target]')
        .forEach(function (button) {
            button.addEventListener('click', function () {
                const targetId = button.dataset.editTarget;
                const row = document.getElementById(targetId);

                if (row) {
                    row.classList.toggle('hidden');
                }
            });
        });

    document
        .querySelectorAll('.js-confirm-delete')
        .forEach(function (form) {
            form.addEventListener('submit', function (event) {
                const messaggio = form.dataset.confirm
                    || 'Confermi l’eliminazione?';

                if (!window.confirm(messaggio)) {
                    event.preventDefault();
                }
            });
        });

    document
        .querySelectorAll('.js-appello-form')
        .forEach(function (form) {
            const feedback = form.querySelector(
                '.js-conflict-feedback'
            );

            const endpoint = form.dataset.conflictUrl;
            let timeoutId = null;
            let controller = null;

            function verificaConflitti() {
                clearTimeout(timeoutId);

                timeoutId = setTimeout(async function () {
                    if (!campiMinimiCompilati(form)) {
                        mostraNeutro(
                            feedback,
                            'Compila tutti i campi necessari '
                            + 'per verificare i conflitti.'
                        );
                        return;
                    }

                    if (controller) {
                        controller.abort();
                    }

                    controller = new AbortController();

                    const formData = new FormData();

                    [
                        'id_sessione',
                        'id_docente',
                        'id_insegnamento',
                        'id_aula',
                        'data_appello',
                        'ora_inizio',
                        'ora_fine',
                    ].forEach(function (nome) {
                        const input = campo(form, nome);

                        if (input) {
                            formData.append(nome, input.value);
                        }
                    });

                    if (form.dataset.appelloId) {
                        formData.append(
                            'id_appello',
                            form.dataset.appelloId
                        );
                    }

                    mostraNeutro(
                        feedback,
                        'Verifica conflitti in corso...'
                    );

                    try {
                        const response = await fetch(endpoint, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: formData,
                            signal: controller.signal,
                        });

                        const dati = await response.json();

                        if (!response.ok) {
                            mostraErrore(
                                feedback,
                                primoErroreValidazione(dati)
                            );
                            return;
                        }

                        if (dati.ha_conflitti) {
                            mostraConflitti(feedback, dati);
                        } else {
                            mostraSuccesso(
                                feedback,
                                dati.messaggio
                            );
                        }
                    } catch (error) {
                        if (error.name === 'AbortError') {
                            return;
                        }

                        mostraErrore(
                            feedback,
                            'Errore nella richiesta al server.'
                        );
                    }
                }, 350);
            }

            const sessioneSelect = campo(
                form,
                'id_sessione'
            );
            const docenteSelect = campo(
                form,
                'id_docente'
            );
            const insegnamentoSelect = campo(
                form,
                'id_insegnamento'
            );

            if (sessioneSelect) {
                aggiornaLimitiData(form);

                sessioneSelect.addEventListener(
                    'change',
                    function () {
                        aggiornaLimitiData(form);
                        verificaConflitti();
                    }
                );
            }

            if (docenteSelect) {
                docenteSelect.addEventListener(
                    'change',
                    function () {
                        filtraInsegnamentiPerDocente(form);
                        verificaConflitti();
                    }
                );
            }

            if (insegnamentoSelect) {
                insegnamentoSelect.addEventListener(
                    'change',
                    function () {
                        filtraDocentiPerInsegnamento(form);
                        verificaConflitti();
                    }
                );
            }

            [
                'id_aula',
                'data_appello',
                'ora_inizio',
                'ora_fine',
            ].forEach(function (nome) {
                const input = campo(form, nome);

                if (!input) {
                    return;
                }

                input.addEventListener(
                    'change',
                    verificaConflitti
                );
                input.addEventListener(
                    'input',
                    verificaConflitti
                );
            });

            filtraInsegnamentiPerDocente(form);
            filtraDocentiPerInsegnamento(form);
        });
});
