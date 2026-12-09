# AeroQuiz — Quiz de Helicópteros

Projeto escolar em HTML, CSS, PHP e MySQL.

## Instalação no XAMPP

1. Copia a pasta do projeto para `C:\xampp\htdocs\helicoptero`.
2. Inicia Apache e MySQL no XAMPP.
3. Importa `database.sql` através do phpMyAdmin.
4. Abre `http://localhost/helicoptero`.

## Contas

- Administrador inicial: `admin` / `admin123`.
- Alunos: cria uma conta em **Criar conta**; as palavras-passe são guardadas com hash.
- As contas de aluno podem iniciar sessão, fazer o quiz e associar o resultado ao seu perfil.

Se já importaste a base de dados antes, não precisas de a apagar para adicionar esta funcionalidade: a tabela `utilizadores` já existe no esquema atual. Mantém `config.php` ajustado às credenciais locais do MySQL.

## Base de dados

- `utilizadores`: contas de aluno e administrador.
- `tipos_helicoptero`: categorias, descrições e funções.
- `perguntas`: perguntas do quiz e respostas corretas.
- `resultados`: pontuação, total, data e utilizador (opcional).

As fotografias são carregadas do Unsplash e precisam de ligação à Internet. Se não carregarem, o conteúdo e as restantes funções do site continuam disponíveis.
