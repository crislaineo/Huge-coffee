-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 26/11/2026 às 22:45
-- Versão do servidor: 10.11.19-MariaDB
-- Versão do PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `cafeteria`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`) VALUES
(1, 'Cafés'),
(2, 'Bebidas'),
(3, 'Doces'),
(4, 'Salgados');

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `descricao` text DEFAULT NULL,
  `disponibilidade` enum('disponivel','indisponivel') NOT NULL DEFAULT 'disponivel'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `categoria_id`, `preco`, `descricao`, `disponibilidade`) VALUES
(1, 'Coado Especial - Hario V60', 1, 0.00, 'Grãos 100% arábica de torra média com notas suaves de caramelo e chocolate.', 'disponivel'),
(2, 'Expresso Duplo', 1, 0.00, 'Extração intensa e encorpada com crema veludada e finalização marcante.', 'disponivel'),
(3, 'Iced Matcha Latte', 2, 0.00, 'Chá verde matcha japonês batido com leite cremoso, servido bem gelado.', 'disponivel'),
(4, 'Cappuccino Cremoso', 1, 0.00, 'Expresso equilibrado com leite vaporizado sedoso e toque sutil de cacau.', 'disponivel'),
(5, 'Choux Cream de Baunilha', 3, 0.00, 'Massa leve e crocante recheada com creme artesanal de fava de baunilha.', 'disponivel'),
(6, 'Croissant Artesanal na Chapa', 4, 0.00, 'Massa folhada amanteigada de fermentação natural servida quentinha.', 'disponivel'),
(7, 'produto testee', 1, 0.00, 'teste php 3', 'disponivel');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo_acesso` enum('administrador','funcionario') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `usuario`, `email`, `senha`, `tipo_acesso`) VALUES
(1, 'usuario teste', 'teste123', 'teste123@gmail.com', '$2y$10$PauuFyc0tYFFNRL2/kVDg.rX5H2L6r.nD/m3zuaXhKSSBAfP/Yoay', '');

-- --------------------------------------------------------

--
-- Estrutura para tabela `variacoes_produto`
--

CREATE TABLE `variacoes_produto` (
  `id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `variacao` varchar(50) NOT NULL,
  `preco` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `variacoes_produto`
--

INSERT INTO `variacoes_produto` (`id`, `produto_id`, `variacao`, `preco`) VALUES
(1, 1, 'Xícara', 14.00),
(2, 2, '60 ml', 10.50),
(3, 3, '300 ml', 18.50),
(4, 4, '200 ml', 15.00),
(5, 5, 'Unidade', 16.00),
(6, 6, 'Unidade', 15.00),
(7, 7, 'unidade', 1.01);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices de tabela `variacoes_produto`
--
ALTER TABLE `variacoes_produto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produto_id` (`produto_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `variacoes_produto`
--
ALTER TABLE `variacoes_produto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `fk_produtos_categorias` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`);

--
-- Restrições para tabelas `variacoes_produto`
--
ALTER TABLE `variacoes_produto`
  ADD CONSTRAINT `fk_variacoes_produto` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
