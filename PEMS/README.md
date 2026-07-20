# Personal Expense Management System (PEMS)

API RESTful para gerenciamento de despesas pessoais desenvolvida com PHP 8.2+ e Yii2 Framework.

## Funcionalidades

- **Autenticação JWT** — Registro e login com token JWT (24h de validade)
- **CRUD de Despesas** — Criar, listar, visualizar, editar e excluir despesas
- **Filtros** — Por categoria (alimentação, transporte, lazer) e período (mês/ano)
- **Paginação** — Listagem paginada com `page` e `pageSize`
- **Isolamento de dados** — Cada usuário acessa apenas suas próprias despesas
- **Docker** — Ambiente completo com PHP 8.3 + Apache + MySQL 8.0

## Estrutura do Projeto

```
PEMS/
├── components/          # JwtAuth (filtro de autenticação), JwtComponent (geração/validação JWT)
├── config/              # Configurações: web.php, console.php, test.php, db.php, params.php
├── controllers/         # AuthController (registro/login), ExpenseController (CRUD despesas)
├── migrations/          # Migrations para tabelas user e expense
├── models/              # User (IdentityInterface), Expense (ActiveRecord com validações)
├── services/            # AuthService, ExpenseService (regras de negócio)
├── tests/
│   ├── Api/             # AuthCest, ExpenseCest (testes de integração com Codeception)
│   └── Support/         # Helpers e configurações de teste
├── web/
│   ├── index.php        # Entry point
│   └── assets/          # Assets (gerenciado pelo Yii2)
├── docker-compose.yml
├── Dockerfile
├── codeception.yml
├── composer.json
└── api.md               # Especificação completa da API
```

## Arquitetura e Decisões Técnicas

### Separação em Camadas (MVC + Services)

```
Request → Controller → Service → Model → DB
                ↑                    ↑
          JwtAuth (filtro)    ActiveRecord
```

- **Controllers**: Responsáveis apenas por receber requisições HTTP, extrair parâmetros e retornar respostas
- **Services**: Contêm toda a regra de negócio (validações, transformações, lógica de filtro/paginação)
- **Models**: ActiveRecord do Yii2 com regras de validação declarativas e relacionamentos

### Autenticação JWT

- `JwtComponent`: Geração e validação de tokens usando biblioteca `firebase/php-jwt`
- `JwtAuth`: Filtro de autenticação Yii2 que intercepta requisições e valida o Bearer token
- Tokens expiram em 24 horas
- Senhas armazenadas com hash bcrypt via `Yii::$app->security->generatePasswordHash()`

### Validações

- **User**: email obrigatório, formato válido, único no banco
- **Expense**: todos os campos obrigatórios, category restrita a `alimentacao|transporte|lazer`, amount > 0, expense_date formato Y-m-d

### Paginação

Implementada com `yii\data\Pagination` no `ExpenseService::list()`. Parâmetros: `page` (default 1) e `pageSize` (default 10).

## Requisitos

- Docker e Docker Compose
- PHP 8.2+ (para desenvolvimento local)
- MySQL 8.0 (via container)
- Composer (para desenvolvimento local)

## Instalação e Execução com Docker

```bash
# 1. Clonar o repositório
git clone https://github.com/MarcossVini/Personal-Expense-Management-System.git
cd Personal-Expense-Management-System/PEMS

# 2. Subir containers
docker-compose up -d --build

# 3. Instalar dependências (se vendor/ não existir)
docker-compose exec app composer install --no-interaction

# 4. Executar migrations
docker-compose exec app php yii migrate --interactive=0

# 5. Acessar API em http://localhost:8080
```

## Rodar Testes

```bash
# Gerar classes de suporte do Codeception
docker compose exec app vendor/bin/codecept build

# Executar todos os testes da API
docker compose exec app vendor/bin/codecept run Api --env php-builtin
```

## Testes Manuais (curl/PowerShell)

```powershell
# Registro
Invoke-RestMethod -Uri "http://localhost:8080/auth/register" -Method POST -ContentType "application/json" -Body '{"email":"user@test.com","password":"123456"}'

# Login (salvar token)
$res = Invoke-RestMethod -Uri "http://localhost:8080/auth/login" -Method POST -ContentType "application/json" -Body '{"email":"user@test.com","password":"123456"}'
$token = $res.token

# Criar despesa
Invoke-RestMethod -Uri "http://localhost:8080/expenses" -Method POST -ContentType "application/json" -Headers @{Authorization="Bearer $token"} -Body '{"description":"Almoço","category":"alimentacao","amount":35.50,"expense_date":"2026-07-20"}'

# Listar despesas
Invoke-RestMethod -Uri "http://localhost:8080/expenses" -Headers @{Authorization="Bearer $token"}

# Filtrar por categoria e mês
Invoke-RestMethod -Uri "http://localhost:8080/expenses?category=alimentacao&month=7&year=2026" -Headers @{Authorization="Bearer $token"}

# Ver despesa específica
Invoke-RestMethod -Uri "http://localhost:8080/expenses/1" -Headers @{Authorization="Bearer $token"}

# Atualizar despesa
Invoke-RestMethod -Uri "http://localhost:8080/expenses/1" -Method PUT -ContentType "application/json" -Headers @{Authorization="Bearer $token"} -Body '{"description":"Jantar","amount":45.00}'

# Deletar despesa
Invoke-RestMethod -Uri "http://localhost:8080/expenses/1" -Method DELETE -Headers @{Authorization="Bearer $token"}
```
