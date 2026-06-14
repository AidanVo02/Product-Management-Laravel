# Product Management Laravel

Laravel dashboard project with an AI chat page powered by Gemini.

## Requirements

- PHP 8.4+
- Composer
- Node.js 22+
- SQLite or MySQL

## Setup

1. Install dependencies:

```bash
composer install
npm install
```

2. Create your environment file:

```bash
cp .env.example .env
php artisan key:generate
```

3. Fill in your database and AI settings in `.env`:

- `DB_CONNECTION`
- `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` if you use MySQL
- `GEMINI_API_KEY`
- `GEMINI_MODEL`

4. Run migrations:

```bash
php artisan migrate
```

5. Start the app:

```bash
npm run dev
php artisan serve
```

## Useful Routes

- `/dashboard` - main dashboard
- `/chat` - full AI chat page
- `/chat/send` - chat API endpoint

## Notes

- `.env` is intentionally ignored from git.
- GitHub Actions workflows live in `.github/workflows` and run lint/tests on push and pull request.
