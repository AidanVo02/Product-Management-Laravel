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

## Requirement Docs

Tai lieu doi chieu theo tung yeu cau nam trong `docs/`:

- `docs/README.md`
- `docs/01-category-management.md`
- `docs/02-user-management.md`
- `docs/03-product-management.md`
- `docs/04-combined-catalog-page.md`
- `docs/05-order-management.md`
- `docs/06-auth-role-middleware.md`
- `docs/07-chatbot-support.md`
- `docs/08-order-status-email.md`
- `docs/09-online-payment.md`
- `docs/10-ui-differentiation.md`
- `docs/11-ui-style-aesthetics.md`

Tong ket nhanh:

- Da co: category, user, product, order, auth role, chatbot, UI co ban
- Chua hoan chinh: gui mail khi cap nhat don hang
- Chua co: thanh toan truc tuyen
