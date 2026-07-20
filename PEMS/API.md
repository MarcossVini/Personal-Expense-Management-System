# API Specification — PEMS

Base URL: `http://localhost:8080`

All responses are JSON. Authenticated endpoints require `Authorization: Bearer <token>` header.

---

## 1. Autenticação

### 1.1 Registrar Usuário

```
POST /auth/register
```

**Request Body (JSON):**

```json
{
    "email": "user@example.com",
    "password": "123456"
}
```

**Response (200 OK):**

```json
{
    "message": "User created successfully",
    "user": {
        "id": 1,
        "email": "user@example.com"
    }
}
```

**Response (422 Unprocessable Entity):**

```json
{
    "errors": {
        "email": ["Email \"user@example.com\" has already been taken."]
    }
}
```

| Campo      | Tipo   | Obrigatório | Descrição                           |
| ---------- | ------ | ----------- | ----------------------------------- |
| `email`    | string | Sim         | E-mail válido e único               |
| `password` | string | Sim         | Senha (armazenada como bcrypt hash) |

---

### 1.2 Login

```
POST /auth/login
```

**Request Body (JSON):**

```json
{
    "email": "user@example.com",
    "password": "123456"
}
```

**Response (200 OK):**

```json
{
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "user": {
        "id": 1,
        "email": "user@example.com"
    }
}
```

**Response (401 Unauthorized):**

```json
{
    "message": "E-mail ou senha inválidos."
}
```

| Campo      | Tipo   | Obrigatório | Descrição            |
| ---------- | ------ | ----------- | -------------------- |
| `email`    | string | Sim         | E-mail cadastrado    |
| `password` | string | Sim         | Senha correspondente |

O token JWT tem validade de 24 horas e deve ser enviado no header `Authorization: Bearer <token>`.

---

## 2. Despesas

Todos os endpoints abaixo requerem autenticação (Bearer token).

### 2.1 Criar Despesa

```
POST /expenses
Authorization: Bearer <token>
```

**Request Body (JSON):**

```json
{
    "description": "Almoço no restaurante",
    "category": "alimentacao",
    "amount": 35.5,
    "expense_date": "2026-07-20"
}
```

**Response (201 Created):**

```json
{
    "id": 1,
    "user_id": 1,
    "description": "Almoço no restaurante",
    "category": "alimentacao",
    "amount": 35.5,
    "expense_date": "2026-07-20",
    "created_at": 1784560369,
    "updated_at": 1784560369
}
```

**Response (422 Unprocessable Entity):**

```json
{
    "errors": {
        "description": ["Description cannot be blank."],
        "category": ["Category is invalid."]
    }
}
```

| Campo          | Tipo    | Obrigatório | Valores Válidos                      |
| -------------- | ------- | ----------- | ------------------------------------ |
| `description`  | string  | Sim         | Máx. 255 caracteres                  |
| `category`     | string  | Sim         | `alimentacao`, `transporte`, `lazer` |
| `amount`       | decimal | Sim         | > 0.01                               |
| `expense_date` | date    | Sim         | Formato `YYYY-MM-DD`                 |

---

### 2.2 Listar Despesas

```
GET /expenses
Authorization: Bearer <token>
```

**Query Parameters:**

| Parâmetro  | Tipo   | Obrigatório | Descrição                                                   |
| ---------- | ------ | ----------- | ----------------------------------------------------------- |
| `category` | string | Não         | Filtra por categoria (`alimentacao`, `transporte`, `lazer`) |
| `month`    | int    | Não         | Mês para filtro (1-12). Requer `year`                       |
| `year`     | int    | Não         | Ano para filtro (ex: 2026). Requer `month`                  |
| `page`     | int    | Não         | Página atual (default: 1)                                   |
| `pageSize` | int    | Não         | Itens por página (default: 10)                              |

**Response (200 OK):**

```json
{
    "total": 25,
    "page": 1,
    "pageSize": 10,
    "data": [
        {
            "id": 1,
            "user_id": 1,
            "description": "Almoço no restaurante",
            "category": "alimentacao",
            "amount": 35.5,
            "expense_date": "2026-07-20",
            "created_at": 1784560369,
            "updated_at": 1784560369
        }
    ]
}
```

