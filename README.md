# AI-Powered Notes Management System

A full-stack assignment project built with **Laravel 13** (PHP backend), **MySQL**, **AI semantic search** (embeddings + cosine similarity), **AI note summaries**, and an **AI-assisted frontend UI**.

## Features

| Feature | Endpoint | Method |
|---------|----------|--------|
| List notes (paginated) | `/api/notes?page=1&limit=10` | GET |
| Create note | `/api/notes` | POST |
| Get single note | `/api/notes/{id}` | GET |
| Update note | `/api/notes/{id}` | PUT |
| Delete note | `/api/notes/{id}` | DELETE |
| Semantic search | `/api/notes/search?q=your query` | GET |
| AI summary | `/api/notes/{id}/summary` | POST |

- Validation via Form Requests
- Proper HTTP status codes (201, 404, 422, etc.)
- Clean JSON via API Resources
- Rate limiting (60 req/min per IP)
- SQL injection prevention (Eloquent ORM)
- CORS enabled for API consumers

## Architecture

```
┌─────────────┐     HTTP      ┌──────────────────┐
│  Frontend   │ ────────────► │  Laravel API     │
│  (Blade UI) │               │  NoteController  │
└─────────────┘               └────────┬─────────┘
                                       │
                    ┌──────────────────┼──────────────────┐
                    ▼                  ▼                  ▼
            EmbeddingService   SemanticSearchService  SummaryService
                    │                  │                  │
                    └──────────┬───────┴──────────────────┘
                               ▼
                    AiClientInterface (OpenAI | Mock)
                               │
                    ┌──────────┴──────────┐
                    ▼                     ▼
              MySQL                  Redis (Docker cache)
              notes.embedding
```

**Clean architecture layers:**
- **Controllers** – HTTP layer only
- **Form Requests** – validation
- **Resources** – JSON transformation
- **Services** – business logic (embeddings, search, summaries)
- **Contracts** – swappable AI provider

## Database Schema

### `notes`

| Column | Type | Description |
|--------|------|-------------|
| id | bigint PK | Auto-increment |
| title | varchar(255) | Note title |
| content | text | Full note body |
| embedding | json nullable | Vector for semantic search |
| ai_summary | text nullable | Cached AI summary |
| created_at | timestamp | |
| updated_at | timestamp | |

## Quick Start (Local)

### Requirements

- PHP 8.2+
- Composer
- **MySQL 8+** (required)

### MySQL setup (Docker — recommended)

```bash
cd ai-notes-system
docker compose up -d mysql
./scripts/start-local.sh   # waits for MySQL + runs migrations
php artisan db:seed        # optional sample notes
php artisan serve
```

Your `.env` should match (already set in `.env.example`):

```env
DB_HOST=127.0.0.1
DB_PORT=3308
DB_DATABASE=ai_notes
DB_USERNAME=ai_notes
DB_PASSWORD=secret
```

> **Important:** MySQL must be running before you open the app. Start Docker Desktop, then `docker compose up -d mysql`.

### App setup (first time)

```bash
composer install
cp .env.example .env
php artisan key:generate
docker compose up -d mysql
php artisan migrate
php artisan serve
```

### Production deploy

```bash
cp .env.production.example .env
# Set APP_KEY, APP_URL, DB_*, OPENAI_API_KEY
php artisan config:cache
php artisan route:cache
php artisan migrate --force
```

Or full stack: `docker compose up --build -d`

Open **http://127.0.0.1:8000** for the UI. API base: **http://127.0.0.1:8000/api**.

Tests still use SQLite in-memory (`phpunit.xml`) so `php artisan test` works without MySQL.

### OpenAI (Production AI)

Set in `.env`:

```env
AI_PROVIDER=openai
OPENAI_API_KEY=sk-your-key-here
```

Without a key, `AI_PROVIDER=mock` uses a local embedding hash + extractive summary (good for demos and tests).

## Docker

```bash
docker compose up --build
```

- App: http://localhost:8080
- MySQL: port **3308** (host) → use `DB_PORT=3308` when connecting from your Mac to Docker MySQL
- Redis: port 6380 (cache + rate limiting ready)

For local `php artisan serve` against Docker MySQL only:

```env
DB_HOST=127.0.0.1
DB_PORT=3308
DB_DATABASE=ai_notes
DB_USERNAME=ai_notes
DB_PASSWORD=secret
```

## API Examples

### Create note

```bash
curl -X POST http://127.0.0.1:8000/api/notes \
  -H "Content-Type: application/json" \
  -d '{"title":"My Note","content":"Content here"}'
```

### Semantic search

```bash
curl "http://127.0.0.1:8000/api/notes/search?q=laravel%20api%20design"
```

### Generate summary

```bash
curl -X POST http://127.0.0.1:8000/api/notes/1/summary
```

## Tests

```bash
php artisan test
```

Includes feature tests for CRUD, pagination, search, and summary endpoints plus unit tests for semantic ranking.

## OpenAPI

See [openapi.yaml](./openapi.yaml). Import into Swagger UI or Postman.

## AI Tools Used

| Area | Tool | How |
|------|------|-----|
| Backend scaffolding | Cursor / Composer | Laravel project, migrations, services |
| Frontend UI | Cursor (AI-assisted) | Blade template, CSS, vanilla JS |
| API design | Cursor | REST routes, resources, validation |
| Documentation | Cursor | README, OpenAPI, architecture |

### Prompts Used (Examples)

1. *"Create a Laravel notes API with CRUD, pagination, validation, and JSON resources."*
2. *"Implement semantic search using embeddings stored in JSON and cosine similarity."*
3. *"Add OpenAI integration with a mock fallback for tests."*
4. *"Build a dark-themed notes UI with semantic search and AI summary buttons."*

## AI Usage Explanation

| Component | AI Role | Validation |
|-----------|---------|------------|
| Laravel structure | Generated & reviewed | `php artisan test`, manual API calls |
| Embedding/Summary services | Designed with AI, implemented with interfaces | Unit + feature tests, mock provider |
| Semantic search | Algorithm specified, code generated | Unit test asserts relevant note ranks first |
| Frontend UI | AI-generated layout/JS | Browser testing against live API |
| README / OpenAPI | AI-drafted, human-reviewed | Matches actual routes and schema |

**How generated code was validated:**
- PHPUnit test suite (CRUD, validation, search, summary)
- Manual `curl` / UI testing
- Pint/code style via Laravel defaults
- Mock AI provider for CI without external API costs

## Security

- **SQL injection**: Eloquent parameterized queries only
- **Validation**: `StoreNoteRequest`, `UpdateNoteRequest`, `SemanticSearchRequest`
- **Rate limiting**: `throttle:api` (60/min per IP)
- **Mass assignment**: `$fillable` on model
- **Error handling**: JSON errors for `api/*` routes

## Bonus Items Included

- Docker (`docker-compose.yml`, `Dockerfile`)
- Unit + Feature tests
- OpenAPI spec (`openapi.yaml`)
- Redis in Docker (cache store)
- Clean architecture (contracts, services, resources)

## Submission Checklist

- [x] Source code in `ai-notes-system/`
- [x] README with setup, API docs, schema, AI usage
- [ ] GitHub repository link (push after review)
- [ ] Screenshots/video demo (capture after running locally)

## License

MIT – assignment/demo project.
