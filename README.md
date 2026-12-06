# Personal Finance

Aplicação de planejamento e organização financeira pessoal, desenvolvida
também como projeto de estudo.

O produto está em planejamento. O ambiente local do backend está configurado.

## Tecnologias preparadas

- Laravel 13 e PHP 8.4.
- PostgreSQL 17.
- Docker Compose.
- Pest 4.
- Laravel Pint.

O frontend com Expo, React Native e TypeScript está planejado.

## Estrutura

- `backend/` — aplicação Laravel.
- `compose.yaml` — serviços locais da API e do PostgreSQL.

## Pré-requisitos

- Git.
- Docker Desktop iniciado e configurado para containers Linux.

Execute os comandos abaixo na raiz do repositório.
Os exemplos de preparação do arquivo `.env` usam PowerShell.

## Primeira instalação

Crie a configuração local caso ela ainda não exista:

```powershell
if (!(Test-Path backend/.env)) {
    Copy-Item backend/.env.example backend/.env
}
```

Confira no `backend/.env` as configurações do banco:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=personal_finance
DB_USERNAME=personal_finance
DB_PASSWORD=local_password
```

Esses valores correspondem ao PostgreSQL local definido no Compose.

Construa a imagem e instale as dependências:

```powershell
docker compose build api
docker compose run --rm --no-deps api composer install
```

Prepare o banco e a aplicação:

```powershell
docker compose up -d db
docker compose run --rm api php artisan key:generate
docker compose run --rm api php artisan config:clear
docker compose run --rm api php artisan migrate
docker compose up -d api
```

A chave da aplicação é gerada na primeira instalação.
O arquivo `.env` contém a configuração local e deve permanecer fora do Git.

## Uso diário

Iniciar os serviços:

```powershell
docker compose up -d
```

Parar os serviços:

```powershell
docker compose stop
```

Consultar o estado dos containers:

```powershell
docker compose ps
```

Consultar os logs da API:

```powershell
docker compose logs --tail=50 api
```

## Verificações

Conferir as migrations:

```powershell
docker compose exec api php artisan migrate:status
```

Verificar a resposta HTTP do Laravel:

```powershell
(Invoke-WebRequest -Uri http://localhost:8000/up -UseBasicParsing).StatusCode
```

O resultado esperado é HTTP 200.

## Testes

Executar todos os testes:

```powershell
docker compose exec api php artisan test
```

Executar um arquivo específico:

```powershell
docker compose exec api ./vendor/bin/pest tests/Feature/ExampleTest.php
```

Os testes usam o PostgreSQL local, no banco `personal_finance`,
compartilhado com a aplicação.

As migrations devem estar atualizadas antes da execução dos testes:

```powershell
docker compose exec api php artisan migrate

## Persistência

O volume `postgres_data` guarda os dados do PostgreSQL.
O volume `composer_dependencies` guarda as dependências PHP.

O comando `docker compose down -v` remove esses volumes e apaga
os dados locais do banco.

## Próximas etapas

- Definir as regras de negócio e a modelagem do MVP.
- Preparar a API e a autenticação com Sanctum.
- Criar o frontend Expo.
- Configurar as verificações no GitHub Actions.
- Validar as opções gratuitas de hospedagem.