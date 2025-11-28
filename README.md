# VeracityHub

VeracityHub is a Laravel-powered API SaaS that provides metered API access with usage-based billing and no long‑term contracts. It includes role-based access control, API key management, and robust analytics to help teams build and scale integrations quickly.

## Key features

- Metered API access and usage analytics
- Role-based access control (RBAC)
- API key issuance, rotation, and revocation
- Database-backed queues for reliable background processing
- Password reset flows and webhook support
- First-class development experience

## Tech stack

- PHP 8.2+, Laravel 12
- MySQL (InnoDB)
- Database queue driver
- Bootstrap 5 (for any UI)
- jQuery/Javascript (dynamic interactions)
- Composer (PHP dependencies)

---

## Prerequisites

- PHP 8.2+
- Composer 2.x
- MySQL 8.x (or compatible)
- Node.js 18+ and npm
- OpenSSL, Git
- Optional: Docker + Laravel Sail

---

## 1) Local setup (without Docker)

1) Clone and enter the project
```shell script
# Bash
git clone veracityhub
cd veracityhub
```


2) Create your environment file
```shell script
# Bash
cp .env.example .env
```


3) Configure .env
```
# .env
APP_NAME="VeracityHub"
APP_ENV=local
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<your_database_name>
DB_USERNAME=<your_db_username>
DB_PASSWORD=<your_db_password>

# Queues
QUEUE_CONNECTION=database

# Mail (use log in local)
MAIL_MAILER=log
```


4) Install PHP dependencies and generate app key
```shell script
# Bash
composer install
php artisan key:generate
```


5) Run migrations
```shell script
# Bash
php artisan migrate
```


6) Seed roles and test users
```shell script
# Bash
php artisan db:seed
```

- This seeds the role matrix (e.g., Super Admin, Org Admin, Developer, Analyst, Read‑Only) and creates one development user per role for local testing.
- Default test credentials are defined in the seeders. For security, do not use them outside local development. Replace with your own values or update the seeders before using in any shared environment.
- Example placeholders:
    - Email: <seeded_email_placeholder>
    - Password: <seeded_password_placeholder>

7) Install and build frontend assets (if needed)
```shell script
# Bash
npm install
npm run dev
```


8) Start the app and queue worker
```shell script
# Bash
php artisan serve
php artisan queue:work
```

- If your database queue tables don’t exist yet, run:
```shell script
# Bash
php artisan queue:table
php artisan migrate
```


---

## 2) Docker setup (Laravel Sail)

1) Copy environment and set Sail driver
```shell script
# Bash
cp .env.example .env
# Optional: adjust DB_*, QUEUE_CONNECTION=database, and APP_URL=http://localhost
```


2) Install dependencies
```shell script
# Bash
composer install
```


3) Start the containers
```shell script
# Bash
./vendor/bin/sail up -d
```


4) Generate key, migrate, and seed
```shell script
# Bash
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed
```


5) Build assets (optional)
```shell script
# Bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```


6) Queue worker
```shell script
# Bash
./vendor/bin/sail artisan queue:work
```


---

## Seeding details

- Running db:seed will:
    - Create the application’s roles.
    - Create development users mapped to those roles for local testing.
- Credentials are intentionally generic for local use only. Treat them as placeholders and change them immediately if you deploy or share the environment.
- To reset and reseed your database during development:
```shell script
# Bash
php artisan migrate:fresh --seed
```


---

## Testing

- Run the test suite:
```shell script
# Bash
php artisan test
# or
./vendor/bin/pest
```


---

## API usage

- Authentication and access are enforced via roles and metered usage.
- Typical headers you might use:
    - Authorization: Bearer <your_token>
    - X-API-Key: <your_api_key>
- Refer to your environment and team documentation for the exact authentication method enabled in your deployment.

---

## Common tips

- If password reset emails are needed locally, keep MAIL_MAILER=log and view storage/logs/laravel.log for reset links.
- Ensure your MySQL user has permissions to create/alter tables.
- If queues aren’t processing, verify QUEUE_CONNECTION=database and that a queue worker is running.

---

## License

Copyright © 2025 Metrix Holdings Inc.
All rights reserved.

---

If you have any issues getting started locally, feel free to open an issue with your environment details and error messages.
