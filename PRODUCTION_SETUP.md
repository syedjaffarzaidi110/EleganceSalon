# Production Setup & Deployment Guide

## 1. Environment Configuration (.env)

Since we are moving to production, you need to update your `.env` file to disable debug mode and optimize performance.

**Action**: Open `C:\Users\S&Z LAPTOP\Desktop\eproject\.env` and change the following lines:

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=http://your-production-url.com
```

> **Warning**: When `APP_DEBUG=false`, detailed error pages are hidden. Check `storage/logs/laravel.log` for errors.

## 2. Frontend Assets (Critical)

For production, you **MUST** build the frontend assets. This fixes the "Vite manifest not found" error.

**Run this command**:
```bash
npm run build
```

## 3. Caching (Performance)

Run these commands to cache configuration and routes for speed:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 4. Database Backups

A backup script has been created at: `C:\Users\S&Z LAPTOP\Desktop\eproject\backup_db.bat`

### How to use:
1.  **Edit the script**: Right-click `backup_db.bat` -> Edit.
    -   Verify `MYSQL_DUMP_PATH`. If you are using XAMPP, it is likely correct. If using another setup, point it to your `mysqldump.exe`.
    -   Set `DB_PASSWORD` if your database has a password.
2.  **Run Manually**: Double-click just to test.
3.  **Automate (Task Scheduler)**:
    -   Open **Task Scheduler** on Windows.
    -   Create Basic Task -> "Daily Database Backup".
    -   Trigger: Daily.
    -   Action: Start a program -> Select `backup_db.bat`.

## 5. Maintenance Mode

If you need to update the site, put it in maintenance mode:

```bash
php artisan down
# ... do updates ...
php artisan up
```
