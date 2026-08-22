# TimeLog

TimeLog é um sistema web de controle de ponto e gestão de usuários desenvolvido em PHP. Ele permite que colaboradores registrem seus horários de entrada e saída, enquanto administradores conseguem gerenciar usuários e acompanhar relatórios de horas trabalhadas.

## Sobre o projeto

O sistema foi pensado para ser simples, direto e funcional. Cada usuário autenticado pode registrar seu ponto diário, e os administradores têm acesso a áreas de gestão e relatórios.

Entre os principais recursos estão:

- autenticação de usuários
- registro de ponto por dia
- cálculo de horas trabalhadas
- relatório mensal por colaborador
- relatório gerencial com faltas e totais do mês
- cadastro, edição e exclusão de usuários

## Tecnologias utilizadas

- PHP
- MySQL
- Composer
- Carbon
- PHPDotEnv

## Estrutura do banco de dados

O projeto utiliza duas tabelas principais:

### `users`

Armazena os dados de acesso e cadastro dos usuários.

- `id`: identificador do usuário
- `name`: nome completo
- `password`: senha criptografada
- `email`: e-mail de login
- `start_date`: data de admissão
- `end_date`: data de desligamento, quando existir
- `is_admin`: identifica se o usuário é administrador
- `hourly_salary`: valor da hora trabalhada

### `working_hours`

Armazena os registros de ponto de cada usuário por dia.

- `id`: identificador do registro
- `user_id`: usuário vinculado ao apontamento
- `work_date`: data do ponto
- `time1`: primeiro registro do dia
- `time2`: segundo registro do dia
- `time3`: terceiro registro do dia
- `time4`: quarto registro do dia
- `worked_time`: total de segundos trabalhados

Regras importantes:

- um usuário pode ter apenas um registro por dia
- o relacionamento entre `working_hours.user_id` e `users.id` garante a integridade dos dados
- ao excluir um usuário, os registros de ponto vinculados também são removidos pelo sistema

## SQL do banco

```sql
CREATE DATABASE timelog;

USE timelog;

CREATE TABLE users (
    id BIGINT(6) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    email VARCHAR(50) UNIQUE NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    is_admin BOOLEAN NOT NULL DEFAULT false,
    hourly_salary DECIMAL(10,2) NULL
);

CREATE TABLE working_hours (
    id BIGINT(6) AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT(6),
    work_date DATE NOT NULL,
    time1 TIME,
    time2 TIME,
    time3 TIME,
    time4 TIME,
    worked_time INT,

    FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT cons_user_day UNIQUE (user_id, work_date)
);
```

## Funcionalidades

### Login

Tela de autenticação para acesso ao sistema.

### Registro de ponto

O colaborador pode registrar os horários do dia. O sistema controla até quatro marcações:

- entrada
- saída para intervalo
- retorno do intervalo
- saída final

### Relatórios

O sistema possui:

- relatório mensal de horas por usuário
- relatório gerencial com total de horas e colaboradores ausentes no dia

### Gestão de usuários

Administradores podem:

- criar usuários
- editar usuários
- excluir usuários
- definir perfil de administrador
- definir salário por hora

## Telas do sistema

### Login

![Tela de login](public/assets/images/login.png)

### Registro de ponto

![Tela de ponto](public/assets/images/ponto.png)

### Relatório

![Tela de relatório](public/assets/images/relatorio.png)

## Como executar localmente

### 1. Instale as dependências

```bash
composer install
```

### 2. Configure o ambiente

Crie ou ajuste o arquivo `.env` com os dados do banco de dados:

```env
DB_DRIVER=mysql
DB_HOST=localhost
DB_PORT=3306
DB_NAME=timelog
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Crie o banco e as tabelas

Execute o SQL acima no seu MySQL.

### 4. Inicie o projeto

Você pode apontar seu servidor web para a pasta `public/` ou usar o servidor embutido do PHP:

```bash
php -S localhost:8000 -t public
```

### 5. Acesse no navegador

Abra `http://localhost:8000`

## Como executar com Docker

### 1. Verifique o arquivo `.env`

Para executar via Docker com um MySQL externo na sua máquina, o backend precisa apontar para o host do Windows. O `.env` do projeto já vem com `DB_HOST=host.docker.internal`:

```env
DB_HOST=host.docker.internal
DB_PORT=3306
DB_NAME=timelog
DB_USERNAME=root
DB_PASSWORD=mariadb
```

### 2. Suba o container da aplicação

Na raiz do projeto, execute:

```bash
docker compose up --build
```

Se preferir rodar em segundo plano:

```bash
docker compose up --build -d
```

### 3. Acesse a aplicação

Abra no navegador:

```bash
http://localhost:8080
```

### 4. Crie as tabelas no MySQL local

O Docker não cria o schema automaticamente. No seu MySQL externo, crie o banco `timelog` e as tabelas `users` e `working_hours` usando o SQL da seção acima.

### 5. Derrube os containers

Quando quiser parar tudo:

```bash
docker compose down
```

## Estrutura do projeto

- `Core/` - componentes centrais do sistema
- `Helpers/` - funções auxiliares globais
- `src/Controllers/` - controladores da aplicação
- `src/Models/` - modelos de acesso ao banco
- `resources/views/` - telas do sistema
- `public/assets/` - CSS, JavaScript e imagens
- `routes/web.php` - definição das rotas

## Licença

Projeto criado para fins de estudo e uso pessoal.
