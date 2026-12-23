# Personal Finance

Aplicação de planejamento e organização financeira pessoal, desenvolvida
também como projeto de estudo.

O backend possui a estrutura inicial de lançamentos financeiros e o endpoint
`POST /api/transactions`, protegido por Sanctum. Login, cadastro e emissão de
tokens ainda não foram implementados.

## Lançamentos financeiros

O tipo (`income` ou `expense`) indica se o dinheiro entra ou sai. O valor
previsto (`expected_amount`) deve ser positivo, inclusive nas despesas.
O valor quitado (`settled_amount`) também deve ser positivo quando informado
e pode diferir do previsto.

Um lançamento pendente tem `settled_amount` e `settled_on` nulos. Para
registrar uma quitação, informe os dois campos juntos. A API devolve as
datas `expected_on` e `settled_on` no formato `AAAA-MM-DD`, sem horário.

O PostgreSQL também verifica os valores e o preenchimento da quitação
em inserções e atualizações feitas fora da API. Se houver lançamentos
inconsistentes, a migration que cria as restrições falha e preserva os dados.
Revise esses registros antes de tentar novamente.

## Tecnologias preparadas

- Laravel 13 e PHP 8.4.
- PostgreSQL 17.
- Docker Compose.
- Pest 4.
- Laravel Pint.
- Laravel Sanctum.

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

O `backend/.env.example` já usa o banco do Docker Compose. Se você tem um
`backend/.env` anterior, confira os valores locais.

```dotenv
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=personal_finance
DB_USERNAME=personal_finance
DB_PASSWORD=local_password
```

Esses valores correspondem ao PostgreSQL local definido no Compose.
A senha `local_password` é exclusiva do ambiente local.

Construa a imagem e instale as dependências:

```powershell
docker compose build api
docker compose run --rm --no-deps api composer install
```

O `composer install` usa as versões registradas no `backend/composer.lock`.
Mantenha esse arquivo versionado para reproduzir as dependências do projeto.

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
A API fica disponível em `http://localhost:8000`.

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
docker compose exec api ./vendor/bin/pest tests/Feature/TransactionConstraintsTest.php
```

Os testes usam o PostgreSQL local, no banco `personal_finance`,
compartilhado com a aplicação.

As migrations devem estar atualizadas antes da execução dos testes:

```powershell
docker compose exec api php artisan migrate
```

Os testes de persistência usam `DatabaseTransactions`: cada teste cria seus
próprios dados e desfaz as gravações com rollback. Eles não devem depender de
registros existentes. Os testes de validação com `Validator` não precisam de
transação.

A configuração de conexão está no `backend/phpunit.xml`, com os valores locais
forçados e `DB_URL` vazio. Não use `migrate:fresh` para preparar os testes no
banco local compartilhado.

## Estilo de código

Verificar a formatação sem alterar arquivos:

```powershell
docker compose exec api ./vendor/bin/pint --test
```

Aplicar as correções de formatação:

```powershell
docker compose exec api ./vendor/bin/pint
```

Após aplicar as correções, revise as alterações com `git diff`.

## Integração contínua

O workflow `.github/workflows/backend.yml` verifica pushes em `main` e
`chore/ambiente-inicial`, além de pull requests destinados à `main`.
Também pode ser iniciado manualmente pela aba Actions do GitHub.

Ele reutiliza o Dockerfile e o Compose para executar PHP 8.4 e PostgreSQL 17,
valida o Composer, instala as dependências pelo lock, gera uma `APP_KEY`,
aplica as migrations, executa os testes e verifica a formatação com Pint.

O `.env` e o banco são criados apenas para essa execução no runner do GitHub.
As credenciais correspondem ao banco descartável do Compose e do `phpunit.xml`;
nenhum segredo de produção é necessário. O serviço `db` mantém o hostname
esperado pelos testes. Os recursos do CI são removidos ao final da execução.

## Persistência

O volume `postgres_data` guarda os dados do PostgreSQL.
O volume `composer_dependencies` guarda as dependências PHP.

O comando `docker compose down -v` remove esses volumes e apaga
os dados locais do banco.

## Próximas etapas

- Implementar login, cadastro e emissão de tokens.
- Evoluir as regras e funcionalidades financeiras do MVP.
- Criar o frontend Expo.

O deploy e a avaliação de hospedagem gratuita ficam para uma etapa futura e
não são requisitos para concluir o ambiente inicial.
