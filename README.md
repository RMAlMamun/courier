# CourierSwift Laravel Application

CourierSwift is a three-tier courier service provider demo built with Laravel 12.

- Frontend tier: Blade dashboard for shipment booking and operations updates.
- Backend tier: Laravel controllers, models, validation, routing, and tests.
- Database tier: migrations for customers, delivery agents, packages, and shipment events.
- Deployment tier: Docker, Nginx, MySQL, and GitHub Actions CI/CD.

## Local Run

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File database/database.sqlite -Force
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Docker Three-Tier Run

```powershell
Copy-Item .env.example .env
php artisan key:generate
docker compose up -d --build
docker compose exec backend php artisan migrate --seed
```

Open `http://localhost:8080`.

The Docker stack contains:

- `frontend`: Nginx web tier.
- `backend`: Laravel PHP-FPM application tier.
- `database`: MySQL 8.4 data tier.

## CI/CD Pipeline

The workflow lives at `.github/workflows/ci-cd.yml`.

It runs on pull requests and pushes to `main`:

1. Installs PHP 8.2 dependencies.
2. Starts a MySQL service.
3. Generates the app key.
4. Runs database migrations.
5. Runs the Laravel test suite.
6. Builds the Docker image.
7. Deploys over SSH on `main` when deployment secrets exist.

Configure these GitHub repository secrets for deployment:

- `SSH_HOST`
- `SSH_USER`
- `SSH_PRIVATE_KEY`
- `APP_DIR`

The deploy step expects the server to have Git and Docker Compose installed, with `APP_DIR` pointing to a checked-out copy of this repository.

## Main Features

- Create courier shipments with sender, recipient, fee, weight, service level, and agent assignment.
- Track operational statuses from booking through delivery or exception.
- Record shipment events every time a status changes.
- View counts for total shipments, pending pickups, in-transit parcels, delivered-today volume, and monthly revenue.

## Test

```bash
php artisan test
```
