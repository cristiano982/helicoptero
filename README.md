# AeroQuiz — Quiz de Helicópteros

Projeto escolar em HTML, CSS, PHP e MySQL.

## Requisitos

- PHP 8+
- MySQL ou MariaDB
- XAMPP/WAMP/MAMP ou servidor Apache equivalente

## Instalação

1. Copia a pasta do projeto para `htdocs/helicoptero`.
2. Abre o phpMyAdmin em `http://localhost/phpmyadmin`.
3. Importa o ficheiro `database.sql`.
4. Verifica as credenciais da base de dados em `config.php`.
5. Abre `http://localhost/helicoptero`.

## Conta administrativa

- Utilizador: `admin`
- Palavra-passe: `admin123`

Importante: altera a palavra-passe antes de colocar o projeto numa plataforma pública.

## Estrutura da base de dados

- `utilizadores`: utilizadores e administradores.
- `tipos_helicoptero`: tipos e funções das aeronaves.
- `perguntas`: perguntas e opções do quiz.
- `resultados`: pontuações obtidas.

## Funcionalidades

- Página inicial com tipos de helicópteros.
- Quiz com perguntas vindas da base de dados.
- Cálculo e apresentação do resultado.
- Painel administrativo protegido por sessão.
- Gestão de tipos de helicóptero e perguntas.
- Histórico dos resultados.
