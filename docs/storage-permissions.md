# Storage & log permissions (production)

If you see:

```text
The stream or file ".../storage/logs/laravel-YYYY-MM-DD.log" could not be opened in append mode: Permission denied
```

the web server user does not have write access to `storage/` and `bootstrap/cache/`.

**On the server** (e.g. `/var/www/html/sportsdata-odds/`), run:

```bash
# Use the user that runs PHP (often www-data for Apache/Nginx)
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

If your web server runs as a different user (e.g. `nginx`, `apache`), use that instead of `www-data`:

```bash
sudo chown -R nginx:nginx storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

To see which user runs PHP:

```bash
ps aux | grep -E 'php-fpm|apache|nginx'
```

After fixing permissions, the app can write logs again and you may then see the real application errors (e.g. "Undefined array key") in the log; those should be fixed in code as well.

## Running `php artisan` as `ec2-user`

Cron and SSH often use `ec2-user`, while Apache/Nginx runs as `www-data`. Log files created by the web app are owned by `www-data`, so artisan fails with **Permission denied** when logging API errors.

**Option A — run artisan as the web user (recommended for one-off tests):**

```bash
cd /var/www/html/sportsdata-odds
sudo -u www-data php artisan oddsscores:store
```

**Option B — allow `ec2-user` to write logs:**

```bash
sudo chgrp -R www-data storage bootstrap/cache
sudo chmod -R g+w storage bootstrap/cache
sudo usermod -aG www-data ec2-user
# log out and SSH back in so group membership applies
```

**Option C — reset ownership after a bad pull:**

```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```
