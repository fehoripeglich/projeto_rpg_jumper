-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 12/12/2026 às 00:05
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
-- Banco de dados: `jumper_rpg`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `herois`
--

CREATE TABLE `herois` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `classe` varchar(50) NOT NULL,
  `raca` enum('Humano','Elfo','Anão','Orc','Smurf Rebaixado','Anjo','Demônio','Gosma') NOT NULL,
  `nivel` varchar(50) DEFAULT '0',
  `bio` text NOT NULL,
  `hp_maximo` int(11) NOT NULL,
  `hp_atual` int(11) NOT NULL DEFAULT 0,
  `avatar` varchar(255) DEFAULT 'avatar-atual.jpg',
  `elemento` enum('Fogo','Água','Terra','Relâmpago','Nenhum') DEFAULT NULL,
  `ataque` int(11) NOT NULL DEFAULT 10,
  `defesa` int(11) NOT NULL DEFAULT 10,
  `usuario_id` int(11) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `herois`
--

INSERT INTO `herois` (`id`, `nome`, `classe`, `raca`, `nivel`, `bio`, `hp_maximo`, `hp_atual`, `avatar`, `elemento`, `ataque`, `defesa`, `usuario_id`, `criado_em`) VALUES
(1, 'Shayva', 'Ladrão', 'Humano', '26', 'Ladrão mais conhecido da região de Carcosa, conhecido por ser extremamente nada silencioso, mas ainda conseguir sair impune de seus roubos.', 120, 120, 'uploads/avatar_1.jpg', 'Relâmpago', 14, 18, 1, '2026-11-17 22:22:11'),
(2, 'Cleitão', 'Suporte', 'Humano', '100', 'Um elfo que sabe magias básicas como cura e aumento de força e mana, mas continua estudando e treinando para ficar cada vez mais forte.', 85, 85, 'uploads/avatar_2.jpg', 'Fogo', 18, 27, 1, '2026-11-08 22:22:11'),
(6, 'Roberto, o Cego', 'Guerreiro', 'Orc', '543', 'O mano nasceu cego e verde, brutal', 100, 100, 'uploads/avatar_6.jpg', 'Nenhum', 10, 21, 1, '2026-10-03 22:22:11'),
(8, 'Orcão', 'Barbáro', 'Orc', '100', '', 90, 90, 'uploads/avatar_8.webp', 'Terra', 24, 27, 1, '2026-09-15 22:22:11'),
(9, 'Paulo', 'Bruxo', 'Humano', '25', '', 15, 15, 'uploads/avatar_9.png', 'Água', 15, 25, 1, '2026-09-06 22:22:11'),
(10, 'Kratos', 'Deus da Guerra', 'Humano', '75', 'FUCKING DEUS DA GUERRA HELL YEAH 🔥🔥🥀🥀', 100, 100, 'uploads/avatar_10.webp', 'Terra', 28, 18, 1, '2026-08-28 22:22:11'),
(13, 'Papa Pitufo', 'Smurf Curandeiro', 'Humano', '2', 'Sabias que los Pitufos, Papa Pitufo e Pitufina... San Pitufos?', 100, 100, 'uploads/avatar_13.jpg', NULL, 16, 17, 1, '2026-08-01 22:22:11'),
(14, 'Valdiney', 'Mendigo', 'Humano', '13', 'PERDEU TUDO NO TIGRINHO E AGORA TÁ PEGANDO CASADAS NA RUA🔥🔥🔥🔥🔥🔥🔥🔥🔥', 95, 95, 'uploads/avatar_14.gif', NULL, 29, 22, 1, '2026-07-23 22:22:11'),
(15, 'ronaudo', 'Guerreiro', 'Anão', '7', 'jogador de tenis profissional \r\noq ele disse:\'ronaldo\'', 100, 100, 'uploads/avatar_15.jfif', NULL, 14, 17, 2, '2026-11-26 22:22:11'),
(16, 'alberto', 'trabalhador', 'Humano', '2', 'é um programador em java e php \r\npai de 3 filhos\r\nfilha:feminista\r\nfilho:machista\r\nfilho:tiktoker\r\na procura de uma mulher\r\nusa tinder e facebook', 1, 1, 'uploads/avatar_16.jpeg', NULL, 11, 14, 2, '2026-11-17 22:22:11'),
(17, 'Sayori', 'Cinnamon bun', 'Humano', '15', 'Amiga de infância depressiva noo Sayoriii 😭😭😭😭', 100, 100, 'uploads/avatar_17.webp', NULL, 28, 27, 1, '2026-11-08 22:22:11'),
(18, 'bixo', 'sabido', 'Humano', '125', 'ele era muito sabido\r\n+100 de sabidagem', 12, 12, 'uploads/avatar_18.jfif', NULL, 22, 22, 2, '2026-10-30 22:22:11'),
(19, 'Cara do Absolute Cinema', 'Absolute Cinema', 'Humano', '67', 'Absolute Cinema', 55, 55, 'uploads/avatar_19.webp', NULL, 12, 23, 1, '2026-10-21 22:22:11'),
(20, 'fddfdf', '11', 'Anão', '13', 'deedef', 78, 78, 'uploads/avatar_20.jpg', NULL, 12, 22, 1, '2026-10-12 22:22:11'),
(21, 'cara emo', 'sinistro', 'Humano', '100', 'sinistro ele disse\r\nodeia setembro amarelo', 1000000000, 1000000000, 'uploads/avatar_21.jpg', NULL, 10, 10, 2, '2026-10-03 22:22:11'),
(22, 'Yuri', 'Arqueira', 'Elfo', '5', '', 100, 100, 'uploads/avatar_22.jpg', NULL, 10, 10, NULL, '2026-09-24 22:22:11'),
(23, 'lorenzetti', 'chuveiro', 'Humano', '100', 'chuveiro elétrico perigoso', 99999, 99999, 'uploads/avatar_23.jfif', NULL, 10, 10, NULL, '2026-09-15 22:22:11'),
(24, 'hydra', 'chuveiro reverso', 'Humano', '100', 'rival do lorenzetti', 1000, 1000, 'uploads/avatar_24.jpg', NULL, 10, 10, NULL, '2026-09-06 22:22:11'),
(25, 'Eletrolux das Brabas', 'Geladeira', 'Humano', '1', '', 150, 150, 'uploads/avatar_25.avif', NULL, 10, 10, NULL, '2026-08-28 22:22:11'),
(26, 'Natsuki', 'Maga', 'Anão', '5', 'Tsundere que gosta de cozinhar e é espancada pelo pai 😼🔥', 95, 95, 'uploads/avatar_26.jpg', NULL, 10, 10, 1, '2026-08-19 22:22:11'),
(27, 'Monika', 'Ladra', 'Humano', '5', 'Teve uma epifania das brabas e descobriu que tava num jogo, então começou a mexer nos códigos do jogo e ferrar com suas amiguinhas', 100, 100, 'uploads/avatar_27.jpg', NULL, 10, 10, 1, '2026-08-10 22:22:11'),
(28, 'Chara, o Anjo Caído', 'Genocida', 'Humano', '20', 'Uma humana que caiu no subsolo e começou um puta genocídio, aniquilando todos os monstros que viviam ali', 99, 99, 'uploads/avatar_28.webp', NULL, 10, 10, 1, '2026-08-01 22:22:11'),
(29, 'Frisk', 'Pacifista', 'Humano', '1', 'Humana que caiu no subsolo e fez amizade com todos os monstros, assim, os libertando dessa prisão e os levando pra superfície. Portadora da alma da Determinação ❤️', 20, 20, 'uploads/avatar_29.webp', NULL, 10, 10, 1, '2026-07-23 22:22:11');

