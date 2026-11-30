-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 30/11/2026 às 00:38
-- Versão do servidor: 10.11.19-MariaDB
-- Versão do PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `livros`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `categoria`
--

CREATE TABLE `categoria` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categoria`
--

INSERT INTO `categoria` (`id`, `nome`, `ativo`) VALUES
(1, 'Literatura', 1),
(2, 'Literatura Fantástica', 1),
(3, 'Educação', 1),
(4, 'Religião', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `cliente`
--

CREATE TABLE `cliente` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cpf_cnpj` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cliente`
--

INSERT INTO `cliente` (`id`, `nome`, `cpf_cnpj`, `email`, `telefone`, `endereco`) VALUES
(1, 'Lucas', '452.653.985-77', 'lucas@gmail.com', '(22)98457-8546', 'R: luis gomes 90'),
(2, 'Amanda', '874.965.854-99', 'amanda@gmail.com', '(21)98745-8475', 'R: Bairro da Luz 30'),
(3, 'Henrique', '478.598.412-99', 'henriqueribeiro@gmail.com', '(71)94783-8930', 'R: Caxias da mata 076'),
(4, 'Luisa', '874.598.412-99', 'luisasantos@gmail.com', '(21)98745-6588', 'R: Nova Iguaçu 87'),
(5, 'Caio', '758.541.658-70', 'caiocastro@gmail.com', '(11)90908-4780', 'R: Ipiranga 03'),
(6, 'Carol', '456.741.963-88', 'carolcastro123@gmail.com', '(21)97854-3652', 'R: Paulista 32'),
(7, 'João', '426.874.952-44', 'joaocarlos@gmail.com', '(95)98744-8452', 'R: Nova Iorque 76'),
(8, 'Ana', '652.584.966-74', 'anaconda09@gmail.com', '(85)98752-8741', 'R: Maranhao 87'),
(9, 'Rita', '474.984.521-99', 'ritasemlee@gmail.com', '(87)9847-8744', 'R: Campo Grande 45'),
(10, 'Matheus', '451.487.958-66', 'matheusflor@gmail.com', '(21)98745-5544', 'R: Florista 34');

-- --------------------------------------------------------

--
-- Estrutura para tabela `cliente_site`
--

CREATE TABLE `cliente_site` (
  `cpf` varchar(14) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `endereco` varchar(255) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cliente_site`
--

INSERT INTO `cliente_site` (`cpf`, `nome`, `email`, `senha_hash`, `endereco`, `telefone`) VALUES
('42687495244', 'João', 'joaocarlos@gmail.com', '$2y$12$aGPaVd/b//9yjTCj6cXIyONLvdmM4PhDn5L07cs0x9xXhs75C11QW', 'R: Nova Iorque 76', '(95)98744-8452'),
('45148795866', 'Matheus', 'matheusflor@gmail.com', '$2y$12$csO/sRyhqnIjK.N4h5t/8.MEmBt10gXTYJQ4AR9hfNXpunMg7PrzO', 'R: Florista 34', '(21)98745-5544'),
('45265398577', 'Lucas', 'lucas@gmail.com', '$2y$12$IE7TNYqVxI8HRRDEJ5i8ouI0YtIK.bIcfH.VdoMRpCaS5jO8BVKJC', 'R: luis gomes 90', '(22)98457-8546'),
('45674196388', 'Carol', 'carolcastro123@gmail.com', '$2y$12$neLV4Ujh4QW2gmKmxmwwyeiEgmBwHdRfg.UOkg3U1xbSdLM/YWvs6', 'R: Paulista 32', '(21)97854-3652'),
('47498452199', 'Rita', 'ritasemlee@gmail.com', '$2y$12$6Pq8KfvxHA1Zbc.rW2rereZlNwrDxUoF3NV.0GZQlcwPvKVs2VeG.', 'R: Campo Grande 45', '(87)9847-8744'),
('47859841299', 'Henrique', 'henriqueribeiro@gmail.com', '$2y$12$6aqaafE3IucfHzIiqsyQ7uaQmdD9eITDWAby1IkIfN/2LUTDrBtBu', 'R: Caxias da mata 076', '(71)94783-8930'),
('52998224725', 'Luiza Silva', 'luiza123@gmail.com', '$2y$12$8SFkuSb8s7v2ASWMH1WCFul2NLcifpsYQeWoXxrU/9wQuVIOJwor2', '134tydfdfvdvzsfarcvsrrr', '21999999999'),
('65258496674', 'Ana', 'anaconda09@gmail.com', '$2y$12$P4UQbiWYl18m8xQaxraZw.UA59slJX6lbje/pcvudjhkLQnDaJSee', 'R: Maranhao 87', '(85)98752-8741'),
('75854165870', 'Caio', 'caiocastro@gmail.com', '$2y$12$490RebefVQirloy4mvr76OKBHrAiOOlRr4kCxc6TLHHpffuxWq8lK', 'R: Ipiranga 03', '(11)90908-4780'),
('87459841299', 'Luisa', 'luisasantos@gmail.com', '$2y$12$ygEyp1emzO.QDpfzuIORweBrPuC6qRZhH0ZOceCSohyFVMxKWtrSy', 'R: Nova Iguaçu 87', '(21)98745-6588'),
('87496585499', 'Amanda', 'amanda@gmail.com', '$2y$12$O41WNI3DkFPSDlhQrpTgdu5u0O.ADtdSxyK90/Om8PfJKf/1Nw9la', 'R: Bairro da Luz 30', '(21)98745-8475');

