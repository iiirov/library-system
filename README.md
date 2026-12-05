# Library Management System (CS383 Project 1)

Laravel 11 · Blade + Bootstrap 5 · Chart.js · Sanctum REST API · SOAP endpoint · MCP server · Telegram bot

This package is an **overlay**: copy it over a fresh Laravel 11 project.

## 1. Install

```bash
composer create-project laravel/laravel library-system "11.*"
cd library-system
php artisan install:api          # installs Sanctum + routes/api.php + token migration
```

Copy everything from this package into the project, **overwriting** existing files
(`bootstrap/app.php`, `config/services.php`, `routes/web.php`, `routes/api.php`,
`app/Models/User.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Controllers/Controller.php`).
Append `.env.additions` to `.env`, then:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Open http://127.0.0.1:8000 . The SOAP endpoint needs the PHP `soap` extension (`extension=soap`).

## 2. Test accounts (password: `password`)

| Role | Email |
|------|-------|
| Admin | admin@library.test |
| Librarian | librarian@library.test |
| Member | member@library.test (+ member2..member13@library.test) |

Seed data: 15 users, 8 categories, 15 authors, 40 books, 45 loans.

## 3. RBAC matrix (config/permissions.php)

| Ability | Admin | Librarian | Member |
|---------|:-----:|:---------:|:------:|
| View dashboard (own stats for member) | ✔ | ✔ | ✔ |
| Full statistics and charts | ✔ | ✔ | ✘ |
| View / search books | ✔ | ✔ | ✔ |
| Create / edit books | ✔ | ✔ | ✘ |
| Delete books | ✔ | ✘ | ✘ |
| Manage authors and categories | ✔ | ✔ | ✘ |
| View all loans | ✔ | ✔ | ✘ (own only) |
| Issue / return loans | ✔ | ✔ | ✘ |
| Manage users and roles | ✔ | ✘ | ✘ |

## 4. REST API (Bearer token via Sanctum)

```bash
curl -X POST localhost:8000/api/login -H "Accept: application/json" \
     -d "email=member@library.test&password=password"
curl localhost:8000/api/books?q=clean -H "Authorization: Bearer <TOKEN>" -H "Accept: application/json"
```

| Method | Endpoint | Roles |
|--------|----------|-------|
| POST | /api/login | public (throttled) |
| GET | /api/me, POST /api/logout | any |
| GET | /api/books, /api/books/{id} | any |
| GET | /api/loans?status=overdue | any (members: own only) |
| POST | /api/loans | librarian, admin |
| PATCH | /api/loans/{id}/return | librarian, admin |

3rd-party app demo: open `client/index.html` in a browser (works against the API).

## 5. SOAP vs REST

`POST /soap/library` is a SOAP 1.1 endpoint (operations `searchBooks`, `getBookAvailability`).
Run `php soap-client-example.php` to see the XML request/response envelopes and compare them with
the JSON of the REST API.

## 6. MCP server

```bash
cd mcp-server && npm install
```

Claude Desktop config:

```json
{ "mcpServers": { "library": {
    "command": "node", "args": ["/absolute/path/mcp-server/index.js"],
    "env": { "LIBRARY_API_URL": "http://127.0.0.1:8000/api",
             "LIBRARY_EMAIL": "librarian@library.test", "LIBRARY_PASSWORD": "password" } } } }
```

Tools: `search_books`, `get_book`, `list_loans`, `issue_loan`, `return_loan`.

## 7. Telegram bot (bonus)

1. Create a bot with @BotFather, put the token in `TELEGRAM_BOT_TOKEN`.
2. Expose the app (e.g. ngrok) and call
   `https://api.telegram.org/bot<TOKEN>/setWebhook?url=<PUBLIC_URL>/telegram/webhook/<TELEGRAM_WEBHOOK_SECRET>`
3. In the web dashboard press **Generate Telegram link code**, then send `/link CODE` to the bot.
4. Commands: `/search text`, `/myloans`.

## 8. Tests

`php artisan test` (RBAC feature tests in `tests/Feature/RbacTest.php`).
