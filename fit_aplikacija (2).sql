-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 15, 2026 at 12:58 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fit_aplikacija`
--

-- --------------------------------------------------------

--
-- Table structure for table `dobavljac`
--

CREATE TABLE `dobavljac` (
  `id_dobavljaca` varchar(20) NOT NULL,
  `naziv` varchar(20) NOT NULL,
  `adresa` varchar(30) NOT NULL,
  `broj_telefona` int(11) NOT NULL,
  `email_adresa` varchar(30) NOT NULL,
  `ziro_racun` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dobavljac`
--

INSERT INTO `dobavljac` (`id_dobavljaca`, `naziv`, `adresa`, `broj_telefona`, `email_adresa`, `ziro_racun`) VALUES
('D1', 'FitMealKitchen', 'Kralja Petra 4', 641234567, 'info@fitmeal.rs', 345749372);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id_feedback` varchar(20) NOT NULL,
  `id_izvestaja` varchar(20) NOT NULL,
  `komentar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id_feedback`, `id_izvestaja`, `komentar`) VALUES
('F1', 'I1', 'Hvala na jasno popunjenom izveštaju. Detaljna analiza u vidu PDF fajla te čeka na mail adresi'),
('F2', 'I2', 'Odličan posao, samo tako nastavi! Dalje instrukcije stižu na mail adresu u vidu PDF fajla');

-- --------------------------------------------------------

--
-- Table structure for table `izvestaj`
--

CREATE TABLE `izvestaj` (
  `id_izvestaja` varchar(20) NOT NULL,
  `id_klijenta` varchar(20) NOT NULL,
  `tezina` decimal(10,0) NOT NULL,
  `datum` date NOT NULL,
  `napredak` text NOT NULL,
  `komentar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jelovnik`
--

CREATE TABLE `jelovnik` (
  `id_jelovnika` varchar(20) NOT NULL,
  `id_klijenta` varchar(20) NOT NULL,
  `id_specijaliste` varchar(20) NOT NULL,
  `datum_izrade` date NOT NULL,
  `opis` varchar(100) NOT NULL,
  `cena` int(11) NOT NULL,
  `id_tip_jelovnika` varchar(20) NOT NULL,
  `pdf_fajl` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `klijent`
--

CREATE TABLE `klijent` (
  `id_klijenta` varchar(20) NOT NULL,
  `ime_i_prezime` varchar(50) NOT NULL,
  `datum_rodjenja` date NOT NULL,
  `adresa_stanovanja` varchar(50) NOT NULL,
  `broj_telefona` int(11) NOT NULL,
  `email_adresa` varchar(100) NOT NULL,
  `datum_registracije` date NOT NULL,
  `ciljevi` varchar(100) NOT NULL,
  `lozinka` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `klijent_info`
--

CREATE TABLE `klijent_info` (
  `id_info` varchar(20) NOT NULL,
  `id_klijenta` varchar(20) NOT NULL,
  `alergeni` text NOT NULL,
  `preferencije` text NOT NULL,
  `slike` blob NOT NULL,
  `obimi` decimal(10,0) NOT NULL,
  `kilaza` decimal(10,0) NOT NULL,
  `visina` decimal(10,0) NOT NULL,
  `procenat_masti` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `narudzbenica`
--

CREATE TABLE `narudzbenica` (
  `id_narudzbenice` varchar(20) NOT NULL,
  `id_klijenta` varchar(20) NOT NULL,
  `id_jelovnika` varchar(20) NOT NULL,
  `datum_porudzbine` date NOT NULL,
  `period_dostave` set('7dana','14dana','','') NOT NULL,
  `ukupna_cena` int(11) NOT NULL,
  `id_dobavljaca` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `placanje_programa`
--

CREATE TABLE `placanje_programa` (
  `id_placanja` varchar(11) NOT NULL,
  `id_klijenta` varchar(20) NOT NULL,
  `id_programa` varchar(20) NOT NULL,
  `iznos` decimal(10,0) NOT NULL,
  `datum` date NOT NULL,
  `nacin_placanja` set('Visa','Mastercard','DinaCard','PayPal') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plan_treninga`
--

