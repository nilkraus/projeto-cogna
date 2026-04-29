# API de Cursos Cogna

Projeto academico da Unidade 4 da disciplina de Programacao Web. A proposta e criar uma API em PHP puro integrada ao MySQL para cadastrar e listar cursos de graduacao da Universidade Cogna, alem de uma interface em HTML, CSS e JavaScript para consumir essa API.

## Tecnologias utilizadas

- PHP puro
- MySQL/MariaDB
- HTML5
- CSS3
- JavaScript
- Fetch API
- XAMPP
- Git e GitHub

## Funcionalidades

- Listar cursos cadastrados no banco de dados.
- Cadastrar novos cursos pela interface web.
- API com suporte aos metodos `GET` e `POST`.
- Retorno de dados em JSON.
- Validacao basica dos campos obrigatorios.
- Tratamento de erros de conexao, metodo invalido e dados incompletos.
- Script SQL para criar banco, tabela e dados iniciais.

## Estrutura do projeto

```text
cogna/
+-- index.html
+-- README.md
+-- .gitignore
+-- api/
|   +-- config.php
|   +-- cursos.php
+-- css/
|   +-- style.css
+-- js/
|   +-- app.js
+-- database/
    +-- cogna.sql
```

## Como executar no XAMPP

1. Copie ou mantenha a pasta do projeto em:

```text
C:\xampp\htdocs\cogna
```

2. Abra o painel do XAMPP e inicie:

```text
Apache
MySQL
```

3. Acesse o phpMyAdmin:

```text
http://localhost/phpmyadmin
```

4. Importe o arquivo SQL:

```text
database/cogna.sql
```

5. Acesse o projeto no navegador:

```text
http://localhost/cogna
```

## Endpoints da API

### Listar cursos

```http
GET http://localhost/cogna/api/cursos.php
```

### Cadastrar curso

```http
POST http://localhost/cogna/api/cursos.php
Content-Type: application/json
```

Exemplo de corpo JSON:

```json
{
  "nome": "Engenharia de Software",
  "modalidade": "EAD",
  "duracao": "4 anos",
  "area": "Tecnologia",
  "descricao": "Curso focado em desenvolvimento de sistemas."
}
```

## Configuracao do banco

A conexao esta em `api/config.php` com a configuracao padrao do XAMPP:

```php
$host = 'localhost';
$dbname = 'cogna_db';
$user = 'root';
$password = '';
```

Caso seu MySQL tenha senha, altere o valor de `$password`.

## Git

Sugestao de comandos para versionar o projeto:

```bash
git init
git add .
git commit -m "Projeto Unidade 4 - API de cursos Cogna"
git branch -M main
git remote add origin https://github.com/seu-usuario/cogna.git
git push -u origin main
```

## Observacao

O GitHub armazena o codigo do projeto, mas nao executa PHP e MySQL. Para testar a API, utilize XAMPP, hospedagem PHP/MySQL ou um servidor configurado para backend.