-- --------------------------------------------------------

--
-- Estrutura para tabela `estoque`
--

CREATE TABLE `estoque` (
  `id_estoque` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `minimo` int(11) NOT NULL,
  `variacao_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `estoque`
--

INSERT INTO `estoque` (`id_estoque`, `quantidade`, `minimo`, `variacao_id`) VALUES
(1, 6, 3, 1),
(2, 6, 3, 2),
(3, 6, 3, 3),
(4, 5, 3, 4),
(5, 5, 3, 5),
(6, 5, 3, 6),
(7, 9, 3, 37),
(8, 9, 3, 38),
(9, 10, 3, 39),
(10, 10, 3, 40),
(11, 10, 3, 41),
(12, 10, 3, 42),
(14, 9, 3, 43),
(15, 10, 3, 44),
(16, 9, 3, 45),
(17, 10, 3, 19),
(18, 2, 0, 28),
(19, 1, 0, 32),
(20, 7, 0, 21),
(21, 13, 0, 24);

-- --------------------------------------------------------

--
-- Estrutura para tabela `fornecedor`
--

CREATE TABLE `fornecedor` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cnpj` varchar(20) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `fornecedor`
--

INSERT INTO `fornecedor` (`id`, `nome`, `cnpj`, `telefone`, `email`, `endereco`) VALUES
(1, 'Editora Moderna', '12.345.678/0001-10', '(11)98765-4321', 'contato@moderna.com', 'R: Das flores 120'),
(2, 'Livros Brasil', '23.456.789/0001-20', '(11)97654-3210', 'vendas@livrosbrasil.com', 'Av. Central 450'),
(3, 'Editora Saber', '34.567.890/0001-30', '(11)96534-2109', 'suporte@editorasaber.com', 'R: Do livro 89'),
(4, 'Mundo Literário', '45.678.901/0001-40', '(11)95432-1098', 'contato@mundoliterario.com', 'Av. Paulista 1001');

-- --------------------------------------------------------

--
-- Estrutura para tabela `genero`
--

CREATE TABLE `genero` (
  `id_genero` int(11) NOT NULL,
  `nome_genero` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `genero`
--

INSERT INTO `genero` (`id_genero`, `nome_genero`) VALUES
(1, 'Terror'),
(2, 'Romance'),
(3, 'Suspense'),
(4, 'Fantasia'),
(5, 'Estudo'),
(6, 'Teologia');

-- --------------------------------------------------------

--
-- Estrutura para tabela `livro`
--

CREATE TABLE `livro` (
  `id_livro` int(11) NOT NULL,
  `titulo` varchar(120) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `quantidade_estoque` int(11) NOT NULL,
  `id_genero` int(11) DEFAULT NULL,
  `produto_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `livro`
--

INSERT INTO `livro` (`id_livro`, `titulo`, `preco`, `quantidade_estoque`, `id_genero`, `produto_id`) VALUES
(1, 'It: A Coisa', 69.00, 9, 1, 3),
(2, 'O Iluminado', 59.00, 9, 1, NULL),
(3, 'Drácula', 35.00, 9, 1, NULL),
(4, 'Frankenstein', 32.00, 9, 1, NULL),
(5, 'Coraline', 39.00, 9, 1, NULL),
(6, 'A Assombração da Casa da Colina', 47.00, 9, 1, NULL),
(7, 'Orgulho e Preconceito', 39.00, 9, 2, NULL),
(8, 'Como Eu Era Antes de Você', 49.00, 9, 2, NULL),
(9, 'A Culpa é das Estrelas', 42.00, 9, 2, NULL),
(10, 'É Assim que Acaba', 54.00, 9, 2, NULL),
(11, 'Dom Casmurro', 29.00, 9, 2, NULL),
(12, 'O Morro dos Ventos Uivantes', 44.00, 9, 2, NULL),
(13, 'Garota Exemplar', 52.00, 9, 3, NULL),
(14, 'O Código Da Vinci', 45.00, 9, 3, NULL),
(15, 'Verity', 55.00, 9, 3, NULL),
(16, 'A Paciente Silenciosa', 49.00, 9, 3, NULL),
(17, 'Anjos e Demônios', 46.00, 9, 3, NULL),
(18, 'Caixa de Pássaros', 41.00, 9, 3, NULL),
(19, 'Harry Potter e a Pedra Filosofal', 59.00, 9, 4, NULL),
(20, 'O Hobbit', 48.00, 9, 4, NULL),
(21, 'Percy Jackson e o Ladrão de Raios', 44.00, 9, 4, NULL),
(22, 'As Crônicas de Nárnia', 64.00, 9, 4, NULL),
(23, 'Eragon', 39.00, 9, 4, NULL),
(24, 'A Bússola de Ouro', 42.00, 9, 4, NULL),
(25, 'Matemática Básica', 55.00, 9, 5, NULL),
(26, 'Gramática Completa', 47.00, 9, 5, NULL),
(27, 'Biologia Moderna', 63.00, 9, 5, NULL),
(28, 'Física para Iniciantes', 58.00, 9, 5, NULL),
(29, 'Química Essencial', 61.00, 9, 5, NULL),
(30, 'História Geral', 49.00, 9, 5, NULL),
(31, 'Bíblia Sagrada', 79.00, 9, 6, NULL),
(32, 'Cristianismo Puro e Simples', 45.00, 9, 6, NULL),
(33, 'O Peregrino', 39.00, 9, 6, NULL),
(34, 'Uma Vida com Propósitos', 42.00, 9, 6, NULL),
(35, 'Teologia Sistemática', 89.00, 9, 6, NULL),
(36, 'O Deus Pródigo', 44.00, 9, 6, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `movimento_estoque`
--

CREATE TABLE `movimento_estoque` (
  `id_movimento_estoque` int(11) NOT NULL,
  `variacao_id` int(11) NOT NULL,
  `tipo` enum('entrada','saida') NOT NULL DEFAULT 'entrada',
  `quantidade` int(11) NOT NULL,
  `origem` enum('entrada','saida') NOT NULL DEFAULT 'entrada',
  `origem_id` int(11) NOT NULL,
  `data` date NOT NULL,
  `fornecedor_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `movimento_estoque`
--

INSERT INTO `movimento_estoque` (`id_movimento_estoque`, `variacao_id`, `tipo`, `quantidade`, `origem`, `origem_id`, `data`, `fornecedor_id`) VALUES
(1, 1, 'entrada', 3, 'entrada', 11, '2026-05-20', NULL),
(2, 2, 'entrada', 3, 'entrada', 12, '2026-05-20', NULL),
(3, 3, 'entrada', 3, 'entrada', 13, '2026-05-20', NULL),
(4, 4, 'entrada', 3, 'entrada', 14, '2026-05-21', NULL),
(5, 5, 'entrada', 3, 'entrada', 15, '2026-05-21', NULL),
(6, 6, 'entrada', 3, 'entrada', 16, '2026-05-21', NULL),
(7, 7, 'entrada', 3, 'entrada', 17, '2026-05-22', NULL),
(8, 8, 'entrada', 3, 'entrada', 18, '2026-05-22', NULL),
(9, 9, 'entrada', 3, 'entrada', 19, '2026-05-22', NULL),
(10, 10, 'entrada', 3, 'entrada', 20, '2026-05-23', NULL),
(11, 11, 'entrada', 3, 'entrada', 21, '2026-05-23', NULL),
(12, 12, 'entrada', 3, 'entrada', 22, '2026-05-23', NULL),
(13, 13, 'entrada', 3, 'entrada', 23, '2026-05-24', NULL),
(14, 14, 'entrada', 3, 'entrada', 24, '2026-05-24', NULL),
(15, 15, 'entrada', 3, 'entrada', 25, '2026-05-24', NULL),
(16, 16, 'entrada', 3, 'entrada', 26, '2026-05-25', NULL),
(17, 17, 'entrada', 3, 'entrada', 27, '2026-05-25', NULL),
(18, 18, 'entrada', 3, 'entrada', 28, '2026-05-25', NULL),
(19, 19, 'entrada', 3, 'entrada', 29, '2026-05-26', NULL),
(20, 20, 'entrada', 3, 'entrada', 30, '2026-05-26', NULL),
(21, 21, 'entrada', 3, 'entrada', 31, '2026-05-26', NULL),
(22, 22, 'entrada', 3, 'entrada', 32, '2026-05-27', NULL),
(23, 23, 'entrada', 3, 'entrada', 33, '2026-05-27', NULL),
(24, 24, 'entrada', 3, 'entrada', 34, '2026-05-27', NULL),
(25, 25, 'entrada', 3, 'entrada', 35, '2026-05-28', NULL),
(26, 26, 'entrada', 3, 'entrada', 36, '2026-05-28', NULL),
(27, 27, 'entrada', 3, 'entrada', 37, '2026-05-28', NULL),
(28, 28, 'entrada', 3, 'entrada', 38, '2026-05-29', NULL),
(29, 29, 'entrada', 3, 'entrada', 39, '2026-05-29', NULL),
(30, 30, 'entrada', 3, 'entrada', 40, '2026-05-29', NULL),
(31, 31, 'entrada', 3, 'entrada', 41, '2026-05-30', NULL),
(32, 32, 'entrada', 3, 'entrada', 42, '2026-05-30', NULL),
(33, 33, 'entrada', 3, 'entrada', 43, '2026-05-30', NULL),
(34, 34, 'entrada', 3, 'entrada', 44, '2026-05-31', NULL),
(35, 35, 'entrada', 3, 'entrada', 45, '2026-06-01', NULL),
(36, 36, 'entrada', 3, 'entrada', 46, '2026-06-02', NULL),
(37, 5, 'saida', 1, 'saida', 1, '2026-11-26', NULL),
(38, 6, 'saida', 1, 'saida', 1, '2026-11-26', NULL),
(39, 37, 'saida', 1, 'saida', 1, '2026-11-26', NULL),
(40, 43, 'saida', 1, 'saida', 6, '2026-11-28', NULL),
(41, 4, 'saida', 1, 'saida', 6, '2026-11-28', NULL),
(42, 28, 'entrada', 2, 'entrada', 42, '2026-11-28', 1),
(43, 5, 'entrada', 1, 'entrada', 43, '2026-11-28', 1),
(44, 32, 'entrada', 1, 'entrada', 44, '2026-11-28', 3),
(45, 32, 'saida', 1, 'saida', 7, '2026-11-28', NULL),
(48, 43, 'saida', 1, 'saida', 3, '2026-11-28', NULL),
(49, 45, 'saida', 1, 'saida', 3, '2026-11-28', NULL),
(50, 38, 'saida', 1, 'saida', 4, '2026-11-28', NULL),
(51, 21, 'entrada', 2, 'entrada', 51, '2026-11-28', 3),
(52, 32, 'entrada', 1, 'entrada', 52, '2026-11-28', 2),
(53, 43, 'entrada', 1, 'entrada', 53, '2026-11-28', 4),
(54, 24, 'entrada', 10, 'entrada', 54, '2026-11-28', 1),
(55, 24, 'entrada', 5, 'entrada', 55, '2026-11-28', 1),
(56, 5, 'saida', 1, 'saida', 11, '2026-11-28', NULL),
(57, 21, 'entrada', 5, 'entrada', 57, '2026-11-28', 3),
(58, 24, 'saida', 2, 'saida', 5, '2026-11-29', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `nota_fiscal_venda`
--

CREATE TABLE `nota_fiscal_venda` (
  `id_nota_fiscal` int(11) NOT NULL,
  `venda_id` int(11) NOT NULL,
  `modelo` varchar(10) NOT NULL DEFAULT 'NFCe',
  `serie` varchar(10) NOT NULL DEFAULT '1',
  `numero` varchar(20) NOT NULL,
  `data_emissao` date NOT NULL,
  `valor_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `nota_fiscal_venda`
--

INSERT INTO `nota_fiscal_venda` (`id_nota_fiscal`, `venda_id`, `modelo`, `serie`, `numero`, `data_emissao`, `valor_total`) VALUES
(1, 1, 'NFCe', '1', '1', '2026-11-28', 128.00),
(2, 4, 'NFCe', '1', '2', '2026-11-28', 88.00),
(3, 5, 'NFCe', '1', '3', '2026-11-28', 107.00),
(4, 6, 'NFCe', '1', '4', '2026-11-28', 101.90),
(5, 7, 'NFCe', '1', '5', '2026-11-28', 45.00),
(6, 11, 'NFCe', '1', '6', '2026-11-28', 39.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedido`
--

CREATE TABLE `pedido` (
  `id` int(11) NOT NULL,
  `cliente_cpf` varchar(14) NOT NULL,
  `endereco_entrega` varchar(255) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pendente',
  `data` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pedido`
--

INSERT INTO `pedido` (`id`, `cliente_cpf`, `endereco_entrega`, `valor_total`, `status`, `data`) VALUES
(1, '52998224725', '134tydfdfvdvzsfarcvsrrr', 135.90, 'pendente', '2026-11-26 03:44:49'),
(3, '47498452199', 'R: Campo Grande 45', 139.80, 'pendente', '2026-11-28 21:13:59'),
(4, '47498452199', 'R: Campo Grande 45', 49.90, 'pendente', '2026-11-28 21:27:35'),
(5, '47498452199', 'R: Campo Grande 45', 84.00, 'pendente', '2026-11-29 19:37:06');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedido_item`
--

CREATE TABLE `pedido_item` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `variacao_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pedido_item`
--

INSERT INTO `pedido_item` (`id`, `pedido_id`, `variacao_id`, `quantidade`, `preco_unitario`) VALUES
(1, 1, 5, 1, 39.00),
(2, 1, 6, 1, 47.00),
(3, 1, 37, 1, 49.90),
(6, 3, 43, 1, 69.90),
(7, 3, 45, 1, 69.90),
(8, 4, 38, 1, 49.90),
(9, 5, 24, 2, 42.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `produto`
--

CREATE TABLE `produto` (
  `id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `autor` varchar(180) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produto`
--

INSERT INTO `produto` (`id`, `categoria_id`, `nome`, `descricao`, `ativo`, `autor`) VALUES
(1, 1, 'It: A Coisa', 'Livro de terror psicológico', 1, NULL),
(2, 1, 'O Iluminado', 'Suspense e terror', 1, NULL),
(3, 1, 'Drácula', 'Clássico do terror', 1, NULL),
(4, 1, 'Frankenstein', 'Terror e ficção científica.', 1, NULL),
(5, 1, 'Coraline', 'Fantasia sombria e terror', 1, NULL),
(6, 1, 'A Assombração da Casa da Colina', 'Terror sobrenatural', 1, NULL),
(7, 1, 'Orgulho e Preconceito', 'Livro de romance clássico', 1, NULL),
(8, 1, 'Como Eu Era Antes de Você', 'Romance contemporâneo', 1, 'rita'),
(9, 1, 'A Culpa é das Estrelas', 'Romance juvenil', 1, 'rita'),
(10, 1, 'É Assim que Acaba', 'Romance dramático', 1, NULL),
(11, 1, 'Dom Casmurro', 'Clássico da literatura brasileira', 1, NULL),
(12, 1, 'O Morro dos Ventos Uivantes', 'Romance clássico inglês', 1, NULL),
(13, 1, 'Garota Exemplar', 'Livro de suspense investigativo', 1, NULL),
(14, 1, 'O Código Da Vinci', 'Suspense e mistério', 1, NULL),
(15, 1, 'Verity', 'Thriller psicológico', 1, NULL),
(16, 1, 'A Paciente Silenciosa', 'Suspense psicológico', 1, NULL),
(17, 1, 'Anjos e Demônios', 'Mistério e suspense.', 1, NULL),
(18, 1, 'Caixa de Pássaros', 'Suspense pós-apocalíptico', 1, NULL),
(19, 2, 'Harry Potter e a Pedra Filosofal', 'Fantasia sobre magia', 1, NULL),
(20, 2, 'O Hobbit', 'Fantasia medieval', 1, 'rita'),
(21, 2, 'Percy Jackson e o Ladrão de Raios', 'Fantasia mitológica', 1, NULL),
(22, 2, 'As Crônicas de Nárnia', 'Série clássica de fantasia', 1, NULL),
(23, 2, 'Eragon', 'Fantasia épica', 1, NULL),
(24, 2, 'A Bússola de Ouro', 'Fantasia aventureira', 1, NULL),
(25, 3, 'Matemática Básica', 'Livro de estudos matemáticos', 1, NULL),
(26, 3, 'Gramática Completa', 'Livro de língua portuguesa', 1, NULL),
(27, 3, 'Biologia Moderna', 'Livro didático de biologia.', 1, NULL),
(28, 3, 'Física para Iniciantes', 'Introdução à física', 1, NULL),
(29, 3, 'Química Essencial', 'Livro básico de química', 1, NULL),
(30, 3, 'História Geral', 'Livro educacional de história', 1, NULL),
(31, 4, 'Bíblia Sagrada', 'Livro sagrado cristão', 1, NULL),
(32, 4, 'Cristianismo Puro e Simples', 'Livro cristão de C.S. Lewis', 1, NULL),
(33, 4, 'O Peregrino', 'Clássico cristão.', 1, NULL),
(34, 4, 'Uma Vida com Propósitos', 'Livro cristão motivacional', 1, NULL),
(35, 4, 'Teologia Sistemática', 'Livro acadêmico de teologia', 1, NULL),
(36, 4, 'O Deus Pródigo', 'Livro sobre graça e fé', 1, NULL),
(49, 2, 'Harry Potter e a Câmara Secreta', 'No segundo ano em Hogwarts, Harry ouve vozes misteriosas e descobre que a lendária Câmara Secreta foi aberta novamente.', 1, NULL),
(50, 2, 'Harry Potter e o Prisioneiro de Azkaban', 'Sirius Black, prisioneiro de Azkaban, escapou, e Harry precisa descobrir o que ele quer em Hogwarts.', 1, NULL),
(51, 2, 'Harry Potter e o Cálice de Fogo', 'Harry é escolhido de forma misteriosa para participar do Torneio Tribruxo, uma competição perigosa entre três escolas de magia.', 1, NULL),
(52, 2, 'Harry Potter e a Ordem da Fênix', 'Com o retorno de Voldemort negado pelo Ministério, Harry e seus amigos formam uma resistência dentro de Hogwarts.', 1, NULL),
(53, 2, 'Harry Potter e o Enigma do Príncipe', 'Dumbledore guia Harry pelas memórias de Voldemort enquanto um antigo livro de poções revela segredos inesperados.', 1, NULL),
(54, 2, 'Harry Potter e as Relíquias da Morte', 'Harry, Rony e Hermione deixam Hogwarts em busca das Horcruxes para o confronto final contra Voldemort.', 1, NULL),
(55, 2, 'O Senhor dos Anéis: A Sociedade do Anel', 'Frodo herda um anel misterioso e parte com uma Sociedade de heróis numa jornada para destruí-lo antes que o Senhor do Escuro o recupere.', 1, NULL),
(56, 2, 'O Senhor dos Anéis: As Duas Torres', 'A Sociedade se desfaz: Frodo e Sam seguem rumo a Mordor, enquanto os outros enfrentam as forças de Saruman em Rohan.', 1, NULL),
(57, 2, 'O Senhor dos Anéis: O Retorno do Rei', 'A batalha final pela Terra-média se aproxima, enquanto Frodo enfrenta o último e mais difícil trecho da missão.', 1, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` enum('admin','vendedor') NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`id`, `nome`, `email`, `senha`, `perfil`, `ativo`) VALUES
(1, 'Luiza', 'luiza123@gmail.com', '$2y$12$ODjzVa3QTplgZDK8cxasZOphj9UOBXOiDWzrhxmNTbfA4SzV4kbO2', 'admin', 1),
(2, 'Brenda', 'brendasilva@gmail.com', '$2y$12$BpWovACzJjzc5RivHsT72.JE8HSG0G4aI8j14OewJLdVkP3dVTtEi', 'vendedor', 1),
(3, 'Flor', 'flor12@gmail.com', '$2y$12$SjNs8MNFv160YvS69ElBaOj5y8ILKkw4r1ewIKbEYrYPCz8PXFA.2', 'vendedor', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `variacao`
--

CREATE TABLE `variacao` (
  `id_variacao` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `formato` varchar(50) DEFAULT NULL,
  `edicao` varchar(50) DEFAULT NULL,
  `preco_custo` decimal(10,2) NOT NULL,
  `preco_venda` decimal(10,2) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `desconto_percentual` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `variacao`
--

INSERT INTO `variacao` (`id_variacao`, `produto_id`, `isbn`, `formato`, `edicao`, `preco_custo`, `preco_venda`, `ativo`, `desconto_percentual`) VALUES
(1, 1, '9788556510781', 'Capa Dura', '1ª Edição', 45.00, 69.00, 1, 0),
(2, 2, '9788581050486', 'Capa Comum', '2ª Edição', 38.00, 59.00, 1, 0),
(3, 3, '9788572326975', 'Pocket', 'Clássico', 22.00, 35.00, 1, 0),
(4, 4, '9788537814830', 'Capa Comum', '1ª Edição', 20.00, 32.00, 1, 0),
(5, 5, '9788551006753', 'Capa Dura', 'Especial', 24.00, 39.00, 1, 0),
(6, 6, '9788595083272', 'Capa Comum', '1ª Edição', 29.00, 47.00, 1, 3),
(7, 7, '9788535902775', 'Capa Comum', '1ª Edição', 25.00, 39.00, 1, 0),
(8, 8, '9788580573290', 'Capa Dura', '2ª Edição', 30.00, 49.00, 1, 0),
(9, 9, '9788581634204', 'Pocket', '1ª Edição', 20.00, 42.00, 1, 0),
(10, 10, '9786559811397', 'Capa Comum', '3ª Edição', 35.00, 54.00, 1, 0),
(11, 11, '9788520932325', 'Capa Comum', '1ª Edição', 18.00, 29.00, 1, 0),
(12, 12, '9788533613376', 'Capa Dura', 'Especial', 28.00, 44.00, 1, 0),
(13, 13, '9788580572262', 'Capa Comum', '1ª Edição', 33.00, 52.00, 1, 0),
(14, 14, '9788575421134', 'Capa Dura', 'Ilustrada', 28.00, 45.00, 1, 0),
(15, 15, '9786559813407', 'Capa Comum', '1ª Edição', 35.00, 55.00, 1, 0),
(16, 16, '9786555602760', 'Pocket', '2ª Edição', 31.00, 49.00, 1, 0),
(17, 17, '9788575421141', 'Capa Comum', 'Especial', 29.00, 46.00, 1, 0),
(18, 18, '9788551003394', 'Capa Dura', '1ª Edição', 26.00, 41.00, 1, 0),
(19, 19, '9788532511010', 'Capa Dura', 'Especial', 40.00, 59.00, 1, 0),
(20, 20, '9788595084743', 'Capa Comum', '1ª Edição', 32.00, 48.00, 1, 0),
(21, 21, '9788598078398', 'Pocket', '2ª Edição', 25.00, 44.00, 1, 0),
(22, 22, '9788578270692', 'Capa Dura', 'Colecionador', 45.00, 64.00, 1, 0),
(23, 23, '9788576830171', 'Capa Comum', '1ª Edição', 25.00, 39.00, 1, 0),
(24, 24, '9788576572002', 'Capa Dura', 'Especial', 27.00, 42.00, 1, 0),
(25, 25, '9788539900012', 'Capa Comum', 'Atualizada', 36.00, 55.00, 1, 0),
(26, 26, '9788539900029', 'Brochura', 'Completa', 30.00, 47.00, 1, 0),
(27, 27, '9788539900036', 'Capa Dura', 'Universitária', 42.00, 63.00, 1, 0),
(28, 28, '9788539900043', 'Capa Comum', '1ª Edição', 39.00, 58.00, 1, 0),
(29, 29, '9788539900050', 'Brochura', 'Atualizada', 41.00, 61.00, 1, 0),
(30, 30, '9788539900067', 'Capa Comum', 'Ensino Médio', 32.00, 49.00, 1, 0),
(31, 31, '9788941234561', 'Capa Luxo', 'Almeida', 55.00, 79.00, 1, 0),
(32, 32, '9788578608129', 'Capa Comum', '1ª Edição', 68.00, 45.00, 1, 0),
(33, 33, '9788573256981', 'Pocket', 'Clássico', 22.00, 39.00, 1, 0),
(34, 34, '9788578608136', 'Capa Dura', 'Especial', 26.00, 42.00, 1, 0),
(35, 35, '9788527505553', 'Capa Dura', 'Acadêmica', 60.00, 89.00, 1, 0),
(36, 36, '9788578608143', 'Capa Comum', '1ª Edição', 27.00, 44.00, 1, 0),
(37, 49, NULL, 'Capa comum', NULL, 30.00, 49.90, 1, 0),
(38, 50, NULL, 'Capa comum', NULL, 30.00, 49.90, 1, 2),
(39, 51, NULL, 'Capa comum', NULL, 36.00, 59.90, 1, 0),
(40, 52, NULL, 'Capa comum', NULL, 40.00, 64.90, 1, 0),
(41, 53, NULL, 'Capa comum', NULL, 36.00, 59.90, 1, 0),
(42, 54, NULL, 'Capa comum', NULL, 40.00, 64.90, 1, 0),
(43, 55, NULL, 'Capa comum', NULL, 40.00, 69.90, 1, 0),
(44, 56, NULL, 'Capa comum', NULL, 40.00, 69.90, 1, 0),
(45, 57, NULL, 'Capa comum', NULL, 40.00, 69.90, 1, 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `venda`
--

CREATE TABLE `venda` (
  `id_venda` int(11) NOT NULL,
  `data` datetime NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `cliente_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `venda`
--

INSERT INTO `venda` (`id_venda`, `data`, `valor_total`, `usuario_id`, `cliente_id`) VALUES
(1, '2026-05-22 00:00:00', 128.00, 1, 1),
(2, '2026-05-23 00:00:00', 67.00, 3, 9),
(3, '2026-05-24 00:00:00', 86.00, 2, 6),
(4, '2026-05-25 00:00:00', 88.00, 1, 3),
(5, '2026-05-26 00:00:00', 107.00, 3, 2),
(6, '2026-11-28 00:00:00', 101.90, 1, 9),
(7, '2026-11-28 04:49:58', 45.00, 1, 4),
(8, '2026-11-28 21:13:59', 139.80, NULL, 9),
(9, '2026-11-28 21:27:35', 49.90, NULL, 9),
(11, '2026-11-28 21:59:16', 39.00, 1, 9),
(12, '2026-11-29 19:37:06', 84.00, NULL, 9);

-- --------------------------------------------------------

--
-- Estrutura para tabela `venda_item`
--

CREATE TABLE `venda_item` (
  `id` int(11) NOT NULL,
  `venda_id` int(11) NOT NULL,
  `variacao_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `venda_item`
--

INSERT INTO `venda_item` (`id`, `venda_id`, `variacao_id`, `quantidade`, `preco_unitario`) VALUES
(1, 6, 43, 1, 69.90),
(2, 6, 4, 1, 32.00),
(3, 7, 32, 1, 45.00),
(4, 8, 43, 1, 69.90),
(5, 8, 45, 1, 69.90),
(7, 9, 38, 1, 49.90),
(8, 11, 5, 1, 39.00),
(9, 12, 24, 2, 42.00);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cliente_cpf_cnpj` (`cpf_cnpj`);

--
-- Índices de tabela `cliente_site`
--
ALTER TABLE `cliente_site`
  ADD PRIMARY KEY (`cpf`),
  ADD UNIQUE KEY `uq_cliente_site_email` (`email`);

--
-- Índices de tabela `estoque`
--
ALTER TABLE `estoque`
  ADD PRIMARY KEY (`id_estoque`),
  ADD UNIQUE KEY `uq_estoque_variacao` (`variacao_id`);

--
-- Índices de tabela `fornecedor`
--
ALTER TABLE `fornecedor`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_fornecedor_cnpj` (`cnpj`);

--
-- Índices de tabela `genero`
--
ALTER TABLE `genero`
  ADD PRIMARY KEY (`id_genero`);

--
-- Índices de tabela `livro`
--
ALTER TABLE `livro`
  ADD PRIMARY KEY (`id_livro`),
  ADD KEY `fk_livro_genero` (`id_genero`),
  ADD KEY `fk_livro_produto` (`produto_id`);

--
-- Índices de tabela `movimento_estoque`
--
ALTER TABLE `movimento_estoque`
  ADD PRIMARY KEY (`id_movimento_estoque`),
  ADD KEY `fk_movimento_variacao` (`variacao_id`),
  ADD KEY `fk_movimento_fornecedor` (`fornecedor_id`);

--
-- Índices de tabela `nota_fiscal_venda`
--
ALTER TABLE `nota_fiscal_venda`
  ADD PRIMARY KEY (`id_nota_fiscal`),
  ADD UNIQUE KEY `uq_nota_venda` (`venda_id`),
  ADD UNIQUE KEY `uq_numero_nota` (`modelo`,`serie`,`numero`);

--
-- Índices de tabela `pedido`
--
ALTER TABLE `pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pedido_cliente` (`cliente_cpf`);

--
-- Índices de tabela `pedido_item`
--
ALTER TABLE `pedido_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_item_pedido` (`pedido_id`),
  ADD KEY `idx_item_variacao` (`variacao_id`);

--
-- Índices de tabela `produto`
--
ALTER TABLE `produto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_produto_categoria` (`categoria_id`);

--
-- Índices de tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices de tabela `variacao`
--
ALTER TABLE `variacao`
  ADD PRIMARY KEY (`id_variacao`),
  ADD UNIQUE KEY `uq_variacao_isbn` (`isbn`),
  ADD KEY `fk_variacao_produto` (`produto_id`);

--
-- Índices de tabela `venda`
--
ALTER TABLE `venda`
  ADD PRIMARY KEY (`id_venda`),
  ADD KEY `fk_venda_usuario` (`usuario_id`),
  ADD KEY `fk_venda_cliente` (`cliente_id`);

--
-- Índices de tabela `venda_item`
--
ALTER TABLE `venda_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_venda_item_venda` (`venda_id`),
  ADD KEY `fk_venda_item_variacao` (`variacao_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `cliente`
--
ALTER TABLE `cliente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `estoque`
--
ALTER TABLE `estoque`
  MODIFY `id_estoque` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de tabela `fornecedor`
--
ALTER TABLE `fornecedor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `genero`
--
ALTER TABLE `genero`
  MODIFY `id_genero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `livro`
--
ALTER TABLE `livro`
  MODIFY `id_livro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de tabela `movimento_estoque`
--
ALTER TABLE `movimento_estoque`
  MODIFY `id_movimento_estoque` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT de tabela `nota_fiscal_venda`
--
ALTER TABLE `nota_fiscal_venda`
  MODIFY `id_nota_fiscal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `pedido`
--
ALTER TABLE `pedido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `pedido_item`
--
ALTER TABLE `pedido_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `produto`
--
ALTER TABLE `produto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `variacao`
--
ALTER TABLE `variacao`
  MODIFY `id_variacao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT de tabela `venda`
--
ALTER TABLE `venda`
  MODIFY `id_venda` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `venda_item`
--
ALTER TABLE `venda_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `estoque`
--
ALTER TABLE `estoque`
  ADD CONSTRAINT `fk_estoque_variacao` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id_variacao`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `livro`
--
ALTER TABLE `livro`
  ADD CONSTRAINT `fk_livro_genero` FOREIGN KEY (`id_genero`) REFERENCES `genero` (`id_genero`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_livro_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `movimento_estoque`
--
ALTER TABLE `movimento_estoque`
  ADD CONSTRAINT `fk_movimento_fornecedor` FOREIGN KEY (`fornecedor_id`) REFERENCES `fornecedor` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_movimento_variacao` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id_variacao`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `nota_fiscal_venda`
--
ALTER TABLE `nota_fiscal_venda`
  ADD CONSTRAINT `fk_nota_venda` FOREIGN KEY (`venda_id`) REFERENCES `venda` (`id_venda`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `pedido_item`
--
ALTER TABLE `pedido_item`
  ADD CONSTRAINT `fk_item_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedido` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_item_variacao` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id_variacao`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `produto`
--
ALTER TABLE `produto`
  ADD CONSTRAINT `fk_produto_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`id`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `variacao`
--
ALTER TABLE `variacao`
  ADD CONSTRAINT `fk_variacao_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `venda`
--
ALTER TABLE `venda`
  ADD CONSTRAINT `fk_venda_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_venda_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `venda_item`
--
ALTER TABLE `venda_item`
  ADD CONSTRAINT `fk_venda_item_variacao` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id_variacao`),
  ADD CONSTRAINT `fk_venda_item_venda` FOREIGN KEY (`venda_id`) REFERENCES `venda` (`id_venda`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
