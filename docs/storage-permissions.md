# Storage & log permissions (production)

If you see:

```text
The stream or file ".../storage/logs/laravel-YYYY-MM-DD.log" could not be opened in append mode: Permission denied
```

the web server user does not have write access to `storage/` and `bootstrap/cache/`.

## Step 1 — find the web/PHP user (do this first)

`www-data` exists on **Debian/Ubuntu**. On **Amazon Linux / RHEL**, Apache usually runs as **`apache`**, not `www-data` — `chown: invalid user: 'www-data:www-data'` means use a different user.

```bash
cd /var/www/html/sportsdata-odds

# Who owns existing log files?
ls -la storage/logs/ | head -5

# Who runs the web server?
ps aux | grep -E 'httpd|apache|nginx|php-fpm' | grep -v grep | head -5
```

Typical results:

| OS / stack        | User to use   |
|-------------------|---------------|
| Ubuntu + Apache   | `www-data`    |
| Amazon Linux httpd| `apache`      |
| Nginx + php-fpm   | `nginx`       |

Set a variable (example for Amazon Linux):

```bash
WEB_USER=apache
```

Or Ubuntu:

```bash
WEB_USER=www-data
```

## Step 2 — fix ownership

```bash
sudo chown -R $WEB_USER:$WEB_USER storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

## Step 3 — run artisan as that user

```bash
sudo -u $WEB_USER php artisan config:clear
# do not run config:cache on production (breaks /picks)
sudo -u $WEB_USER php artisan oddsscores:store
```

## Running `php artisan` as `ec2-user`

SSH/cron often use `ec2-user`, while the web app runs as `apache` (or `nginx`). Log files owned by the web user cause **Permission denied** when `ec2-user` runs artisan.

**Option A — run artisan as the web user (recommended):**

```bash
sudo -u apache php artisan oddsscores:store   # Amazon Linux; use your WEB_USER
```

**Option B — let `ec2-user` write to storage (replace `apache` with your WEB_USER):**

```bash
sudo chgrp -R apache storage bootstrap/cache
sudo chmod -R g+w storage bootstrap/cache
sudo usermod -aG apache ec2-user
# log out and SSH back in
```

**Option C — if `WEB_USER` does not exist**, create nothing; use the user shown on existing log files:

```bash
ls -la storage/logs/
# then: sudo chown -R THAT_USER:THAT_USER storage bootstrap/cache
```

After permissions are fixed, API errors (e.g. upstream CFL 500) log normally; `oddsscores:store` should continue other sports even when one sport fails.
