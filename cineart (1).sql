-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 21, 2020 at 05:38 PM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cineart`
--

-- --------------------------------------------------------

--
-- Table structure for table `filmovi`
--

CREATE TABLE `filmovi` (
  `ID` int(11) NOT NULL,
  `NAZIV` varchar(200) COLLATE utf8_bin NOT NULL,
  `OPIS` text COLLATE utf8_bin NOT NULL,
  `REDATELJ` varchar(200) COLLATE utf8_bin NOT NULL,
  `ULOGE` text COLLATE utf8_bin NOT NULL,
  `TRAJANJE` int(11) NOT NULL,
  `ZANR` varchar(200) COLLATE utf8_bin NOT NULL,
  `POCETAK` date NOT NULL,
  `SLIKA` varchar(50) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `filmovi`
--

INSERT INTO `filmovi` (`ID`, `NAZIV`, `OPIS`, `REDATELJ`, `ULOGE`, `TRAJANJE`, `ZANR`, `POCETAK`, `SLIKA`) VALUES
(1, 'Terminator: Dark Fate', 'Prošlo je 35 godina od prikazivanja prvog Terminatora, a u novom nastavku gledamo legende iz prvog filma. Serijal se vraća korijenima, ali ima i suvremenu senzibilnost baziranu na kolektivnoj anksioznosti oko umjetne inteligencije.', 'Tim Miller', 'Linda Hamilton, Mackenzie Davis, Edward Furlong, Arnold Schwarzenegger', 128, 'akcija, avantura, SF', '2019-10-31', 'tp.jpg'),
(2, 'Black Widow', 'Following the events of Captain America: Civil War (2016), Natasha Romanoff finds herself alone and forced to confront her past.', 'Cate Shortland', 'Scarlett Johansson, David Harbour, Florence Pugh, Rachel Weisz', 140, 'akcija, avantura, SF', '2020-05-01', 'bwp.jpg'),
(3, '007: No Time To Die', ' James Bond has left active service when his friend, the CIA officer Felix Leiter, enlists his help in the search for a missing scientist.', 'Cary Joji Fukunaga', 'Daniel Craig, Rami Malek, Ana de Armas', 130, 'akcija, drama', '2020-06-03', '007p.jpg'),
(4, 'Marriage Story', 'Charlie Barber (Adam Driver) is a successful theater director in New York City. His theater company is currently producing a play that stars his wife Nicole (Scarlett Johansson), a former teen film actress.', 'Noar Baumback', 'Scarlett Johansson, Adam Driver, Laura Dern, Alan Alda', 136, 'drama', '2020-05-21', 'mmp.png'),
(5, 'Doctor Sleep', 'Doktor Sleep, odnosno dječak Danny Torrance iz Isijavanja, u ovom je filmu četrdesetogodišnjak koji pati od istih demona, alkoholizma i nasilja koji su opsjedali i njegovog oca.', 'Mike Flanagan', 'Ewan McGregor, Rebecca Ferguson, Zahn McClarnon', 152, 'horror', '2019-07-11', 'dsp.jpg'),
(6, 'Star Wars:The Rise Of Skywalker', 'Produkcijska kuća Lucasfilm i redatelj J.J. Abrams ponovno udružuju snage kako bi gledatelje diljem svijeta odveli na epsko putovanje u udaljenu galaksiju uz novi, deveti film Ratovi zvijezda: Uspon Skywalkera. ', 'J.J. Abrams', 'Daisy Ridley, Adam Driver, Mark Hamill', 141, 'akcija, avantura, SF', '2019-12-19', 'swp.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `rezervacije`
--

CREATE TABLE `rezervacije` (
  `ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `TERMIN_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `termin`
--

CREATE TABLE `termin` (
  `ID` int(11) NOT NULL,
  `FILM_ID` int(11) NOT NULL,
  `TIME` time NOT NULL,
  `DATE` date NOT NULL,
  `MJESTA` int(2) NOT NULL DEFAULT 30,
  `FORMAT` varchar(3) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `termin`
--

INSERT INTO `termin` (`ID`, `FILM_ID`, `TIME`, `DATE`, `MJESTA`, `FORMAT`) VALUES
(23, 1, '01:02:00', '2020-05-14', 30, '3D'),
(30, 1, '02:02:00', '0003-01-02', 30, '2D'),
(32, 2, '18:00:00', '2020-05-11', 20, '3D'),
(33, 2, '03:02:00', '2000-12-11', 30, '2D'),
(34, 3, '03:00:00', '2020-02-22', 30, '3D'),
(35, 3, '01:03:00', '2020-02-01', 30, '2D'),
(36, 3, '14:02:00', '2122-02-03', 30, '3D'),
(37, 4, '19:00:00', '2020-02-03', 30, '3D'),
(38, 4, '15:02:00', '2020-03-02', 30, '2D'),
(39, 4, '07:00:00', '1980-02-01', 20, '2D'),
(40, 5, '09:00:00', '2020-03-02', 30, '2D'),
(41, 5, '04:03:00', '2020-06-02', 20, '3D'),
(42, 6, '20:30:00', '2020-03-02', 30, '2D'),
(43, 6, '03:30:00', '2020-03-02', 30, '3D');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `ID` int(11) NOT NULL,
  `NAME` varchar(15) COLLATE utf8_bin NOT NULL,
  `LASTNAME` varchar(15) COLLATE utf8_bin NOT NULL,
  `EMAIL` varchar(20) COLLATE utf8_bin NOT NULL,
  `PASSWORD` varchar(15) COLLATE utf8_bin NOT NULL,
  `ACCESS` varchar(1) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`ID`, `NAME`, `LASTNAME`, `EMAIL`, `PASSWORD`, `ACCESS`) VALUES
(2, 'Luka', 'Mikec', 'lukatoolfan@.com', 'volimtool123', 'k'),
(5, 'Karlo', 'Lehkec', 'beastboycarl@gmail.c', 'hihi123', 'a');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `filmovi`
--
ALTER TABLE `filmovi`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `rezervacije`
--
ALTER TABLE `rezervacije`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `termin`
--
ALTER TABLE `termin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `filmovi`
--
ALTER TABLE `filmovi`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rezervacije`
--
ALTER TABLE `rezervacije`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `termin`
--
ALTER TABLE `termin`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