-- --------------------------------------------------------

--
-- Estrutura para tabela `itens`
--

CREATE TABLE `itens` (
  `id` int(11) NOT NULL,
  `heroi_id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `tipo` enum('Arma','Armadura','Acessório','Poção') NOT NULL,
  `bonus_ataque` int(11) NOT NULL DEFAULT 0,
  `bonus_defesa` int(11) NOT NULL DEFAULT 0,
  `quantidade` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `itens`
--

INSERT INTO `itens` (`id`, `heroi_id`, `nome`, `tipo`, `bonus_ataque`, `bonus_defesa`, `quantidade`) VALUES
(1, 1, 'Espada Longa', 'Arma', 15, 0, 1),
(2, 1, 'Escudo de Ferro', 'Armadura', 0, 10, 1),
(3, 1, 'Poção de Vida', 'Poção', 0, 0, 3),
(4, 1, 'Espada Longa', 'Arma', 15, 0, 1),
(5, 1, 'Escudo de Ferro', 'Armadura', 0, 10, 1),
(6, 1, 'Poção de Vida', 'Poção', 0, 0, 3),
(7, 17, 'Cookie', 'Poção', 5, 0, 1),
(8, 1, 'café', 'Poção', 9, 7, 11),
(9, 16, 'notebook positivo', 'Arma', 1, 1, 1),
(10, 18, 'Mato', 'Poção', 55, 10, 1),
(11, 1, 'PASTELZÃO DE FRANGO RECHEADO', 'Poção', 999, 999, 1),
(12, 15, 'bola de futebol', 'Acessório', 1111111, 188888, 777777777),
(13, 19, 'bola de futebol', 'Armadura', 9, 7, 1),
(14, 18, 'Nome do item', 'Poção', 0, 0, 1),
(15, 14, 'Garrafa de Vidro Quebrada', 'Arma', 15, 0, 1),
(16, 18, 'Nome do item 2', 'Poção', 1, 1, 1),
(17, 18, 'Nome do item 2', 'Poção', 1, 1, 1),
(18, 18, 'Nome do item 2', 'Poção', 1, 1, 1),
(19, 18, 'Nome do item 2', 'Poção', 1, 1, 1),
(20, 18, 'Nome do item 2', 'Poção', 1, 1, 1),
(21, 18, 'Nome do item 2', 'Poção', 1, 1, 1),
(22, 18, 'Nome do item 2', 'Poção', 1, 1, 1),
(23, 18, 'Nome do item 2', 'Poção', 1, 1, 1),
(24, 22, 'Caneta do MC', 'Acessório', 10, 5, 1),
(25, 22, 'Faca de Cozinha', 'Arma', 15, 0, 1),
(26, 23, 'agua', 'Arma', 99, 12, 1000000),
(27, 25, 'Leite', 'Poção', 7, 15, 1),
(28, 25, 'Ovo', 'Poção', 15, 10, 12),
(29, 22, 'Xícara de Chá', 'Poção', 7, 15, 1),
(30, 25, 'Pizza pela metade', 'Poção', 25, 25, 1),
(31, 18, 'Nome do item 3', 'Poção', 1, 1, 1),
(32, 17, 'Corda', 'Acessório', -5, -5, 1),
(33, 26, 'Cupcake', 'Poção', 16, 9, 1),
(34, 21, 'corda com nó', 'Poção', 1, 1, 1),
(35, 27, 'Caixa de comando', 'Acessório', 50, 0, 1),
(36, 27, 'Caneta', 'Acessório', 3, 0, 1),
(37, 28, 'Faca Real', 'Arma', 99, 0, 1),
(38, 28, 'Pingente de Coração', 'Armadura', 0, 99, 1),
(39, 28, 'Barra de Chocolate', 'Poção', 25, 15, 1),
(40, 29, 'Graveto', 'Arma', 1, 0, 1),
(41, 29, 'Curativo', 'Armadura', 0, 1, 1),
(42, 10, 'Lâminas do Caos', 'Arma', 55, 8, 1),
(43, 29, 'Temmie Flakes', 'Poção', 1, 1, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `nick` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `senha_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `nick`, `email`, `senha_hash`) VALUES
(1, 'Henrique', 'Shayva46', 'henriquegamer839@gmail.com', '$2y$10$M5656WijNhqoWRRoRAMeEOwuAXMn8cE7cPwqLcrgPpntkUTR3XXYC'),
(2, 'felipe', 'fehoripe3kill', 'fehoripe3@gmail.com', '$2y$10$dgLZPCECki70n80JDrWbXelvFJ/l6Cvzl5nRaab4Ou9VapeEK1sGi'),
(23, 'ronaldo penaldo', 'ronaldete', 'fehoripe42@gmail.com', '$2y$10$wS3sjFlRg4PR4VR1MK67HeoVHZ3erutzlAnv3azxDG/1KDKK41aTq'),
(24, 'Henriquezin', 'Dust Sans', 'henriquegamer@gmail.com', '$2y$10$50qomvO2zpkBfj0zwIH93ug6Kobakp/eLhEfWLqjc5o2vcKcbDGZa');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `herois`
--
ALTER TABLE `herois`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `itens`
--
ALTER TABLE `itens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `heroi_id` (`heroi_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `herois`
--
ALTER TABLE `herois`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de tabela `itens`
--
ALTER TABLE `itens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `herois`
--
ALTER TABLE `herois`
  ADD CONSTRAINT `herois_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `itens`
--
ALTER TABLE `itens`
  ADD CONSTRAINT `itens_ibfk_1` FOREIGN KEY (`heroi_id`) REFERENCES `herois` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
