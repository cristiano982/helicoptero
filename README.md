# AeroQuiz — Quiz de Helicópteros

Projeto escolar em HTML, CSS, PHP e MySQL.

## Instalação no XAMPP

1. Copie a pasta para `C:\xampp\htdocs\helicoptero`.
2. Abra o XAMPP e inicie Apache e MySQL.
3. Aceda a `http://localhost/phpmyadmin` e importe `database.sql`.
4. Confirme que `config.php` usa utilizador `root` e palavra-passe vazia.
5. Abra `http://localhost/helicoptero`.

## Conta administrativa

- Utilizador: `admin`
- Palavra-passe: `admin123`

Caso o phpMyAdmin tenha sido configurado com outra palavra-passe do MySQL, atualize `DB_PASS` em `config.php`. Não publique a conta administrativa com a palavra-passe padrão.

## Tabelas

- `utilizadores`
- `tipos_helicoptero`
- `perguntas`
- `resultados`

## Relações

- Cada pergunta pode pertencer a um tipo de helicóptero.
- Um resultado pode estar associado opcionalmente a um utilizador.
- A eliminação de um tipo coloca `tipo_id` das perguntas relacionadas como `NULL`.
