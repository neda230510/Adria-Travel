-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 08:35 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `adria_travel`
--

-- --------------------------------------------------------

--
-- Table structure for table `cjenovnik`
--

CREATE TABLE `cjenovnik` (
  `tura_id` int(11) NOT NULL,
  `cijena` decimal(10,2) NOT NULL,
  `popust_djeca` decimal(5,2) DEFAULT 0.00,
  `popust_mladi` decimal(5,2) DEFAULT 0.00,
  `popust_odrasli` decimal(5,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cjenovnik`
--

INSERT INTO `cjenovnik` (`tura_id`, `cijena`, `popust_djeca`, `popust_mladi`, `popust_odrasli`) VALUES
(1, 80.00, 50.00, 20.00, 0.00),
(2, 50.00, 40.00, 15.00, 0.00),
(3, 120.00, 50.00, 25.00, 0.00),
(4, 65.00, 50.00, 20.00, 0.00),
(5, 95.00, 40.00, 25.00, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `grad`
--

CREATE TABLE `grad` (
  `id` int(11) NOT NULL,
  `naziv` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grad`
--

INSERT INTO `grad` (`id`, `naziv`) VALUES
(1, 'Kotor'),
(2, 'Budva'),
(3, 'Bar'),
(4, 'Ulcinj'),
(5, 'Podgorica'),
(6, 'Cetinje'),
(7, 'Virpazar'),
(8, 'Žabljak'),
(9, 'Kolašin'),
(10, 'Pljevlja'),
(11, 'Perast'),
(12, 'Tivat'),
(13, 'Herceg Novi');

-- --------------------------------------------------------

--
-- Table structure for table `kontakt_pitanja`
--

CREATE TABLE `kontakt_pitanja` (
  `id` int(11) NOT NULL,
  `ime_i_prezime` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefon` varchar(30) DEFAULT NULL,
  `naslov` varchar(150) NOT NULL,
  `pitanje` text NOT NULL,
  `datum` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pitanja`
--

CREATE TABLE `pitanja` (
  `id` int(11) NOT NULL,
  `pitanje` varchar(255) NOT NULL,
  `odgovor` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pitanja`
--

INSERT INTO `pitanja` (`id`, `pitanje`, `odgovor`) VALUES
(1, 'Kako mogu rezervisati turu?', 'Izaberite željenu turu i popunite formular za rezervaciju.'),
(2, 'Da li djeca imaju popust?', 'Da, cijene za djecu i mlade prikazane su u cjenovniku svake ture.'),
(3, 'Koliko traju turističke ture?', 'U zavisnosti od odabrane ture, putovanje traje od jednog do tri dana.'),
(4, 'Koje gradove mogu posjetiti?', 'Spisak gradova nalazi se u detaljnom opisu svake turističke ture.'),
(5, 'Kako mogu saznati ukupnu cijenu putovanja?', 'Ukupna cijena automatski se obračunava prilikom popunjavanja formulara za rezervaciju.'),
(6, 'Kako mogu ostaviti recenziju?', 'Na stranici odabrane ture možete ostaviti ocjenu i komentar.');

-- --------------------------------------------------------

--
-- Table structure for table `recenzija`
--

CREATE TABLE `recenzija` (
  `id` int(11) NOT NULL,
  `tura_id` int(11) NOT NULL,
  `ime` varchar(100) NOT NULL,
  `ocjena` int(11) NOT NULL CHECK (`ocjena` between 1 and 5),
  `komentar` text NOT NULL,
  `datum` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recenzija`
--

INSERT INTO `recenzija` (`id`, `tura_id`, `ime`, `ocjena`, `komentar`, `datum`) VALUES
(1, 1, 'Neda', 5, 'super!', '2026-12-06 16:34:25'),
(2, 2, 'Lara', 3, 'Test', '2026-12-06 19:01:39');

-- --------------------------------------------------------

--
-- Table structure for table `rezervacija`
--

CREATE TABLE `rezervacija` (
  `id` int(11) NOT NULL,
  `ime_i_prezime` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefon` varchar(50) NOT NULL,
  `tura_id` int(11) NOT NULL,
  `broj_odraslih` int(11) DEFAULT 0,
  `broj_mladih` int(11) DEFAULT 0,
  `broj_djece` int(11) DEFAULT 0,
  `datum_obilaska` date NOT NULL,
  `poruka` text DEFAULT NULL,
  `ukupna_cijena` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rezervacija`
--

INSERT INTO `rezervacija` (`id`, `ime_i_prezime`, `email`, `telefon`, `tura_id`, `broj_odraslih`, `broj_mladih`, `broj_djece`, `datum_obilaska`, `poruka`, `ukupna_cijena`) VALUES
(1, 'Test Korisnik', 'test@example.com', '000000000', 1, 2, 1, 1, '2026-12-24', 'test', 264.00);

-- --------------------------------------------------------

--
-- Table structure for table `tura_grad`
--

CREATE TABLE `tura_grad` (
  `id_grad` int(11) NOT NULL,
  `id_ture` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tura_grad`
--

INSERT INTO `tura_grad` (`id_grad`, `id_ture`) VALUES
(1, 1),
(1, 4),
(2, 1),
(3, 1),
(4, 1),
(5, 2),
(6, 2),
(7, 2),
(8, 3),
(8, 5),
(9, 3),
(10, 3),
(11, 4),
(12, 4),
(13, 4);

-- --------------------------------------------------------

--
-- Table structure for table `ture`
--

CREATE TABLE `ture` (
  `id` int(11) NOT NULL,
  `naziv` varchar(255) NOT NULL,
  `opis` text DEFAULT NULL,
  `trajanje` varchar(100) DEFAULT NULL,
  `slika` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ture`
--

INSERT INTO `ture` (`id`, `naziv`, `opis`, `trajanje`, `slika`) VALUES
(1, 'Južna tura', 'Upoznajte ljepote crnogorskog primorja, stare gradove i predivne plaže.', '2 dana', 'juzna.jpg'),
(2, 'Centralna tura', 'Istražite kulturno i istorijsko nasljeđe Crne Gore i ljepote Skadarskog jezera.', '1 dan', 'centralna.jpg'),
(3, 'Sjeverna tura', 'Otkrijte planinske vrhove, prirodna jezera i netaknutu prirodu sjevera Crne Gore.', '3 dana', 'sjeverna.jpg'),
(4, 'Bokokotorska tura', 'Upoznajte ljepote Bokokotorskog zaliva, istorijske gradove, kamene ulice i predivne pejzaže crnogorskog primorja.', '1 dan', 'boka.jpg'),
(5, 'Avanturistička tura', 'Doživite nezaboravnu avanturu kroz planinske predjele Durmitora, kanjon Tare i predivno Crno jezero.', '2 dana', 'avantura.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cjenovnik`
--
ALTER TABLE `cjenovnik`
  ADD PRIMARY KEY (`tura_id`);

--
-- Indexes for table `grad`
--
ALTER TABLE `grad`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kontakt_pitanja`
--
ALTER TABLE `kontakt_pitanja`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pitanja`
--
ALTER TABLE `pitanja`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recenzija`
--
ALTER TABLE `recenzija`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tura_id` (`tura_id`);

--
-- Indexes for table `rezervacija`
--
ALTER TABLE `rezervacija`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tura_id` (`tura_id`);

--
-- Indexes for table `tura_grad`
--
ALTER TABLE `tura_grad`
  ADD PRIMARY KEY (`id_grad`,`id_ture`),
  ADD KEY `id_ture` (`id_ture`);

--
-- Indexes for table `ture`
--
ALTER TABLE `ture`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `grad`
--
ALTER TABLE `grad`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `kontakt_pitanja`
--
ALTER TABLE `kontakt_pitanja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pitanja`
--
ALTER TABLE `pitanja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `recenzija`
--
ALTER TABLE `recenzija`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rezervacija`
--
ALTER TABLE `rezervacija`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ture`
--
ALTER TABLE `ture`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cjenovnik`
--
ALTER TABLE `cjenovnik`
  ADD CONSTRAINT `cjenovnik_ibfk_1` FOREIGN KEY (`tura_id`) REFERENCES `ture` (`id`);

--
-- Constraints for table `recenzija`
--
ALTER TABLE `recenzija`
  ADD CONSTRAINT `recenzija_ibfk_1` FOREIGN KEY (`tura_id`) REFERENCES `ture` (`id`);

--
-- Constraints for table `rezervacija`
--
ALTER TABLE `rezervacija`
  ADD CONSTRAINT `rezervacija_ibfk_1` FOREIGN KEY (`tura_id`) REFERENCES `ture` (`id`);

--
-- Constraints for table `tura_grad`
--
ALTER TABLE `tura_grad`
  ADD CONSTRAINT `tura_grad_ibfk_1` FOREIGN KEY (`id_grad`) REFERENCES `grad` (`id`),
  ADD CONSTRAINT `tura_grad_ibfk_2` FOREIGN KEY (`id_ture`) REFERENCES `ture` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
