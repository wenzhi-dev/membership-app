# Membership Application

A membership management system 

## Tech Stack

- **Framework:** Laravel 12
- **Language:** PHP 8.2+
- **Database:** MySQL
- **Frontend:** Bootstrap 5, jQuery, DataTables
- **Export:** Maatwebsite Excel (CSV/Excel export)
- **Build Tool:** Vite 7 (Node.js 21)

## Features

- **Member CRUD** – Create, read, update, soft-delete members
- **Address Management** – Multiple address types (Residential / Correspondence) with Singapore postal code format
- **Document Upload** – Profile image and proof-of-address (polymorphic relationship, supports Address-level documents)
- **Referral System** – Self-referencing relationship with unique referral codes and visual referral tree
- **Reward Promotions** – Tiered reward system with milestone-based processing
- **Scheduled Rewards** – Daily cron job to auto-process reward achievers
- **Search & Filter** – Filter members by name, email, status, gender; filter rewards by member, promotion, date range
- **CSV Export** – Export members and reward achievers to CSV
- **DataTables** – Server-side pagination with sorting

## Requirements

- PHP 8.2+
- Composer
- MySQL
- Node.js 21 (via nvm)

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd membership-app
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies & build assets**
   ```bash
   npm install
   npx vite build
   ```

4. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Then update `.env` with your database credentials:
   ```
   DB_DATABASE=membership_app
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

5. **Run migrations and seed the database**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Create storage symlink** (required for uploaded photos to be accessible)
   ```bash
   php artisan storage:link
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```
   Visit [http://localhost:8000](http://localhost:8000)

## Cron Job (Scheduled Rewards)

The application includes a daily scheduled command to process reward achievers automatically.

**Run manually:**
```bash
php artisan rewards:process-daily
```

**Set up the Laravel scheduler (production):**

Add the following entry to your server's crontab (`crontab -e`):
```
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

This runs the Laravel scheduler every minute, which will trigger `rewards:process-daily` once daily.

## Reward Tiers

| Referral Count | Tier   | Reward Amount |
|----------------|--------|---------------|
| 10             | Tier 1 | $100          |
| 50             | Tier 2 | $500          |
| 100            | Tier 3 | $1,000        |
| Every 10 after 100 | Bonus | $150       |