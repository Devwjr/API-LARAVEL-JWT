# API-JWT

Uma API RESTful construída com **Laravel 12** e **autenticação JWT** (JSON Web Token). Gerencia usuários com roles (admin/user) e fornece endpoints seguros para autenticação e CRUD de usuários.

## Tecnologias

- **Laravel 12** — Framework PHP
- **tymon/jwt-auth** — Autenticação JWT
- **SQLite** — Banco de dados (padrão, fácil de configurar)
- **ApiResponse Trait** — Respostas padronizadas (success, message, data)

## Funcionalidades

- Registro e login de usuários com JWT
- Refresh e logout de tokens
- CRUD completo de usuários (protegido por autenticação)
- Roles: **admin** e **user**
- Middleware de verificação de role (rota `/admin/stats` exclusiva para admin)
- Respostas padronizadas em JSON
- Documentação completa em `API_DOCUMENTATION.md`

## Requisitos

- PHP ^8.2
- Composer
- Extensões PHP: `pdo_sqlite`, `mbstring`, `openssl`, `json`, `tokenizer`

## Instalação

```bash
# 1. Clonar o repositório
git clone <seu-repo>
cd api-jwt

# 2. Instalar dependências
composer install

# 3. Configurar variáveis de ambiente
cp .env.example .env
php artisan key:generate

# 4. Configurar banco de dados SQLite
touch database/database.sqlite

# 5. Executar migrações
php artisan migrate

# 6. Gerar chave JWT
php artisan jwt:secret

# 7. Iniciar servidor
php artisan serve
```

## Endpoints

### Autenticação (públicos)

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | `/api/auth/register` | Registrar novo usuário |
| POST | `/api/auth/login` | Fazer login |
| POST | `/api/auth/refresh` | Atualizar token (público) |

### Autenticação (necessita token)

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | `/api/auth/logout` | Fazer logout |
| GET | `/api/auth/me` | Dados do usuário autenticado |

### Usuários (necessita token)

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | `/api/users` | Listar usuários (paginado) |
| POST | `/api/users` | Criar usuário |
| GET | `/api/users/{id}` | Ver usuário |
| PUT | `/api/users/{id}` | Atualizar usuário |
| DELETE | `/api/users/{id}` | Deletar usuário |

### Admin (necessita role admin)

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | `/api/admin/stats` | Estatísticas dos usuários |

### Público

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | `/api/public` | Rota pública de teste |

## Autenticação

Todos os endpoints protegidos exigem o header:

```
Authorization: Bearer <seu_token>
Accept: application/json
```

## Exemplo rápido

```bash
# Registrar
curl -X POST http://localhost:8000/api/auth/register \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"name":"Teste","email":"teste@email.com","password":"123456"}'

# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"teste@email.com","password":"123456"}'

# Listar usuários (usar token retornado no login)
curl -X GET http://localhost:8000/api/users \
  -H "Accept: application/json" \
  -H "Authorization: Bearer SEU_TOKEN_AQUI"
```

## Licença

MIT