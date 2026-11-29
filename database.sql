-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 29/11/2026 às 23:00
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
-- Banco de dados: `taskflow_mvc`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `tarefas`
--

CREATE TABLE IF NOT EXISTS `tarefas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descricao` text DEFAULT NULL,
  `categoria` varchar(60) NOT NULL DEFAULT 'Geral',
  `prioridade` enum('Baixa','Media','Alta') NOT NULL DEFAULT 'Media',
  `status` enum('Pendente','Em Andamento','Concluida') NOT NULL DEFAULT 'Pendente',
  `data_limite` date DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_tarefa_usuario` (`usuario_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `tarefas`
--

INSERT INTO `tarefas` (`id`, `usuario_id`, `titulo`, `descricao`, `categoria`, `prioridade`, `status`, `data_limite`, `criado_em`) VALUES
(1, 1, 'Lavar Louça', 'Atenção ao escorredor e pia', 'Geral', 'Media', 'Pendente', '2026-11-30', '2026-11-29 20:37:37'),
(2, 2, 'Lavar Tenis', 'Tirar palmilha e cadarço', 'Pessoal', 'Alta', 'Pendente', '2026-11-01', '2026-11-29 21:49:36'),
(3, 2, 'Lavar Louça', '', 'Geral', 'Media', 'Concluida', '2026-11-30', '2026-11-29 21:50:03'),
(4, 2, 'Escrever Redação', 'Dissertativa', 'Faculdade / Estudos', 'Alta', 'Pendente', '2026-01-15', '2026-11-29 21:50:43'),
(5, 2, 'Fazer Bolo de Aniversário Isadora', 'Nozes', 'Pessoal', 'Alta', 'Pendente', '2027-01-04', '2026-11-29 21:51:29');

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tarefas`
--
ALTER TABLE `tarefas`
  ADD CONSTRAINT `fk_tarefa_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
