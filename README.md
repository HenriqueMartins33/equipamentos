# EquiHub - Gestão de Equipamentos

Aplicação web de gestão de equipamentos, reservas, empréstimos e indisponibilidades.
Projeto da unidade curricular Programação Web 2026/2027.

Construído com Laravel 12, PHP, MySQL, Eloquent, Blade, Tailwind CSS e Sanctum.

## Autores

- Henrique Martins
- Newton Pereira
- Stylian Guillin

## Requisitos

- PHP 8.2 ou superior
- Composer
- Node.js e npm
- MySQL ou MariaDB

## Instalação

```bash
git clone https://github.com/HenriqueMartins33/equipamentos.git
cd equipamentos
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Cria uma base de dados vazia chamada `equipamentos` e ajusta no ficheiro `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=equipamentos
DB_USERNAME=root
DB_PASSWORD=
```

Cria as tabelas e os dados de exemplo:

```bash
php artisan migrate:fresh --seed
```

## Executar

Em dois terminais:

```bash
php artisan serve
npm run dev
```

A aplicação fica disponível em http://127.0.0.1:8000.

## Utilizadores de teste

Palavra-passe de todos: `password`

| Perfil | Email |
| --- | --- |
| Administrador | admin@uac.pt |
| Gestor | gestor@uac.pt |
| Utilizador | user@uac.pt |

O seeder cria também 5 utilizadores aleatórios (emails `example.org`) para testes de listagens.

## Funcionalidades

- Equipamentos e categorias: listagem com pesquisa e filtros, criação, edição e eliminação (administrador).
- Reservas: pedido, aprovação e cancelamento, com verificação de conflitos de datas.
- Empréstimos: levantamento e registo de devolução (gestor).
- Indisponibilidades: períodos em que um equipamento não pode ser reservado (gestor).
- Utilizadores: gestão de contas e perfis (administrador).
- Dashboard: total de equipamentos, estados, taxa de utilização, reservas pendentes, equipamentos mais reservados e reservas por utilizador.

## API REST

Prefixo `/api`. Todos os pedidos devem enviar o cabeçalho `Accept: application/json`.

### Autenticação

A API usa tokens do Laravel Sanctum. Sem token, todas as rotas (exceto o login) respondem `401`.

1. `POST /api/login` com `email` e `password` devolve um `token`.
2. Nos restantes pedidos envia o cabeçalho `Authorization: Bearer <token>`.
3. `POST /api/logout` invalida o token atual.
4. `GET /api/user` devolve o utilizador autenticado.

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@uac.pt","password":"password"}'
```

```bash
curl http://127.0.0.1:8000/api/equipamentos \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>"
```

### Recursos e permissões

| Recurso | Endpoints | Acesso |
| --- | --- | --- |
| Categorias | GET `/api/categorias` · GET `/api/categorias/{id}` | Qualquer utilizador autenticado |
| | POST `/api/categorias` · PUT, DELETE `/api/categorias/{id}` | Administrador |
| Equipamentos | GET `/api/equipamentos` · GET `/api/equipamentos/{id}` | Qualquer utilizador autenticado |
| | POST `/api/equipamentos` · PUT, DELETE `/api/equipamentos/{id}` | Administrador |
| Reservas | GET, POST `/api/reservas` · GET, PUT, DELETE `/api/reservas/{id}` | Qualquer utilizador autenticado |
| Empréstimos | GET, POST `/api/emprestimos` · GET, PUT, DELETE `/api/emprestimos/{id}` | Gestor |
| Indisponibilidades | GET, POST `/api/indisponibilidades` · GET, PUT, DELETE `/api/indisponibilidades/{id}` | Gestor |

Um utilizador sem a permissão necessária recebe `403`.

## Estrutura da base de dados

Tabelas: `users`, `categorias`, `equipamentos`, `reservas`, `emprestimos`, `indisponibilidades`, `personal_access_tokens`.
As migrations estão em `database/migrations` e os dados de exemplo em `database/seeders`.