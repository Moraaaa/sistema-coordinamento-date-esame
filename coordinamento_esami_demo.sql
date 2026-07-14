-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Creato il: Lug 14, 2026 alle 18:10
-- Versione del server: 10.4.32-MariaDB
-- Versione PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coordinamento_esami_demo`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `appelli`
--

CREATE TABLE `appelli` (
  `id_appello` int(10) UNSIGNED NOT NULL,
  `id_sessione` int(10) UNSIGNED NOT NULL,
  `id_insegnamento` int(10) UNSIGNED NOT NULL,
  `id_docente` int(10) UNSIGNED NOT NULL,
  `id_aula` int(10) UNSIGNED NOT NULL,
  `data_appello` date NOT NULL,
  `ora_inizio` time NOT NULL,
  `ora_fine` time NOT NULL,
  `tipologia` varchar(30) NOT NULL DEFAULT 'Scritto',
  `note` varchar(300) DEFAULT NULL,
  `data_creazione` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_modifica` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dump dei dati per la tabella `appelli`
--

INSERT INTO `appelli` (`id_appello`, `id_sessione`, `id_insegnamento`, `id_docente`, `id_aula`, `data_appello`, `ora_inizio`, `ora_fine`, `tipologia`, `note`, `data_creazione`, `data_modifica`) VALUES
(1, 1, 1, 2, 3, '2026-06-22', '09:00:00', '11:00:00', 'Scritto', 'Primo appello di Programmazione Web.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(2, 1, 1, 2, 3, '2026-07-20', '14:00:00', '16:00:00', 'Progetto', 'Discussione del progetto e verifica del codice.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(3, 1, 2, 2, 2, '2026-06-24', '10:00:00', '12:00:00', 'Scritto + orale', 'Primo appello di Basi di Dati.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(4, 1, 2, 2, 1, '2026-07-22', '09:00:00', '11:00:00', 'Scritto', 'Secondo appello di Basi di Dati.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(5, 1, 3, 3, 2, '2026-06-26', '10:00:00', '12:00:00', 'Scritto', 'Primo appello di Sistemi Operativi.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(6, 1, 3, 3, 1, '2026-07-24', '09:00:00', '11:00:00', 'Orale', 'Secondo appello di Sistemi Operativi.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(7, 1, 4, 3, 1, '2026-06-29', '09:00:00', '11:00:00', 'Scritto', 'Primo appello di Analisi Matematica 1.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(8, 1, 4, 3, 2, '2026-07-27', '14:00:00', '16:00:00', 'Scritto', 'Secondo appello di Analisi Matematica 1.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(9, 1, 5, 4, 1, '2026-07-01', '14:00:00', '16:00:00', 'Orale', 'Primo appello di Economia Aziendale.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(10, 1, 5, 4, 2, '2026-07-21', '09:00:00', '11:00:00', 'Orale', 'Secondo appello di Economia Aziendale.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(11, 1, 6, 4, 1, '2026-07-03', '08:00:00', '10:00:00', 'Scritto', 'Primo appello di Ricerca Operativa.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(12, 1, 6, 4, 3, '2026-07-23', '10:00:00', '12:00:00', 'Laboratorio', 'Secondo appello con esercitazione in laboratorio.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(13, 2, 2, 2, 1, '2026-09-04', '09:00:00', '11:00:00', 'Scritto', 'Appello autunnale di Basi di Dati.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(14, 2, 3, 3, 2, '2026-09-05', '10:00:00', '12:00:00', 'Scritto + orale', 'Appello autunnale di Sistemi Operativi.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(15, 2, 5, 4, 1, '2026-09-08', '14:00:00', '16:00:00', 'Orale', 'Appello autunnale di Economia Aziendale.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(16, 4, 2, 2, 2, '2026-04-03', '09:00:00', '11:00:00', 'Scritto', 'Appello storico di Basi di Dati.', '2026-07-13 17:11:06', '2026-07-13 17:11:06'),
(17, 4, 5, 4, 1, '2026-04-07', '14:00:00', '16:00:00', 'Orale', 'Appello storico di Economia Aziendale.', '2026-07-13 17:11:06', '2026-07-13 17:11:06');

-- --------------------------------------------------------

--
-- Struttura della tabella `aule`
--

CREATE TABLE `aule` (
  `id_aula` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `edificio` varchar(100) DEFAULT NULL,
  `capienza` int(11) NOT NULL,
  `note` varchar(300) DEFAULT NULL,
  `attiva` tinyint(1) NOT NULL DEFAULT 1
) ;

--
-- Dump dei dati per la tabella `aule`
--

INSERT INTO `aule` (`id_aula`, `nome`, `edificio`, `capienza`, `note`, `attiva`) VALUES
(1, 'Aula A1', 'Edificio Centrale', 120, 'Aula grande per esami scritti.', 1),
(2, 'Aula B2', 'Edificio Nord', 80, 'Aula media per scritti e orali.', 1),
(3, 'Laboratorio L1', 'Edificio Laboratori', 40, 'Laboratorio informatico con postazioni PC.', 1);

-- --------------------------------------------------------

--
-- Struttura della tabella `corsi_studio`
--

CREATE TABLE `corsi_studio` (
  `id_corso` int(10) UNSIGNED NOT NULL,
  `nome` varchar(150) NOT NULL,
  `descrizione` varchar(500) DEFAULT NULL,
  `attivo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dump dei dati per la tabella `corsi_studio`
--

INSERT INTO `corsi_studio` (`id_corso`, `nome`, `descrizione`, `attivo`) VALUES
(1, 'Ingegneria Informatica', 'Corso di laurea orientato allo sviluppo software, basi di dati, sistemi operativi e tecnologie web.', 1),
(2, 'Ingegneria Gestionale', 'Corso di laurea orientato alla gestione dei processi aziendali, economia e ottimizzazione.', 1);

-- --------------------------------------------------------

--
-- Struttura della tabella `docente_insegnamento`
--

CREATE TABLE `docente_insegnamento` (
  `id_associazione` int(10) UNSIGNED NOT NULL,
  `id_docente` int(10) UNSIGNED NOT NULL,
  `id_insegnamento` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dump dei dati per la tabella `docente_insegnamento`
--

INSERT INTO `docente_insegnamento` (`id_associazione`, `id_docente`, `id_insegnamento`) VALUES
(1, 2, 1),
(2, 2, 2),
(3, 3, 3),
(4, 3, 4),
(5, 4, 5),
(6, 4, 6);

-- --------------------------------------------------------

--
-- Struttura della tabella `insegnamenti`
--

CREATE TABLE `insegnamenti` (
  `id_insegnamento` int(10) UNSIGNED NOT NULL,
  `id_corso` int(10) UNSIGNED NOT NULL,
  `nome` varchar(150) NOT NULL,
  `anno` tinyint(3) UNSIGNED NOT NULL,
  `semestre` tinyint(3) UNSIGNED NOT NULL,
  `cfu` tinyint(3) UNSIGNED NOT NULL,
  `attivo` tinyint(1) NOT NULL DEFAULT 1
) ;

--
-- Dump dei dati per la tabella `insegnamenti`
--

INSERT INTO `insegnamenti` (`id_insegnamento`, `id_corso`, `nome`, `anno`, `semestre`, `cfu`, `attivo`) VALUES
(1, 1, 'Programmazione Web', 3, 2, 6, 1),
(2, 1, 'Basi di Dati', 2, 1, 9, 1),
(3, 1, 'Sistemi Operativi', 3, 1, 9, 1),
(4, 1, 'Analisi Matematica 1', 1, 1, 9, 1),
(5, 2, 'Economia Aziendale', 1, 1, 6, 1),
(6, 2, 'Ricerca Operativa', 2, 2, 6, 1);

-- --------------------------------------------------------

--
-- Struttura della tabella `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dump dei dati per la tabella `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_07_13_000001_create_utenti_table', 1),
(2, '2026_07_13_000002_create_corsi_studio_table', 1),
(3, '2026_07_13_000003_create_insegnamenti_table', 1),
(4, '2026_07_13_000004_create_aule_table', 1),
(5, '2026_07_13_000005_create_sessioni_esame_table', 1),
(6, '2026_07_13_000006_create_docente_insegnamento_table', 1),
(7, '2026_07_13_000007_create_appelli_table', 1);

-- --------------------------------------------------------

--
-- Struttura della tabella `sessioni_esame`
--

CREATE TABLE `sessioni_esame` (
  `id_sessione` int(10) UNSIGNED NOT NULL,
  `nome` varchar(150) NOT NULL,
  `data_inizio` date NOT NULL,
  `data_fine` date NOT NULL,
  `inizio_inserimento` date NOT NULL,
  `fine_inserimento` date NOT NULL,
  `stato` enum('programmata','attiva','chiusa') NOT NULL DEFAULT 'programmata',
  `min_appelli_per_insegnamento` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `blocca_conflitto_anno` tinyint(1) NOT NULL DEFAULT 1,
  `blocca_conflitto_docente` tinyint(1) NOT NULL DEFAULT 1,
  `blocca_conflitto_aula` tinyint(1) NOT NULL DEFAULT 1
) ;

--
-- Dump dei dati per la tabella `sessioni_esame`
--

INSERT INTO `sessioni_esame` (`id_sessione`, `nome`, `data_inizio`, `data_fine`, `inizio_inserimento`, `fine_inserimento`, `stato`, `min_appelli_per_insegnamento`, `blocca_conflitto_anno`, `blocca_conflitto_docente`, `blocca_conflitto_aula`) VALUES
(1, 'Sessione Estiva 2026', '2026-06-15', '2026-07-31', '2026-05-01', '2026-06-14', 'attiva', 2, 1, 1, 1),
(2, 'Sessione Autunnale 2026', '2026-09-01', '2026-09-30', '2026-06-15', '2026-08-25', 'attiva', 1, 0, 1, 1),
(3, 'Sessione Invernale 2027', '2027-01-18', '2027-02-28', '2026-11-02', '2027-01-10', 'programmata', 2, 1, 1, 1),
(4, 'Sessione Primaverile 2026', '2026-04-01', '2026-04-20', '2026-02-16', '2026-03-25', 'chiusa', 1, 1, 1, 1);

-- --------------------------------------------------------

--
-- Struttura della tabella `utenti`
--

CREATE TABLE `utenti` (
  `id_utente` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cognome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `ruolo` enum('admin','docente') NOT NULL,
  `attivo` tinyint(1) NOT NULL DEFAULT 1,
  `data_creazione` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dump dei dati per la tabella `utenti`
--

INSERT INTO `utenti` (`id_utente`, `nome`, `cognome`, `email`, `password_hash`, `ruolo`, `attivo`, `data_creazione`) VALUES
(1, 'Admin', 'Sistema', 'admin@uni.it', '$2y$12$zz0gQLokotzk1mC6YOLrVOaRKiCQs1sXZk/qtqeeuMs1eLSik6N46', 'admin', 1, '2026-07-13 17:11:06'),
(2, 'Mario', 'Rossi', 'mario.rossi@uni.it', '$2y$12$zz0gQLokotzk1mC6YOLrVOaRKiCQs1sXZk/qtqeeuMs1eLSik6N46', 'docente', 1, '2026-07-13 17:11:06'),
(3, 'Luca', 'Bianchi', 'luca.bianchi@uni.it', '$2y$12$zz0gQLokotzk1mC6YOLrVOaRKiCQs1sXZk/qtqeeuMs1eLSik6N46', 'docente', 1, '2026-07-13 17:11:06'),
(4, 'Anna', 'Verdi', 'anna.verdi@uni.it', '$2y$12$zz0gQLokotzk1mC6YOLrVOaRKiCQs1sXZk/qtqeeuMs1eLSik6N46', 'docente', 1, '2026-07-13 17:11:06');

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `appelli`
--
ALTER TABLE `appelli`
  ADD PRIMARY KEY (`id_appello`),
  ADD KEY `fk_appelli_insegnamento` (`id_insegnamento`),
  ADD KEY `idx_appelli_sessione` (`id_sessione`),
  ADD KEY `idx_appelli_data` (`data_appello`),
  ADD KEY `idx_appelli_docente_data` (`id_docente`,`data_appello`),
  ADD KEY `idx_appelli_aula_data` (`id_aula`,`data_appello`);

--
-- Indici per le tabelle `aule`
--
ALTER TABLE `aule`
  ADD PRIMARY KEY (`id_aula`);

--
-- Indici per le tabelle `corsi_studio`
--
ALTER TABLE `corsi_studio`
  ADD PRIMARY KEY (`id_corso`);

--
-- Indici per le tabelle `docente_insegnamento`
--
ALTER TABLE `docente_insegnamento`
  ADD PRIMARY KEY (`id_associazione`),
  ADD UNIQUE KEY `uq_docente_insegnamento` (`id_docente`,`id_insegnamento`),
  ADD KEY `fk_associazione_insegnamento` (`id_insegnamento`);

--
-- Indici per le tabelle `insegnamenti`
--
ALTER TABLE `insegnamenti`
  ADD PRIMARY KEY (`id_insegnamento`),
  ADD KEY `idx_insegnamenti_corso_anno` (`id_corso`,`anno`);

--
-- Indici per le tabelle `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indici per le tabelle `sessioni_esame`
--
ALTER TABLE `sessioni_esame`
  ADD PRIMARY KEY (`id_sessione`);

--
-- Indici per le tabelle `utenti`
--
ALTER TABLE `utenti`
  ADD PRIMARY KEY (`id_utente`),
  ADD UNIQUE KEY `utenti_email_unique` (`email`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `appelli`
--
ALTER TABLE `appelli`
  MODIFY `id_appello` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la tabella `aule`
--
ALTER TABLE `aule`
  MODIFY `id_aula` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la tabella `corsi_studio`
--
ALTER TABLE `corsi_studio`
  MODIFY `id_corso` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT per la tabella `docente_insegnamento`
--
ALTER TABLE `docente_insegnamento`
  MODIFY `id_associazione` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT per la tabella `insegnamenti`
--
ALTER TABLE `insegnamenti`
  MODIFY `id_insegnamento` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la tabella `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT per la tabella `sessioni_esame`
--
ALTER TABLE `sessioni_esame`
  MODIFY `id_sessione` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la tabella `utenti`
--
ALTER TABLE `utenti`
  MODIFY `id_utente` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per la tabella `appelli`
--
ALTER TABLE `appelli`
  ADD CONSTRAINT `fk_appelli_aula` FOREIGN KEY (`id_aula`) REFERENCES `aule` (`id_aula`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_appelli_docente` FOREIGN KEY (`id_docente`) REFERENCES `utenti` (`id_utente`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_appelli_insegnamento` FOREIGN KEY (`id_insegnamento`) REFERENCES `insegnamenti` (`id_insegnamento`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_appelli_sessione` FOREIGN KEY (`id_sessione`) REFERENCES `sessioni_esame` (`id_sessione`) ON UPDATE CASCADE;

--
-- Limiti per la tabella `docente_insegnamento`
--
ALTER TABLE `docente_insegnamento`
  ADD CONSTRAINT `fk_associazione_docente` FOREIGN KEY (`id_docente`) REFERENCES `utenti` (`id_utente`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_associazione_insegnamento` FOREIGN KEY (`id_insegnamento`) REFERENCES `insegnamenti` (`id_insegnamento`) ON UPDATE CASCADE;

--
-- Limiti per la tabella `insegnamenti`
--
ALTER TABLE `insegnamenti`
  ADD CONSTRAINT `fk_insegnamenti_corsi` FOREIGN KEY (`id_corso`) REFERENCES `corsi_studio` (`id_corso`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
