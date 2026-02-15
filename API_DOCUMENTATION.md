# API RESTful - Documentação

## Visão Geral

Esta é uma API RESTful construída com Laravel e autenticação JWT. Inclui gerenciamento de usuários e autenticação.

## Autenticação

A API usa **JWT (JSON Web Token)** para autenticação.

### Headers Obrigatórios

```
Authorization: Bearer <seu_token_jwt>
Accept: application/json
```

## Endpoints

### Autenticação

| Método | Endpoint | Descrição | Público |
|--------|----------|------------|---------|
| POST | `/api/auth/register` | Registrar novo usuário | ✅ |
| POST | `/api/auth/login` | Fazer login | ✅ |
| POST | `/api/auth/logout` | Fazer logout | ❌ |
| POST | `/api/auth/refresh` | Atualizar token | ❌ |
| GET | `/api/auth/me` | Dados do usuário atual | ❌ |

### Usuários (Recursos RESTful)

| Método | Endpoint | Descrição | Necessita Auth |
|--------|----------|------------|----------------|
| GET | `/api/users` | Listar usuários (paginado) | ✅ |
| POST | `/api/users` | Criar usuário | ✅ |
| GET | `/api/users/{id}` | Ver usuário específico | ✅ |
| PUT | `/api/users/{id}` | Atualizar usuário | ✅ |
| DELETE | `/api/users/{id}` | Deletar usuário | ✅ |

### Admin (Protegido por role)

| Método | Endpoint | Descrição | Necessita Auth |
|--------|----------|------------|----------------|
| GET | `/api/admin/stats` | Estatísticas dos usuários | ✅ (admin) |

### Público

| Método | Endpoint | Descrição | Necessita Auth |
|--------|----------|------------|----------------|
| GET | `/api/public` | Rota pública | ❌ |

---

## Exemplos de Requisições

### Registrar Usuário

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "João Silva",
    "email": "joao@email.com",
    "password": "123456"
  }'
```

**Resposta (201):**
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "id": 1,
    "name": "João Silva",
    "email": "joao@email.com",
    "role": "user",
    "created_at": "2025-12-15T23:00:00.000000Z"
  }
}
```

### Login

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "joao@email.com",
    "password": "123456"
  }'
```

**Resposta (200):**
```json
{
  "success": true,
  "message": "Token generated successfully",
  "data": {
    "access_token": "eyJ0eXAiOiJKV1Q...",
    "token_type": "bearer",
    "expires_in": 60
  }
}
```

### Listar Usuários

```bash
curl -X GET http://localhost:8000/api/users \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>"
```

**Resposta (200):**
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "name": "João Silva",
        "email": "joao@email.com",
        "role": "admin"
      }
    ],
    "per_page": 15,
    "total": 1
  }
}
```

### Criar Usuário (Admin)

```bash
curl -X POST http://localhost:8000/api/users \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Maria Santos",
    "email": "maria@email.com",
    "password": "123456",
    "role": "user"
  }'
```

### Atualizar Usuário

```bash
curl -X PUT http://localhost:8000/api/users/1 \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "João Atualizado"
  }'
```

**Resposta (200):**
```json
{
  "success": true,
  "message": "Updated successfully",
  "data": {
    "id": 1,
    "name": "João Atualizado",
    "email": "joao@email.com",
    "role": "user"
  }
}
```

### Deletar Usuário

```bash
curl -X DELETE http://localhost:8000/api/users/1 \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>"
```

**Resposta (200):**
```json
{
  "success": true,
  "message": "Deleted successfully",
  "data": null
}
```

---

## Códigos de Status HTTP

| Código | Significado |
|--------|--------------|
| 200 | OK - Requisição bem-sucedida |
| 201 | Created - Recurso criado com sucesso |
| 400 | Bad Request - Erro na requisição |
| 401 | Unauthorized - Não autenticado |
| 404 | Not Found - Recurso não encontrado |
| 422 | Unprocessable Entity - Erro de validação |
| 500 | Internal Server Error - Erro no servidor |

---

## Estrutura das Respostas

Todas as respostas seguem o padrão:

```json
{
  "success": true,
  "message": "Mensagem descritiva",
  "data": { ... }
}
```

Em caso de erro:

```json
{
  "success": false,
  "message": "Mensagem de erro",
  "errors": { ... }  // opcional
}
```

---

## Mudanças Realizadas (versão RESTful)

### Antes (não RESTful)
- `POST /auth/register` - verbo no endpoint
- `POST /auth/login` - mesmo endpoint para auth
- `GET /auth/profile` - "profile" como ação
- `PUT /auth/profile` - ação no endpoint
- Respostas sem padronização

### Depois (RESTful)
- `POST /users` - recurso como substantivo
- `GET /users/{id}` - recurso específico
- `PUT /users/{id}` - atualização via HTTP
- `DELETE /users/{id}` - deleção via HTTP
- `GET /users/me` - usuário atual
- Respostas padronizadas com `success`, `message`, `data`

### Benefícios
1. **URLs previsíveis** - Recursos como substantivos plurais
2. **Métodos HTTP corretos** - GET, POST, PUT, DELETE
3. **Códigos de status** - Respostas semânticas
4. **Paginação** - Suporte nativo em listagens
5. **Validação** - Mensagens de erro estruturadas

---

## Instalação

```bash
# Instalar dependências
composer install

# Criar banco de dados
touch database/database.sqlite

# Executar migrações
php artisan migrate

# Gerar chave JWT
php artisan jwt:secret

# Iniciar servidor
php artisan serve
```
