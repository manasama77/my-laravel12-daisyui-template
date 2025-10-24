# Testing Setup - PostgreSQL

## Database Test Configuration

Aplikasi ini menggunakan **PostgreSQL** untuk testing, bukan SQLite.

### Konfigurasi Database Test

**File**: `phpunit.xml`

```xml
<env name="DB_CONNECTION" value="pgsql"/>
<env name="DB_DATABASE" value="billing_passnet_db_test"/>
```

### Database Test Sudah Dibuat

Database test dengan nama `billing_passnet_db_test` telah dibuat dan migrasi telah dijalankan.

## Menjalankan Tests

### Semua Tests

```bash
php artisan test
```

### Test Spesifik

```bash
# Filter berdasarkan nama test
php artisan test --filter=AppearanceTest

# Test file spesifik
php artisan test tests/Feature/Settings/AppearanceTest.php
```

### Dengan Coverage (jika diperlukan)

```bash
php artisan test --coverage
```

## Reset Database Test

Jika perlu reset database test:

```bash
# Drop database
psql -U postgres -h 127.0.0.1 -p 5432 -c "DROP DATABASE billing_passnet_db_test;"

# Buat ulang
psql -U postgres -h 127.0.0.1 -p 5432 -c "CREATE DATABASE billing_passnet_db_test;"

# Jalankan migrasi
php artisan migrate --env=testing --database=pgsql --force
```

## Fresh Migration Saat Testing

Tests secara otomatis menggunakan `RefreshDatabase` trait untuk memastikan database bersih setiap test.

## Credentials Database

Menggunakan credentials yang sama dengan `.env`:

- **Host**: 127.0.0.1
- **Port**: 5432
- **Username**: postgres
- **Password**: (sama dengan .env)
- **Database**: `billing_passnet_db_test`

## Status Tests Terkini

✅ **36 tests passing** (81 assertions)

- Unit Tests: 1 passed
- Feature Tests: 35 passed
    - Auth Tests: 16 passed
    - Dashboard Tests: 2 passed
    - Settings Tests: 10 passed (termasuk 4 Appearance tests baru)
