# PETRO TRACK – Smart Fuel Management System

Production-grade fleet fuel management platform for Sudan (currency: SDG). Supports Individuals, Companies, and Government entities, plus Fuel Stations. Bilingual (Arabic/English) with RTL/LTR, Cairo font, and brand identity: Royal Blue and Gold/Yellow.

## Tech Stack

- **Backend:** Laravel 10 (PHP 8.2+)
- **Auth:** Laravel Sanctum (token for API; cookie for Filament)
- **Admin Panels:** Filament 3 (Admin, Customer, Station)
- **DB:** MySQL or PostgreSQL
- **Cache/Queue:** Redis + Horizon (Horizon requires `ext-pcntl` on Linux; on Windows use `php artisan queue:work`)
- **Scheduler:** Laravel Scheduler (daily allocations at 00:05)
- **Storage:** Local or S3-compatible (private receipts)
- **Exports:** Laravel Excel, DomPDF
- **Localization:** Laravel lang (en, ar), timezone `Africa/Khartoum`

## Requirements

- PHP 8.2+ with extensions: pdo, mbstring, openssl, tokenizer, xml, ctype, json, bcmath
- Composer
- MySQL 8+ or PostgreSQL 13+
- Redis (optional, for queue/cache)

## Installation

1. **Clone and install dependencies**
   ```bash
   composer install
   # If you lack ext-gd/ext-pcntl on Windows: composer install --ignore-platform-reqs
   ```

2. **Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Edit `.env`: set `DB_*`, `APP_URL`, and `CORS_ALLOWED_ORIGINS` (comma-separated; no wildcards in production).

3. **Database**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

4. **Filament admin user (optional)**
   ```bash
   php artisan make:filament-user
   ```

5. **Scheduler (cron)**
   ```text
   * * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
   ```

6. **Queue (production)**
   - With Horizon: `php artisan horizon`
   - Or: `php artisan queue:work`

## Demo Accounts (after seeding)

| Panel   | URL         | Email              | Password  | Code (if required) |
|---------|-------------|--------------------|-----------|---------------------|
| Admin   | /admin      | admin@petrotrack.sd | password  | -                  |
| Customer| /customer   | customer@demo.sd   | password  | DEMO001 (company)  |
| Station | /station    | station@demo.sd     | password  | ST001 (station)    |
| API (attendant) | - | attendant@demo.sd   | password  | ST001              |

## API (v1)

Base: `/api/v1`

- **POST** `/login` – Body: `email`, `password`, optional `company_code` or `station_code`
- **POST** `/logout` – Bearer token
- **Attendant:** `POST /attendant/shift/start`, `POST /attendant/shift/end`, `POST /attendant/scan` (body: `qr_token`), `POST /attendant/confirm` (body: `vehicle_id`, `pin`, `amount`; header: `Idempotency-Key`)
- **Customer:** `GET /wallets`, `POST /wallets/transfer`, `GET/POST /vehicles`, `POST /vehicles/{id}/rotate-qr`

All amounts in **smallest unit** (SDG piastres). CORS allows only origins set in `CORS_ALLOWED_ORIGINS`; `Idempotency-Key` is allowed.

## Panels

- **Admin** (`/admin`): Subscription requests, plans, customers, stations, deposits, settlements, disputes, audit. **Access:** only users with the `admin` role can enter. Optionally set `ADMIN_ACCESS_PASSWORD` in `.env` to require a second password (one shared admin password) each session before viewing the dashboard.
- **Customer** (`/customer`): Vehicles, wallets, allocations, reports (requires `organization_id`).
- **Station** (`/station`): Attendants, shifts, transactions, settlement requests (requires `station_id`).

## Business Rules

- No negative wallet balances; all changes via ledger (`wallet_transactions`).
- 4-digit PIN: hashed, shown once at vehicle creation; 3 failed attempts → lock 15 minutes (configurable).
- QR: non-guessable token; rotate invalidates previous.
- Confirm fueling: requires open shift and valid PIN; idempotent by `Idempotency-Key` per station.

## Testing

```bash
php artisan test
```

Uses SQLite in-memory for tests. Unit tests cover wallet credit/debit; feature test covers fueling idempotency.

## License

Proprietary / as per your project.
