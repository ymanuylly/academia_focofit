-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 22/05/2026 às 19:42
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `db_academia_va`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `treinos`
--

CREATE TABLE `treinos` (
  `id` int(11) NOT NULL,
  `dia_semana` varchar(255) NOT NULL,
  `exercicio` varchar(255) NOT NULL,
  `repeticao` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `treinos`
--

INSERT INTO `treinos` (`id`, `dia_semana`, `exercicio`, `repeticao`) VALUES
(2, 'terca-feira', 'peito e tríceps', '4x12'),
(3, 'quarta-feira', 'ombro e abdómen', '4x12'),
(4, 'sexta-feira', 'costas e bíceps', '4x12'),
(8, 'segunda feira', 'perna e glutéos', '4x12'),
(9, 'segunda feira', 'perna e glutéos', '4x12'),
(10, 'quarta feira', 'peito', '4x12'),
(11, 'sabado', 'gluteos', '5x20'),
(12, 'segunda', 'perna e glutéos', '4x12'),
(13, 'quarta feira', 'biceps scott', '4x12');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `cpf` varchar(11) NOT NULL,
  `telefone` varchar(15) NOT NULL,
  `senha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `nome`, `cpf`, `telefone`, `senha`) VALUES
(1, 'pupo', '17536520189', '34999584571', ''),
(3, 'gustavo', '54120369877', '34984563210', ''),
(4, 'neymar', '32548975622', '34852145789', ''),
(11, 'manu', '12398546788', '995623871', ''),
(12, 'gustavo', '12345678900', '40028922', ''),
(13, 'emilly', '99568745622', '34996587421', ''),
(16, 'nogueira', '0123654789', '34996584577', '$2y$10$glxYBlcY8G01jr2Ou.LUyeSL.LIhiQblpjml.Zdb6v4/84cAaeluy'),
(17, 'matheo balsano', '14631542121', '34995341371', '$2y$10$MxO.IdASfRNoHb8Q6IyDhuFEHVOgHC2P1sT6qUv2pOizX59TvcZlK'),
(18, 'nogueira', '0123654789', '34996584577', '$2y$10$uIosZoaexpWUNfb30LoBwuZdftrkwJJzsB.zdrg/KZ7Rilx9i2z7G'),
(20, 'tavinho', '9876543210', '34996332255', '$2y$10$Dpe9lTwV7FgZnDFhVDtQXun5Xzta99e5JhZU1BXZrGnJcVLcu2W7e');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `treinos`
--
ALTER TABLE `treinos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `treinos`
--
ALTER TABLE `treinos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
