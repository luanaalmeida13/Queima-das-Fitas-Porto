-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2026 at 07:23 PM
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
-- Database: `queima_das_fitas`
--

-- --------------------------------------------------------

--
-- Table structure for table `artist`
--

CREATE TABLE `artist` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `genre` varchar(80) DEFAULT NULL,
  `country` varchar(80) DEFAULT NULL,
  `biography` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `state` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `artist`
--

INSERT INTO `artist` (`id`, `name`, `genre`, `country`, `biography`, `image`, `state`) VALUES
(1, 'MC Melody', 'POP / Funk ', 'Brasil', 'Cantora brasileira que ficou conhecida ainda em criança e cresceu com o olhar do público em cima dela, o que mostra a sua evolução ao longo dos anos.', 'images/artists/mcmelody.jpg', 1),
(2, 'The Neighbourhood', 'Rock Alternativo', 'Estados Unidos', 'Banda americana formada na Califórnia, conhecida pela música que mistura rock alternativo, pop e influências de R&B.', 'images/artists/the neighbourhood.jpg', 1),
(3, 'Metallica', 'Metal Pesado', 'Estados Unidos', 'Banda americana formada na Califórnia, conhecida pelo som pesado e pela enorme influência no desenvolvimento do thrash metal.', 'images/artists/metallica.jpg', 1),
(4, 'Sabrina Carpenter', 'POP', 'Estados Unidos', 'Cantora e atriz americana que ganhou popularidade através da Disney e construiu uma carreira musical.', 'images/artists/sabrinacarpenter.jpg', 1),
(5, 'Bryan Adams', 'POP rock ', 'Canadá', 'Cantor e compositor canadiano conhecido pelas suas baladas rock e pela voz marcante, tendo conquistado fama mundial nos anos 80.', 'images\\artists\\bryanadams.jpg', 1),
(6, 'Bruno Mars', 'POP / R&B', 'Estados Unidos', 'Cantor americano conhecido pelos temas cativantes de pop, R&B e funk, bem como pelas suas atuações cheias de energia.', 'images/artists/brunomars.jpg', 1),
(7, 'Billie Eilish', 'Pop Alternativo', 'Estados Unidos', 'Cantora americana conhecida pelo estilo único e pelo som pop sombrio e intimista, tendo conquistado fama ainda muito jovem.', 'images/artists/billieeilish.jpg', 1),
(8, 'Tame Impala', 'Rock Alternativo', 'Austrália', 'Projeto musical australiano liderado por Kevin Parker, conhecido pelo som que mistura rock e música eletrónica.', 'images/artists/tameimpala.jpg', 1),
(9, 'Scorpions', 'Rock Pesado', 'Alemanha', 'Banda alemã conhecida pelo rock pesado e pelas famosas baladas, tendo conquistado sucesso mundial ao longo de várias décadas.', 'images/artists/scorpions.jpg', 1),
(10, 'The Weeknd', 'R&B Alternativo / POP', 'Canadá', 'Cantor canadiano conhecido pela voz suave e pela mistura de R&B, pop e música eletrónica.', 'images\\artists\\theweeknd.jpg', 1),
(11, 'Frank Ocean', 'R&B Alternativo', 'Estados Unidos', 'Cantor americano reconhecido pelas letras emotivas e pela mistura única entre R&B e música alternativa.', 'images/artists/frankocean.jpg', 1),
(12, 'Maroon 5', 'POP Rock', 'Estados Unidos', 'Banda americana conhecida pelos temas pop rock cativantes e pela forte presença nas tabelas musicais internacionais.', 'images/artists/maroon5.jpg', 1),
(13, 'NAPA', 'Rock Indie', 'Portugal', 'Banda portuguesa conhecida pelo indie e pelo estilo contemporâneo, tendo ganho destaque na música nacional.', 'images/artists/NAPA.jpg', 1),
(14, 'Lady Gaga', 'Electropop', 'Estados Unidos', 'Cantora americana conhecida pelo seu estilo e pela música pop marcante, tornando-se uma das maiores estrelas mundiais do género.', 'images/artists/ladygaga.jpg\r\n', 1),
(15, 'Linkin Park', 'Metal Alternativo', 'Estados Unidos', 'Banda americana formada em 1996, conhecida por misturar rock e rap, tendo conquistado o mundo com o álbum Hybrid Theory.', 'images/artists/linkinpark.jpg', 1),
(16, 'Daft Punk', 'Música Eletrónica', 'França', 'Duo francês conhecido pela música eletrónica e pelo estilo futurista, com uma enorme influência na música de dança e pop a nível mundial.', 'images/artists/daftpunk.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `date_time` datetime NOT NULL,
  `location` varchar(200) NOT NULL,
  `event_type_id` tinyint(3) UNSIGNED NOT NULL,
  `tent_id` int(10) UNSIGNED DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `state` int(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`id`, `name`, `description`, `date_time`, `location`, `event_type_id`, `tent_id`, `image`, `state`) VALUES
(1, 'Serenata Monumental', 'A Serenata Monumental da Queima das Fitas do Porto é uma das tradições mais emblemáticas, com atuações de fado e música académica junto à Torre dos Clérigos.', '2026-05-03 22:00:00', 'Praça dos Leões, Porto', 1, NULL, 'images/events/serenata.jpg', 1),
(2, 'Cortejo Académico', 'Grande desfile das tunas e estudantes das diversas faculdades da Universidade do Porto pelas ruas da cidade.', '2026-05-09 15:00:00', 'Avenida dos Aliados, Porto', 1, NULL, 'images/events/cortejo.jpg', 1),
(3, 'Missa da Bênção das Pastas', 'Cerimónia religiosa e académica que marca simbolicamente o início dos preparativos para as provas finais.', '2026-05-04 10:00:00', 'Igreja de Santo Ildefonso, Porto', 1, NULL, 'images/events/bencaoDasPastas.jpg', 1),
(4, 'Concerto de Abertura – MC Melody', 'Grande concerto de abertura da Queima das Fitas 2026 com MC Melody.', '2026-05-03 23:30:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertomelody.jpg', 1),
(5, 'Noite Alternativa – The Neighbourhood', 'Uma noite de rock alternativo com The Neighbourhood.', '2026-05-04 23:00:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertotheneighbourhood.jpg', 1),
(6, 'Noite de Metal Pesado – Metallica', 'Uma noite com os lendários Metallica.', '2026-05-05 23:30:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertometallica.jpg', 1),
(7, 'Noite POP – Sabrina Carpenter e Bruno Mars', 'Duplo concerto com Sabrina Carpenter e Bruno Mars.', '2026-05-06 22:30:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertosabrinaebruno.jpg', 1),
(8, 'Noite Alternativa – Bryan Adams e Billie Eilish', 'Uma noite que cruza o rock clássico com o pop alternativo.', '2026-05-07 22:00:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertobryanebillie.jpg', 1),
(9, 'Concerto de Encerramento – Tame Impala', 'Grande final da Queima das Fitas 2026 com Tame Impala.', '2026-05-08 23:00:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertotameimpala.jpg', 1),
(10, 'Exposição de Arte – \"Porto em Fita\"', 'Exposição coletiva de alunos da FBAUP que retrata o espírito académico portuense.', '2026-05-03 10:00:00', 'Barraca da FBAUP', 3, 2, 'images/events/exposicaoarte.jpg', 1),
(11, 'Workshop de Fotografia', 'Workshop prático de fotografia de rua e documentalismo.', '2026-05-04 14:00:00', 'Barraca da FBAUP', 3, 2, 'images/events/workshopfotografia.jpg', 1),
(12, 'Concerto de Câmara – Orquestra do Norte', 'Programa de música de câmara com a Orquestra do Norte.', '2026-05-05 18:00:00', 'Salão Nobre da Reitoria da UP', 3, NULL, 'images\\events\\orquestradonorte.jpg', 1),
(13, 'Debate Académico – \"A Universidade do Futuro\"', 'Debate aberto com académicos e estudantes sobre o ensino superior em Portugal.', '2026-05-06 16:00:00', 'Barraca da FDUP', 3, 4, 'images/events/debateacademico.jpg', 1),
(14, 'Torneio de Valorant Inter-Faculdades', 'Competição de Valorant entre equipas das várias faculdades. Mostra o teu jogo e representa a tua faculdade no maior torneio da Queima.', '2026-05-07 18:00:00', 'Super Bock Arena – Pavilhão Rosa Mota, Porto', 3, NULL, 'images/events/torneiovalorant.jpg', 1),
(15, 'Noite R&B – The Weeknd', 'Uma noite intensa com The Weeknd e os seus maiores êxitos.', '2026-05-04 22:30:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertotheweeknd.jpg', 1),
(16, 'Noite Soul – Frank Ocean', 'Frank Ocean traz ao palco os seus maiores sucessos de R&B e soul.', '2026-05-05 21:00:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertofrankocean.jpg', 1),
(17, 'Noite Pop Rock – Maroon 5', 'Maroon 5 traz os maiores hits do pop rock internacional.', '2026-05-06 21:00:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertomaroon5.jpg', 1),
(18, 'Concerto NAPA', 'NAPA representa o indie português no maior palco da Queima.', '2026-05-07 20:00:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertonapa.jpg', 1),
(19, 'Noite Pop – Lady Gaga', 'Lady Gaga apresenta um espectáculo único cheio de energia.', '2026-05-03 21:00:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertoladygaga.jpg', 1),
(20, 'Noite Rock – Linkin Park', 'Linkin Park revisita os clássicos do metal e do rock alternativo.', '2026-05-08 21:00:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertolinkinpark.jpg', 1),
(21, 'Noite Eletrónica – Daft Punk', 'Uma noite eletrónica inesquecível com Daft Punk.', '2026-05-09 23:00:00', 'Palco Principal – Parque da Cidade', 2, NULL, 'images/events/concertodaftpunk.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `event_artist`
--

CREATE TABLE `event_artist` (
  `event_id` int(10) UNSIGNED NOT NULL,
  `artist_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_artist`
--

INSERT INTO `event_artist` (`event_id`, `artist_id`) VALUES
(4, 1),
(5, 2),
(6, 3),
(7, 4),
(7, 6),
(8, 5),
(8, 7),
(9, 8),
(12, 9),
(15, 10),
(16, 11),
(17, 12),
(18, 13),
(19, 14),
(20, 15),
(21, 16);

-- --------------------------------------------------------

--
-- Table structure for table `event_type`
--

CREATE TABLE `event_type` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_type`
--

INSERT INTO `event_type` (`id`, `name`) VALUES
(3, 'Atividade Cultural'),
(1, 'Cerimónia Académica'),
(2, 'Concerto');

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `id` smallint(5) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `acronym` varchar(10) NOT NULL,
  `description` text DEFAULT NULL,
  `color` char(7) DEFAULT NULL,
  `state` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`id`, `name`, `acronym`, `description`, `color`, `state`) VALUES
(1, 'Faculdade de Engenharia', 'FEUP', 'A maior faculdade de engenharia do norte de Portugal.', '#0055A5', 1),
(2, 'Faculdade de Belas Artes', 'FBAUP', 'Arte, Design e Arquitectura.', '#E63946', 1),
(3, 'Faculdade de Medicina', 'FMUP', 'Formação de médicos e investigação biomédica.', '#2A9D8F', 1),
(4, 'Faculdade de Direito', 'FDUP', 'Ciências jurídicas e políticas.', '#E9C46A', 1),
(5, 'Faculdade de Letras', 'FLUP', 'Humanidades, línguas e ciências sociais.', '#8338EC', 1),
(6, 'Faculdade de Economia', 'FEP', 'Gestão, economia e finanças.', '#F4A261', 1),
(7, 'Faculdade de Ciências', 'FCUP', 'Matemática, física, química e biologia.', '#457B9D', 1),
(8, 'Instituto Superior de Engenharia do Porto', 'ISEP', 'Engenharia aplicada, tecnologia e inovação ao serviço da indústria.', '#CC0000', 1);

-- --------------------------------------------------------

--
-- Table structure for table `personal_agenda`
--

CREATE TABLE `personal_agenda` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_agenda`
--

INSERT INTO `personal_agenda` (`id`, `user_id`, `event_id`) VALUES
(1, 2, 1),
(2, 2, 4),
(3, 2, 7),
(6, 3, 4),
(4, 3, 5),
(5, 3, 11),
(9, 4, 1),
(7, 4, 3),
(8, 4, 6),
(10, 5, 2),
(12, 5, 9),
(11, 5, 13),
(15, 6, 8),
(13, 6, 10),
(14, 6, 12);

-- --------------------------------------------------------

--
-- Table structure for table `rating_events`
--

CREATE TABLE `rating_events` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL,
  `score` int(1) NOT NULL,
  `comment` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `state` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rating_events`
--

INSERT INTO `rating_events` (`id`, `user_id`, `event_id`, `score`, `comment`, `created_at`, `state`) VALUES
(1, 2, 1, 5, 'Espectacular, muito emotivo!', '2026-05-08 01:15:00', 1),
(2, 3, 1, 4, 'Muito bom ambiente.', '2026-05-08 01:30:00', 1),
(3, 4, 4, 5, 'Melhor concerto da Queima!', '2026-05-08 02:00:00', 1),
(4, 5, 4, 3, 'Bom mas esperava mais.', '2026-05-08 01:45:00', 1),
(5, 6, 4, 4, NULL, '2026-05-08 02:10:00', 1),
(6, 2, 7, 5, 'Noite incrível!', '2026-05-11 01:00:00', 1),
(7, 3, 7, 4, NULL, '2026-05-11 01:20:00', 1),
(8, 4, 9, 2, 'Não era bem o meu estilo.', '2026-05-13 01:30:00', 1),
(9, 5, 5, 5, 'The Neighbourhood foram incríveis!', '2026-05-09 00:45:00', 1),
(10, 6, 6, 3, NULL, '2026-05-10 01:00:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `rating_tent`
--

CREATE TABLE `rating_tent` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `tent_id` int(10) UNSIGNED NOT NULL,
  `score` int(1) NOT NULL,
  `comment` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `state` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rating_tent`
--

INSERT INTO `rating_tent` (`id`, `user_id`, `tent_id`, `score`, `comment`, `created_at`, `state`) VALUES
(1, 2, 1, 5, 'Melhor barraca da Queima!', '2026-05-08 02:30:00', 1),
(2, 3, 1, 4, NULL, '2026-05-09 03:00:00', 1),
(3, 4, 2, 5, 'Arte por todo o lado, adorei.', '2026-05-10 02:00:00', 1),
(4, 5, 3, 3, 'Ambiente ok.', '2026-05-09 02:45:00', 1),
(5, 6, 4, 4, 'Boa animação.', '2026-05-10 03:00:00', 1),
(6, 2, 5, 2, 'Podia ser melhor.', '2026-05-11 02:15:00', 1),
(7, 3, 6, 5, NULL, '2026-05-11 03:30:00', 1),
(8, 4, 7, 4, 'Muito divertida!', '2026-05-12 02:00:00', 1),
(9, 5, 8, 3, NULL, '2026-05-12 03:00:00', 1),
(10, 6, 1, 4, 'Voltava com certeza.', '2026-05-13 01:45:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `name`) VALUES
(1, 'Administrador'),
(2, 'Estudante');

-- --------------------------------------------------------

--
-- Table structure for table `tent`
--

CREATE TABLE `tent` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `faculty_id` smallint(5) UNSIGNED NOT NULL,
  `location` varchar(200) NOT NULL,
  `opening_time` time NOT NULL,
  `closing_time` time NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `state` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tent`
--

INSERT INTO `tent` (`id`, `name`, `faculty_id`, `location`, `opening_time`, `closing_time`, `description`, `image`, `state`) VALUES
(1, 'Barraca da FEUP', 1, 'Zona A – Parque da Cidade, Stand 1', '20:00:00', '04:00:00', 'A melhor engenharia com o melhor ambiente!', 'images/tents/feup.jpg', 1),
(2, 'Barraca da FBAUP', 2, 'Zona B – Parque da Cidade, Stand 2', '19:00:00', '03:00:00', 'Arte e criatividade em estado puro.', 'images/tents/FBAUP.jpg', 1),
(3, 'Barraca da FMUP', 3, 'Zona C – Parque da Cidade, Stand 3', '21:00:00', '04:00:00', 'Saúde e boa disposição, com moderação.', 'images/tents/fmup.png', 1),
(4, 'Barraca da FDUP', 4, 'Zona D – Parque da Cidade, Stand 4', '20:00:00', '03:30:00', 'O direito a divertir-se.', 'images\\tents\\fdup.jpg', 1),
(5, 'Barraca da FLUP', 5, 'Zona E – Parque da Cidade, Stand 5', '19:30:00', '03:00:00', 'Línguas, histórias e muita animação.', 'images/tents/flup.png', 1),
(6, 'Barraca da FEP', 6, 'Zona F – Parque da Cidade, Stand 6', '20:00:00', '04:00:00', 'Economizamos tempo, não diversão.', 'images/tents/fep.png', 1),
(7, 'Barraca da FCUP', 7, 'Zona G – Parque da Cidade, Stand 7', '20:30:00', '03:30:00', 'Ciência e diversão em equilíbrio.', 'images/tents/fcup.jpg', 1),
(8, 'Barraca do ISEP', 8, 'Zona H – Parque da Cidade, Stand 8', '20:00:00', '04:00:00', 'Os engenheiros do ISEP sabem trabalhar e sabem ainda melhor divertir-se.', 'images/tents/isep.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` tinyint(3) UNSIGNED NOT NULL,
  `faculty_id` smallint(5) UNSIGNED DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `state` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `password`, `role_id`, `faculty_id`, `profile_pic`, `bio`, `state`) VALUES
(1, 'Admin Geral', 'admin@queima.pt', '$2y$10$VaXWvJOd8DL7Kr7ZGBOTTe0yF9v93ZQW1CUvvLLQIjfbyYn0Ms7JS', 1, NULL, 'images/profiles/user_1_1779204373.jpeg', '', 1),
(2, 'Ana Silva', 'ana@fe.up.pt', '$2y$10$kZ3TfRiZ/rSk.fBUVc46U.2cC/gxHQwL19mLvol.tj.VcmuE0qSOW', 2, 1, 'images/profiles/user_2_1779204428.jpeg', '', 1),
(3, 'Bruno Costa', 'bruno@fbaup.pt', '$2y$10$pKVUxHPLPbl29qRBCAdx2O.OLV/jK6CpD3JM1Be5yvXNPMmcDbjQe', 2, 2, 'images/profiles/user_3_1779204472.jpeg', '', 1),
(4, 'Catarina Lopes', 'cat@fmup.pt', '$2y$10$ImxSeYTatu3CEN1OhlUlhOuOBGoX6FI9bixPC4YOBlKdjwoGMZ23y', 2, 3, 'images/profiles/user_4_1779204522.jpeg', '', 1),
(5, 'Diogo Fernandes', 'diogo@direito.up.pt', '$2y$10$HSy12GHpWGstF5zBmCHS0.MkiY7W0tShA.znA0STBN/1xg4gQNJ/m', 2, 4, 'images/profiles/user_5_1779204572.jpeg', '', 1),
(6, 'Erica Santos', 'erica@letras.up.pt', '$2y$10$y46XxccUVPGCf4EBJbYdfOzE4bDmUBeVHCD65R86aXzrL.47Y8BZa', 2, 5, 'images/profiles/user_6_1779204621.jpeg', '', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artist`
--
ALTER TABLE `artist`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_event_tent` (`tent_id`),
  ADD KEY `idx_event_datetime` (`date_time`),
  ADD KEY `idx_event_type` (`event_type_id`);

--
-- Indexes for table `event_artist`
--
ALTER TABLE `event_artist`
  ADD PRIMARY KEY (`event_id`,`artist_id`),
  ADD KEY `fk_ea_artist` (`artist_id`);

--
-- Indexes for table `event_type`
--
ALTER TABLE `event_type`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `acronym` (`acronym`);

--
-- Indexes for table `personal_agenda`
--
ALTER TABLE `personal_agenda`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_pa` (`user_id`,`event_id`),
  ADD KEY `fk_pa_event` (`event_id`);

--
-- Indexes for table `rating_events`
--
ALTER TABLE `rating_events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_rating_event` (`user_id`,`event_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `rating_tent`
--
ALTER TABLE `rating_tent`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_rating_tent` (`user_id`,`tent_id`),
  ADD KEY `tent_id` (`tent_id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `tent`
--
ALTER TABLE `tent`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tent_faculty` (`faculty_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_user_role` (`role_id`),
  ADD KEY `fk_user_faculty` (`faculty_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `artist`
--
ALTER TABLE `artist`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `event_type`
--
ALTER TABLE `event_type`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_agenda`
--
ALTER TABLE `personal_agenda`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `rating_events`
--
ALTER TABLE `rating_events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `rating_tent`
--
ALTER TABLE `rating_tent`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tent`
--
ALTER TABLE `tent`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `event`
--
ALTER TABLE `event`
  ADD CONSTRAINT `fk_event_tent` FOREIGN KEY (`tent_id`) REFERENCES `tent` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_event_type` FOREIGN KEY (`event_type_id`) REFERENCES `event_type` (`id`);

--
-- Constraints for table `event_artist`
--
ALTER TABLE `event_artist`
  ADD CONSTRAINT `fk_ea_artist` FOREIGN KEY (`artist_id`) REFERENCES `artist` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ea_event` FOREIGN KEY (`event_id`) REFERENCES `event` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `personal_agenda`
--
ALTER TABLE `personal_agenda`
  ADD CONSTRAINT `fk_pa_event` FOREIGN KEY (`event_id`) REFERENCES `event` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pa_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rating_events`
--
ALTER TABLE `rating_events`
  ADD CONSTRAINT `rating_events_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `rating_events_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `event` (`id`);

--
-- Constraints for table `rating_tent`
--
ALTER TABLE `rating_tent`
  ADD CONSTRAINT `rating_tent_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `rating_tent_ibfk_2` FOREIGN KEY (`tent_id`) REFERENCES `tent` (`id`);

--
-- Constraints for table `tent`
--
ALTER TABLE `tent`
  ADD CONSTRAINT `fk_tent_faculty` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `fk_user_faculty` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user_role` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
