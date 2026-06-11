# 📚 Sistema de Cadastro de Livros — Laravel

Sistema simples de gerenciamento de livros (CRUD) desenvolvido em Laravel com Blade e SQLite.

---

## Requisitos

- PHP >= 8.1
- Composer
- Node.js (opcional, apenas se quiser compilar assets)
- Extensão SQLite habilitada no PHP

---

## Instalação Passo a Passo

### 1. Criar o projeto Laravel

```bash
composer create-project laravel/laravel biblioteca
cd biblioteca
```

### 2. Copiar os arquivos deste projeto

Substitua/adicione os seguintes arquivos no projeto recém-criado:

```
app/Http/Controllers/LivroController.php
app/Models/Livro.php
database/migrations/2024_01_01_000000_create_livros_table.php
database/seeders/LivroSeeder.php
database/seeders/DatabaseSeeder.php
resources/views/livros/layout.blade.php
resources/views/livros/index.blade.php
resources/views/livros/create.blade.php
resources/views/livros/show.blade.php
resources/views/livros/edit.blade.php
resources/views/livros/pagination.blade.php
routes/web.php
public/css/app.css
```

### 3. Configurar o banco de dados (SQLite)

Edite o arquivo `.env`:

```env
DB_CONNECTION=sqlite
# Remova ou comente as linhas DB_HOST, DB_PORT, DB_DATABASE (com caminho), DB_USERNAME, DB_PASSWORD
```

Crie o arquivo do banco:

```bash
touch database/database.sqlite
```

### 4. Executar as migrations

```bash
php artisan migrate
```

### 5. (Opcional) Popular com dados de exemplo

```bash
php artisan db:seed
```

### 6. Iniciar o servidor

```bash
php artisan serve
```

Acesse: **http://localhost:8000**

---

## Funcionalidades

| Rota                        | Método | Descrição                  |
|-----------------------------|--------|----------------------------|
| `/livros`                   | GET    | Listar todos os livros     |
| `/livros/create`            | GET    | Formulário de cadastro     |
| `/livros`                   | POST   | Salvar novo livro          |
| `/livros/{id}`              | GET    | Detalhes do livro          |
| `/livros/{id}/edit`         | GET    | Formulário de edição       |
| `/livros/{id}`              | PUT    | Atualizar livro            |
| `/livros/{id}`              | DELETE | Excluir livro              |

---

## Campos do Livro

| Campo               | Tipo    | Obrigatório |
|---------------------|---------|-------------|
| Título              | string  | ✅ Sim      |
| Autor               | string  | ✅ Sim      |
| Ano de Publicação   | integer | ✅ Sim      |
| Gênero              | string  | ❌ Não      |
| Quantidade de Páginas | integer | ❌ Não    |
| Status              | enum    | ✅ Sim      |

**Status possíveis:** `Disponível` | `Emprestado` | `Reservado`

---

## Estrutura de Arquivos

```
biblioteca/
├── app/
│   ├── Http/Controllers/
│   │   └── LivroController.php     ← CRUD completo
│   └── Models/
│       └── Livro.php               ← Model com fillable e status
├── database/
│   ├── migrations/
│   │   └── ..._create_livros_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── LivroSeeder.php         ← 8 livros de exemplo
├── resources/views/livros/
│   ├── layout.blade.php            ← Template base + modal exclusão
│   ├── index.blade.php             ← Listagem com filtros e stats
│   ├── create.blade.php            ← Formulário de cadastro
│   ├── show.blade.php              ← Visualização de detalhes
│   ├── edit.blade.php              ← Formulário de edição
│   └── pagination.blade.php        ← Paginação customizada
├── routes/
│   └── web.php                     ← Route::resource('livros', ...)
└── public/css/
    └── app.css                     ← Estilos sem dependências externas
```
