-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Tempo de geração: 12-Nov-2021 às 05:35
-- Versão do servidor: 10.4.20-MariaDB
-- versão do PHP: 8.0.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `id17409161_alerta`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `alertas`
--

CREATE TABLE `alertas` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `embarque` date DEFAULT NULL,
  `desembarque` date NOT NULL,
  `descricao` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `alertas`
--

INSERT INTO `alertas` (`id`, `nome`, `embarque`, `desembarque`, `descricao`) VALUES
(75, 'Teste de envio CornJob', '2021-08-18', '2021-08-19', 'Esse alerta deve ser o primeiro encontrado'),
(98, 'teste de envio CronJob', '2021-08-18', '2021-08-19', 'Esse alerta deve ser o segundo encontrado'),
(109, 'quebra de linha', '2021-08-16', '2021-08-17', '1 linha\r\n2 linhas'),
(110, 'quebra de 3 linha', '2021-08-16', '2021-08-17', '1 linha\r\n\r\n3 linhas'),
(111, 'quebra de linha de novo', '2021-08-16', '2021-08-17', '1 linha\r\n\r\n3 linhas'),
(113, 'já alterado', '2021-08-18', '2021-08-20', 'esse contem\r\ntres linhas\r\npara teste');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `alertas`
--
ALTER TABLE `alertas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `alertas`
--
ALTER TABLE `alertas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
