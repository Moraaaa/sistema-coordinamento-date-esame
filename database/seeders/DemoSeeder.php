<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        DB::table('utenti')->insert([
            [
                'id_utente' => 1,
                'nome' => 'Admin',
                'cognome' => 'Sistema',
                'email' => 'admin@uni.it',
                'password_hash' => $password,
                'ruolo' => 'admin',
                'attivo' => true,
            ],
            [
                'id_utente' => 2,
                'nome' => 'Mario',
                'cognome' => 'Rossi',
                'email' => 'mario.rossi@uni.it',
                'password_hash' => $password,
                'ruolo' => 'docente',
                'attivo' => true,
            ],
            [
                'id_utente' => 3,
                'nome' => 'Luca',
                'cognome' => 'Bianchi',
                'email' => 'luca.bianchi@uni.it',
                'password_hash' => $password,
                'ruolo' => 'docente',
                'attivo' => true,
            ],
            [
                'id_utente' => 4,
                'nome' => 'Anna',
                'cognome' => 'Verdi',
                'email' => 'anna.verdi@uni.it',
                'password_hash' => $password,
                'ruolo' => 'docente',
                'attivo' => true,
            ],
        ]);

        DB::table('corsi_studio')->insert([
            [
                'id_corso' => 1,
                'nome' => 'Ingegneria Informatica',
                'descrizione' =>
                    'Corso di laurea orientato allo sviluppo '
                    . 'software, basi di dati, sistemi operativi '
                    . 'e tecnologie web.',
                'attivo' => true,
            ],
            [
                'id_corso' => 2,
                'nome' => 'Ingegneria Gestionale',
                'descrizione' =>
                    'Corso di laurea orientato alla gestione '
                    . 'dei processi aziendali, economia '
                    . 'e ottimizzazione.',
                'attivo' => true,
            ],
        ]);

        DB::table('insegnamenti')->insert([
            [
                'id_insegnamento' => 1,
                'id_corso' => 1,
                'nome' => 'Programmazione Web',
                'anno' => 3,
                'semestre' => 2,
                'cfu' => 6,
                'attivo' => true,
            ],
            [
                'id_insegnamento' => 2,
                'id_corso' => 1,
                'nome' => 'Basi di Dati',
                'anno' => 2,
                'semestre' => 1,
                'cfu' => 9,
                'attivo' => true,
            ],
            [
                'id_insegnamento' => 3,
                'id_corso' => 1,
                'nome' => 'Sistemi Operativi',
                'anno' => 3,
                'semestre' => 1,
                'cfu' => 9,
                'attivo' => true,
            ],
            [
                'id_insegnamento' => 4,
                'id_corso' => 1,
                'nome' => 'Analisi Matematica 1',
                'anno' => 1,
                'semestre' => 1,
                'cfu' => 9,
                'attivo' => true,
            ],
            [
                'id_insegnamento' => 5,
                'id_corso' => 2,
                'nome' => 'Economia Aziendale',
                'anno' => 1,
                'semestre' => 1,
                'cfu' => 6,
                'attivo' => true,
            ],
            [
                'id_insegnamento' => 6,
                'id_corso' => 2,
                'nome' => 'Ricerca Operativa',
                'anno' => 2,
                'semestre' => 2,
                'cfu' => 6,
                'attivo' => true,
            ],
        ]);

        DB::table('docente_insegnamento')->insert([
            [
                'id_associazione' => 1,
                'id_docente' => 2,
                'id_insegnamento' => 1,
            ],
            [
                'id_associazione' => 2,
                'id_docente' => 2,
                'id_insegnamento' => 2,
            ],
            [
                'id_associazione' => 3,
                'id_docente' => 3,
                'id_insegnamento' => 3,
            ],
            [
                'id_associazione' => 4,
                'id_docente' => 3,
                'id_insegnamento' => 4,
            ],
            [
                'id_associazione' => 5,
                'id_docente' => 4,
                'id_insegnamento' => 5,
            ],
            [
                'id_associazione' => 6,
                'id_docente' => 4,
                'id_insegnamento' => 6,
            ],
        ]);

        DB::table('aule')->insert([
            [
                'id_aula' => 1,
                'nome' => 'Aula A1',
                'edificio' => 'Edificio Centrale',
                'capienza' => 120,
                'note' => 'Aula grande per esami scritti.',
                'attiva' => true,
            ],
            [
                'id_aula' => 2,
                'nome' => 'Aula B2',
                'edificio' => 'Edificio Nord',
                'capienza' => 80,
                'note' => 'Aula media per scritti e orali.',
                'attiva' => true,
            ],
            [
                'id_aula' => 3,
                'nome' => 'Laboratorio L1',
                'edificio' => 'Edificio Laboratori',
                'capienza' => 40,
                'note' =>
                    'Laboratorio informatico con postazioni PC.',
                'attiva' => true,
            ],
        ]);

        /*
         * Date progettate per la dimostrazione di mercoledì
         * 15 luglio 2026:
         *
         * - estiva: sessione in corso, inserimento già chiuso;
         * - autunnale: inserimento aperto, esami futuri;
         * - invernale: programmata, minimo 2 appelli;
         * - primaverile: chiusa e utilizzata come storico.
         */
        DB::table('sessioni_esame')->insert([
            [
                'id_sessione' => 1,
                'nome' => 'Sessione Estiva 2026',
                'data_inizio' => '2026-06-15',
                'data_fine' => '2026-07-31',
                'inizio_inserimento' => '2026-05-01',
                'fine_inserimento' => '2026-06-14',
                'stato' => 'attiva',
                'min_appelli_per_insegnamento' => 2,
                'blocca_conflitto_anno' => true,
                'blocca_conflitto_docente' => true,
                'blocca_conflitto_aula' => true,
            ],
            [
                'id_sessione' => 2,
                'nome' => 'Sessione Autunnale 2026',
                'data_inizio' => '2026-09-01',
                'data_fine' => '2026-09-30',
                'inizio_inserimento' => '2026-06-15',
                'fine_inserimento' => '2026-08-25',
                'stato' => 'attiva',
                'min_appelli_per_insegnamento' => 1,
                /*
                 * In questa sessione il conflitto corso/anno
                 * viene segnalato ma non blocca. È utile per
                 * mostrare la differenza tra warning e blocco.
                 */
                'blocca_conflitto_anno' => false,
                'blocca_conflitto_docente' => true,
                'blocca_conflitto_aula' => true,
            ],
            [
                'id_sessione' => 3,
                'nome' => 'Sessione Invernale 2027',
                'data_inizio' => '2027-01-18',
                'data_fine' => '2027-02-28',
                'inizio_inserimento' => '2026-11-02',
                'fine_inserimento' => '2027-01-10',
                'stato' => 'programmata',
                'min_appelli_per_insegnamento' => 2,
                'blocca_conflitto_anno' => true,
                'blocca_conflitto_docente' => true,
                'blocca_conflitto_aula' => true,
            ],
            [
                'id_sessione' => 4,
                'nome' => 'Sessione Primaverile 2026',
                'data_inizio' => '2026-04-01',
                'data_fine' => '2026-04-20',
                'inizio_inserimento' => '2026-02-16',
                'fine_inserimento' => '2026-03-25',
                'stato' => 'chiusa',
                'min_appelli_per_insegnamento' => 1,
                'blocca_conflitto_anno' => true,
                'blocca_conflitto_docente' => true,
                'blocca_conflitto_aula' => true,
            ],
        ]);

        /*
         * Sessione estiva: tutti i sei insegnamenti hanno
         * due appelli. Al 15/07 sono presenti date passate
         * e date future, così il calendario risulta realistico.
         */
        DB::table('appelli')->insert([
            [
                'id_appello' => 1,
                'id_sessione' => 1,
                'id_insegnamento' => 1,
                'id_docente' => 2,
                'id_aula' => 3,
                'data_appello' => '2026-06-22',
                'ora_inizio' => '09:00:00',
                'ora_fine' => '11:00:00',
                'tipologia' => 'Scritto',
                'note' => 'Primo appello di Programmazione Web.',
            ],
            [
                'id_appello' => 2,
                'id_sessione' => 1,
                'id_insegnamento' => 1,
                'id_docente' => 2,
                'id_aula' => 3,
                'data_appello' => '2026-07-20',
                'ora_inizio' => '14:00:00',
                'ora_fine' => '16:00:00',
                'tipologia' => 'Progetto',
                'note' =>
                    'Discussione del progetto e verifica del codice.',
            ],
            [
                'id_appello' => 3,
                'id_sessione' => 1,
                'id_insegnamento' => 2,
                'id_docente' => 2,
                'id_aula' => 2,
                'data_appello' => '2026-06-24',
                'ora_inizio' => '10:00:00',
                'ora_fine' => '12:00:00',
                'tipologia' => 'Scritto + orale',
                'note' => 'Primo appello di Basi di Dati.',
            ],
            [
                'id_appello' => 4,
                'id_sessione' => 1,
                'id_insegnamento' => 2,
                'id_docente' => 2,
                'id_aula' => 1,
                'data_appello' => '2026-07-22',
                'ora_inizio' => '09:00:00',
                'ora_fine' => '11:00:00',
                'tipologia' => 'Scritto',
                'note' => 'Secondo appello di Basi di Dati.',
            ],
            [
                'id_appello' => 5,
                'id_sessione' => 1,
                'id_insegnamento' => 3,
                'id_docente' => 3,
                'id_aula' => 2,
                'data_appello' => '2026-06-26',
                'ora_inizio' => '10:00:00',
                'ora_fine' => '12:00:00',
                'tipologia' => 'Scritto',
                'note' => 'Primo appello di Sistemi Operativi.',
            ],
            [
                'id_appello' => 6,
                'id_sessione' => 1,
                'id_insegnamento' => 3,
                'id_docente' => 3,
                'id_aula' => 1,
                'data_appello' => '2026-07-24',
                'ora_inizio' => '09:00:00',
                'ora_fine' => '11:00:00',
                'tipologia' => 'Orale',
                'note' => 'Secondo appello di Sistemi Operativi.',
            ],
            [
                'id_appello' => 7,
                'id_sessione' => 1,
                'id_insegnamento' => 4,
                'id_docente' => 3,
                'id_aula' => 1,
                'data_appello' => '2026-06-29',
                'ora_inizio' => '09:00:00',
                'ora_fine' => '11:00:00',
                'tipologia' => 'Scritto',
                'note' => 'Primo appello di Analisi Matematica 1.',
            ],
            [
                'id_appello' => 8,
                'id_sessione' => 1,
                'id_insegnamento' => 4,
                'id_docente' => 3,
                'id_aula' => 2,
                'data_appello' => '2026-07-27',
                'ora_inizio' => '14:00:00',
                'ora_fine' => '16:00:00',
                'tipologia' => 'Scritto',
                'note' => 'Secondo appello di Analisi Matematica 1.',
            ],
            [
                'id_appello' => 9,
                'id_sessione' => 1,
                'id_insegnamento' => 5,
                'id_docente' => 4,
                'id_aula' => 1,
                'data_appello' => '2026-07-01',
                'ora_inizio' => '14:00:00',
                'ora_fine' => '16:00:00',
                'tipologia' => 'Orale',
                'note' => 'Primo appello di Economia Aziendale.',
            ],
            [
                'id_appello' => 10,
                'id_sessione' => 1,
                'id_insegnamento' => 5,
                'id_docente' => 4,
                'id_aula' => 2,
                'data_appello' => '2026-07-21',
                'ora_inizio' => '09:00:00',
                'ora_fine' => '11:00:00',
                'tipologia' => 'Orale',
                'note' => 'Secondo appello di Economia Aziendale.',
            ],
            [
                'id_appello' => 11,
                'id_sessione' => 1,
                'id_insegnamento' => 6,
                'id_docente' => 4,
                'id_aula' => 1,
                'data_appello' => '2026-07-03',
                'ora_inizio' => '08:00:00',
                'ora_fine' => '10:00:00',
                'tipologia' => 'Scritto',
                'note' => 'Primo appello di Ricerca Operativa.',
            ],
            [
                'id_appello' => 12,
                'id_sessione' => 1,
                'id_insegnamento' => 6,
                'id_docente' => 4,
                'id_aula' => 3,
                'data_appello' => '2026-07-23',
                'ora_inizio' => '10:00:00',
                'ora_fine' => '12:00:00',
                'tipologia' => 'Laboratorio',
                'note' =>
                    'Secondo appello con esercitazione '
                    . 'in laboratorio.',
            ],

            /*
             * Sessione autunnale: il periodo di inserimento
             * è aperto il 15/07. Tre insegnamenti sono già
             * completi e tre sono ancora da pianificare.
             */
            [
                'id_appello' => 13,
                'id_sessione' => 2,
                'id_insegnamento' => 2,
                'id_docente' => 2,
                'id_aula' => 1,
                'data_appello' => '2026-09-04',
                'ora_inizio' => '09:00:00',
                'ora_fine' => '11:00:00',
                'tipologia' => 'Scritto',
                'note' => 'Appello autunnale di Basi di Dati.',
            ],
            [
                'id_appello' => 14,
                'id_sessione' => 2,
                'id_insegnamento' => 3,
                'id_docente' => 3,
                'id_aula' => 2,
                'data_appello' => '2026-09-05',
                'ora_inizio' => '10:00:00',
                'ora_fine' => '12:00:00',
                'tipologia' => 'Scritto + orale',
                'note' =>
                    'Appello autunnale di Sistemi Operativi.',
            ],
            [
                'id_appello' => 15,
                'id_sessione' => 2,
                'id_insegnamento' => 5,
                'id_docente' => 4,
                'id_aula' => 1,
                'data_appello' => '2026-09-08',
                'ora_inizio' => '14:00:00',
                'ora_fine' => '16:00:00',
                'tipologia' => 'Orale',
                'note' =>
                    'Appello autunnale di Economia Aziendale.',
            ],

            /*
             * Dati storici di una sessione chiusa.
             */
            [
                'id_appello' => 16,
                'id_sessione' => 4,
                'id_insegnamento' => 2,
                'id_docente' => 2,
                'id_aula' => 2,
                'data_appello' => '2026-04-03',
                'ora_inizio' => '09:00:00',
                'ora_fine' => '11:00:00',
                'tipologia' => 'Scritto',
                'note' => 'Appello storico di Basi di Dati.',
            ],
            [
                'id_appello' => 17,
                'id_sessione' => 4,
                'id_insegnamento' => 5,
                'id_docente' => 4,
                'id_aula' => 1,
                'data_appello' => '2026-04-07',
                'ora_inizio' => '14:00:00',
                'ora_fine' => '16:00:00',
                'tipologia' => 'Orale',
                'note' => 'Appello storico di Economia Aziendale.',
            ],
        ]);
    }
}