**Exemplos de filtros:**

```
GET /expenses?category=alimentacao                          # Filtra por categoria
GET /expenses?month=7&year=2026                             # Filtra por período
GET /expenses?category=transporte&month=7&year=2026         # Filtra por categoria + período
GET /expenses?page=2&pageSize=5                             # Paginação
```

---

### 2.3 Visualizar Despesa

```
GET /expenses/{id}
Authorization: Bearer <token>
```

**Path Parameters:**

| Parâmetro | Tipo | Descrição     |
| --------- | ---- | ------------- |
| `id`      | int  | ID da despesa |

**Response (200 OK):**

```json
{
    "id": 1,
    "user_id": 1,
    "description": "Almoço no restaurante",
    "category": "alimentacao",
    "amount": 35.5,
    "expense_date": "2026-07-20",
    "created_at": 1784560369,
    "updated_at": 1784560369
}
```

**Response (404 Not Found):**

```json
{
    "name": "Not Found",
    "message": "Expense not found",
    "code": 0,
    "status": 404
}
```

Só retorna despesas pertencentes ao usuário autenticado.

---

### 2.4 Atualizar Despesa

```
PUT /expenses/{id}
Authorization: Bearer <token>
```

**Request Body (JSON) — campos parciais permitidos:**

```json
{
    "description": "Jantar no restaurante",
    "amount": 42.9
}
```

**Response (200 OK):**

```json
{
    "message": "Expense updated successfully",
    "expense": {
        "id": 1,
        "user_id": 1,
        "description": "Jantar no restaurante",
        "category": "alimentacao",
        "amount": 42.9,
        "expense_date": "2026-07-20",
        "created_at": 1784560369,
        "updated_at": 1784560450
    }
}
```

**Response (404 Not Found):**

```json
{
    "name": "Not Found",
    "message": "Expense not found",
    "code": 0,
    "status": 404
}
```

Campos não enviados mantêm o valor anterior.

---

### 2.5 Excluir Despesa

```
DELETE /expenses/{id}
Authorization: Bearer <token>
```

**Path Parameters:**

| Parâmetro | Tipo | Descrição     |
| --------- | ---- | ------------- |
| `id`      | int  | ID da despesa |

**Response (200 OK):**

```json
{
    "message": "Expense deleted successfully"
}
```

**Response (404 Not Found):**

```json
{
    "name": "Not Found",
    "message": "Expense not found",
    "code": 0,
    "status": 404
}
```

---

## 3. Erros

### 3.1 Não Autenticado

Qualquer endpoint protegido sem token válido retorna:

```json
{
    "name": "Unauthorized",
    "message": "Token não informado",
    "code": 0,
    "status": 401,
    "type": "yii\\web\\UnauthorizedHttpException"
}
```

### 3.2 Token Inválido/Expirado

```json
{
    "name": "Unauthorized",
    "message": "Token inválido",
    "code": 0,
    "status": 401,
    "type": "yii\\web\\UnauthorizedHttpException"
}
```

### 3.3 Validação

Erros de validação retornam status 422 com os erros por campo:

```json
{
    "errors": {
        "field_name": ["Error message 1", "Error message 2"]
    }
}
```

---

## 4. Resumo dos Endpoints

| Método | Rota             | Auth | Descrição                                 |
| ------ | ---------------- | ---- | ----------------------------------------- |
| POST   | `/auth/register` | Não  | Registrar novo usuário                    |
| POST   | `/auth/login`    | Não  | Login e obtenção de token JWT             |
| POST   | `/expenses`      | Sim  | Criar despesa                             |
| GET    | `/expenses`      | Sim  | Listar despesas (com filtros e paginação) |
| GET    | `/expenses/{id}` | Sim  | Visualizar despesa                        |
| PUT    | `/expenses/{id}` | Sim  | Atualizar despesa                         |
| DELETE | `/expenses/{id}` | Sim  | Excluir despesa                           |
