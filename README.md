Projeto 1 - Programação Web (UNIPÊ)
Este projeto é uma extensão do CRUD de Clientes desenvolvido em sala de aula, como parte da avaliação da disciplina de Programação Web.




1. Tema Escolhido
O tema escolhido para o novo Módulo de Cadastro Completo (CRUD) foi o Aston Martin F1 Team.

O projeto implementa um CRUD completo para gerir os Pilotos da equipa, que funciona em paralelo com o CRUD de Clientes original.



2. Desafios Implementados
Além do CRUD de Pilotos, foram implementados os seguintes desafios:


Design Original (HTML/CSS): Foi criado um design original do zero, refletindo a identidade visual da Aston Martin F1. O projeto aplica um tema escuro, fundos de imagem com sobreposição semi-transparente e a técnica "Sticky Footer" (rodapé fixo).

Painel Administrativo Seguro: Foi criado um painel de administração (/admin/) protegido por um sistema de login com PHP e Sessões.

Sistema de Roteamento: O site público utiliza um roteador central (index.php) para carregar dinamicamente as páginas de conteúdo (conteudo.php, pilotos.php, clientes.php).

Busca Multi-Tabela: Foi criada uma página de busca (buscar.php) que utiliza UNION no SQL para pesquisar termos nas tabelas de pilotos e clientes simultaneamente.

3. Instruções para Rodar o Projeto
Instruções rápidas para rodar o projeto:

Banco de Dados: Crie um banco de dados no seu MySQL chamado projeto_1.


Importação do SQL: Execute o script SQL (fornecido na secção 4 abaixo) para criar as tabelas clientes, pilotos e usuarios.


Conexão: O ficheiro admin/config.inc.php está configurado para o utilizador padrão do XAMPP (root, sem senha).


Acesso ao Site Público: Navegue para http://localhost/projeto1/ (ou index.php).

Acesso ao Painel Admin: Navegue para http://localhost/projeto1/admin/ (ou admin/index.php).

Credenciais de Login:

Utilizador: admin

Senha: admin123

4. Estrutura do Banco de Dados (SQL)
Abaixo está o código SQL necessário para criar as três tabelas do projeto.


SQL

--
-- Base de Dados: `projeto_1`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `clientes`
-- (Base fornecida em aula)
--
CREATE TABLE `clientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clientes` varchar(255) NOT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `pilotos`
-- (Novo CRUD do Projeto 1 - Tema: Aston Martin F1)
--
CREATE TABLE `pilotos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `nacionalidade` varchar(100) DEFAULT NULL,
  `numero_carro` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
-- (Tabela para o sistema de login do Admin)
--
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Inserir o utilizador administrador padrão
-- (Login: admin / Senha: admin123)
--
INSERT INTO `usuarios` (`username`, `password`) VALUES
('admin', 'admin123');