CREATE TABLE `plan_treninga` (
  `id_plana` varchar(20) NOT NULL,
  `id_klijenta` varchar(20) NOT NULL,
  `id_specijaliste` varchar(20) NOT NULL,
  `id_programa` varchar(20) NOT NULL,
  `datum_izrade` date NOT NULL,
  `naziv` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `program`
--

CREATE TABLE `program` (
  `id_programa` varchar(20) NOT NULL,
  `naziv` varchar(100) NOT NULL,
  `cena` int(11) NOT NULL,
  `pdf_fajl` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program`
--

INSERT INTO `program` (`id_programa`, `naziv`, `cena`, `pdf_fajl`) VALUES
('PR0', 'Oblikovanje i tonus', 3500, 'oblikovanje.pdf'),
('PR1', 'Mršavljenje i sagorevanje\r\n', 3500, 'mrsavljenje.pdf'),
('PR2', 'Povećanje mišićne mase', 3000, 'povecanje.pdf'),
('PR3', 'Kondicija i izdržljivost', 3000, 'kondicija.pdf'),
('PR5', 'Snaga i funkcionalnost', 4000, 'snaga.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `tip_jelovnika`
--

CREATE TABLE `tip_jelovnika` (
  `id_tip_jelovnika` varchar(20) NOT NULL,
  `naziv` varchar(100) NOT NULL,
  `kalorije` set('1200','1500','1800','2000','2500') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tip_jelovnika`
--

INSERT INTO `tip_jelovnika` (`id_tip_jelovnika`, `naziv`, `kalorije`) VALUES
('TJ1', 'Oblikovanje i tonus', '1500'),
('TJ2', 'Mršavljenje i sagorevanje', '1200'),
('TJ3', 'Povećanje mišićne mase', '1800'),
('TJ4', 'Kondicija i izdržljivost', '2500'),
('TJ5', 'Snaga i funkcionalnost\r\n', '1500');

-- --------------------------------------------------------

--
-- Table structure for table `trener_nutricionista`
--

CREATE TABLE `trener_nutricionista` (
  `id_specijaliste` varchar(20) NOT NULL,
  `ime_i_prezime` varchar(20) NOT NULL,
  `specijalizacija` set('trener','nutricionista','','') NOT NULL,
  `email_adresa` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trener_nutricionista`
--

INSERT INTO `trener_nutricionista` (`id_specijaliste`, `ime_i_prezime`, `specijalizacija`, `email_adresa`) VALUES
('N1', 'Nikolina Stakic', 'nutricionista', 'nikolinas@gmail.com'),
('N2', 'Aleksandar Petrovic', 'nutricionista', 'aleksandarp@gmail.co'),
('N3', 'Sofija Markovic', 'nutricionista', 'sofijam@gmail.com'),
('T1', 'Marko Andric', 'trener', 'marko@gmail.com'),
('T2', 'Ana Maricic', 'trener', 'anam@gmail.com'),
('T3', 'Viktor Djuricic', 'trener', 'viktordj@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dobavljac`
--
ALTER TABLE `dobavljac`
  ADD PRIMARY KEY (`id_dobavljaca`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id_feedback`);

--
-- Indexes for table `izvestaj`
--
ALTER TABLE `izvestaj`
  ADD PRIMARY KEY (`id_izvestaja`);

--
-- Indexes for table `jelovnik`
--
ALTER TABLE `jelovnik`
  ADD PRIMARY KEY (`id_jelovnika`);

--
-- Indexes for table `klijent`
--
ALTER TABLE `klijent`
  ADD PRIMARY KEY (`id_klijenta`);

--
-- Indexes for table `klijent_info`
--
ALTER TABLE `klijent_info`
  ADD PRIMARY KEY (`id_info`);

--
-- Indexes for table `narudzbenica`
--
ALTER TABLE `narudzbenica`
  ADD PRIMARY KEY (`id_narudzbenice`);

--
-- Indexes for table `placanje_programa`
--
ALTER TABLE `placanje_programa`
  ADD PRIMARY KEY (`id_placanja`);

--
-- Indexes for table `plan_treninga`
--
ALTER TABLE `plan_treninga`
  ADD PRIMARY KEY (`id_plana`);

--
-- Indexes for table `program`
--
ALTER TABLE `program`
  ADD PRIMARY KEY (`id_programa`);

--
-- Indexes for table `tip_jelovnika`
--
ALTER TABLE `tip_jelovnika`
  ADD PRIMARY KEY (`id_tip_jelovnika`);

--
-- Indexes for table `trener_nutricionista`
--
ALTER TABLE `trener_nutricionista`
  ADD PRIMARY KEY (`id_specijaliste`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
