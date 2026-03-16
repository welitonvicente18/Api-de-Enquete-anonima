# API de Votação Anônima

Uma API REST desenvolvida com Laravel 12 para criação de enquetes e votação anônima utilizando tokens únicos.

O sistema permite criar enquetes, gerar tokens de votação e registrar votos sem identificar o usuário, garantindo anonimato.

---

# Tecnologias utilizadas

- PHP
- Laravel
- database.sqlite
- REST API
- Docker

---

# Entidades principais

### Enquete

Representa uma votação criada no sistema.

Campos:
- titulo
- descricao
- data_inicio
- data_fim
- status

---

### Opcao

Opções disponíveis para votação dentro de uma enquete.

Campos:

- descricao
- enquete_id

---

### Token

Token único utilizado para permitir um voto anônimo.

Campos:

- token
- enquete_id
- usado
- data_uso

---

### Voto

Registro de voto realizado.

Campos:

- opcao_id
- token

---

# 🔗 Endpoints da API

### Criar enquete

POST /api/enquetes

Body

```
{
  "titulo": "Qual linguagem você prefere?",
  "descricao": "Pesquisa sobre linguagens de programação",
  "data_inicio": "2026-01-01",
  "data_fim": "2026-12-31",
  "opcoes": [
    "PHP",
    "JavaScript",
    "Python"
  ]
}
```

---

### Gerar tokens

POST /api/enquetes/{id}/tokens

Body

```
{
  "quantidade": 100
}
```

---

### Votar

POST /api/votar

Body

```
{
  "token": "uuid-token",
  "opcao_id": 1
}
```

---

### Resultado da enquete

GET /api/enquetes/{id}/resultado

---

# ⚙️ Como executar o projeto

### Clonar o repositório

```
git clone https://github.com/seu-usuario/api-votacao-anonima.git
```

---

### Entrar no projeto

```
cd api-votacao-anonima
```

---

### Instalar dependências

```
composer install
```

---

### Configurar ambiente

Copie o arquivo de exemplo:

```
cp .env.example .env
```

Configure o banco de dados no `.env`.

---

### Gerar chave da aplicação

```
php artisan key:generate
```

---

### Executar migrations

```
php artisan migrate
```

---

### Iniciar servidor

```
php artisan serve
```

A API estará disponível em:

```
http://localhost:8000
```

---

# 🧪 Testando a API

Você pode testar a API utilizando:

- Postman
- Insomnia
- cURL

---

# 📌 Melhorias futuras

- autenticação de administradores
- envio de tokens por email
- dashboard de resultados
- exportação de resultados
- testes automatizados

---

# 📄 Licença

Este projeto foi desenvolvido para fins de estudo e portfólio.