# Server rebuild: SportsDataOdds on Ubuntu 24.04 (2026)

**Status:** planned 2026-10-30 · Phase 0 complete 2026-11-06 · build not started
**Owner:** Eric (ops) · **Developers:** Ian, Landogz
**Replaces:** EC2 `i-0985dc2d21fb6a9ee` (Amazon Linux 2, `ip-172-31-1-121`, us-east-1a)

This is the build-and-cutover runbook for moving the production site off its
current server. It is written so that someone who was not part of the planning
can carry it out, or rebuild the server again later. Tick boxes as you go and
record what you find in the [Recorded values](#recorded-values) section, so the
next person has facts rather than guesses.

## Why

| Problem on the current server | Consequence |
|---|---|
| Amazon Linux 2 reached end of life on 2026-06-30 | No OS security updates. A backlog of pre-EOL updates was never applied after an old `yum` conflict. |
| PHP 8.1.33 is Amazon's `amzn2extra` build (vendor "Amazon Linux") | **No patch exists for PHP2Shell** (CVE-2026-109618 / CVE-2026-109619, unauthenticated remote code execution, exploited in the wild). PHP 8.1 itself has been EOL since Dec 2025. |
| Apache prefork + mod_php | The highest-risk setup for PHP2Shell: the exploit fires before any application code runs. |
| t3.small, 2 GB RAM, no swap, MySQL on the same box | Two outages: disk full from binlogs (2026-09-16, see `incident-2026-09-21-binlog-growth.md`) and memory exhaustion (2026-10-01, again 2026-11-05). |

Stopgaps applied to the old server while this is built (2026-10-30):
`session.upload_progress.enabled = Off` in `/etc/php.ini`, and
`LimitRequestBody 10485760` in `/etc/httpd/conf.d/limit-request-body.conf`.
Neither is a fix. The new server is the fix.

## Decisions

| Decision | Choice | Reason |
|---|---|---|
| OS | **Ubuntu 24.04 LTS** | Matches the other rebuilt hosts. Supported to 2029. |
| PHP | **8.3 from Ubuntu's own packages** (not a PPA) | Canonical ships security fixes through `apt` (CorrAdmin got the PHP2Shell fix the same day). The code passes a PHP 8.3 check: every locked package allows it and `php -l` is clean across `app/`, `config/`, `routes/`, `database/` (checked 2026-10-30). Laravel 8 is only officially tested to PHP 8.1, so expect **deprecation notices** in the log; they are warnings, not failures. |
| Web server | **nginx + php-fpm** | Replaces Apache + mod_php. Matches `experts-stg`. |
| Database | **MariaDB, local on the new host, for now** | The environment standard is MariaDB. Moving `sports_odds` to RDS (`sportsdatadb-2`) is the intended next step but is deliberately *not* part of this change. |
| Instance | **t3.medium (4 GB), us-east-1d** | Double the memory for the same workload plus MariaDB. 1d is where `sportsdatadb-2` lives: the app already talks to it (Picks grading) and will move its own database there later. |
| Order | **Production host first**, dev host later as a copy of this recipe | The current server cannot be patched, so the new production host is the remediation. |
| Upload limits | **Unchanged from today** (`upload_max_filesize 2M`, `post_max_size 8M`) | One change at a time. See [Follow-ups](#follow-ups): several admin features validate uploads larger than the server allows. |

## What the app needs (from the code)

Facts gathered from the repo on 2026-10-30. Re-check them if this runbook is
used much later.

- **Four hostnames, all on one certificate:** `sportsdata.com`,
  `www.sportsdata.com`, `sportsdataodds.com`, `www.sportsdataodds.com`. All four
  point at the Elastic IP (checked 2026-11-05), so moving the IP needs no DNS
  change. **`sportsdata.com` is the main brand domain, not a leftover alias:**
  login links, email links, unsubscribe links and images use it, and some
  controllers call `https://sportsdata.com/api/weather/…` on the site itself.
  (Three controllers, as of 2026-11-05: the CBB, CFB and NFL `*ManageController`
  classes. Two more have the call commented out.) Each call needs a second web
  worker while the first waits, so these pages are sensitive to worker limits.
- **Laravel 8.83**, app timezone `America/New_York` (`config/app.php`). The
  scheduler uses the app timezone, so cron does not care about the system
  timezone, but **raw SQL `NOW()` / `CURDATE()` uses the database server's
  timezone**, which follows the system timezone. Match the old server exactly.
- **PHP extensions** required by the lock file: `mbstring`, `xml` (`dom`,
  `simplexml`, `xmlreader`, `xmlwriter`, `libxml`), `gd`, `zip`, plus the core
  ones bundled with PHP. The app also needs `pdo_mysql` and `curl`. Phase 0
  compares against the old server's full list.
- **Scheduler:** `app/Console/Kernel.php`, run every minute by cron as the web
  user. Uses the **file cache** for `withoutOverlapping()` locks, so cron must
  run as the same user as php-fpm, or locks fail (see `storage-permissions.md`).
- **No queue worker needed.** `app/Jobs/ProcessOddsBatch.php` exists but nothing
  dispatches it.
- **Two database connections:**
  - `mysql`: local `sports_odds` (~95 MB). All `utf8mb4_unicode_ci` except one
    table, **`teams_name`** (`latin1_swedish_ci`, 9 columns). No
    `utf8mb4_0900_ai_ci` anywhere, so no collation rewrite is needed for MariaDB.
  - `sports_db` (Picks grading): RDS **`sportsdatadb-2`**, database
    **`sd_experts_stgdb`**, user **`odds_stg`**, over TLS. This is the same
    database `experts-stg` and `playbook-api` use.
- **API client:** calls `playbook-api` with a Passport password grant. Host and
  credentials are in the **`sd_api_details`** table (row 1), not `.env`.
  `playbook-api` only accepts consumers on its `ufw` allow-list, **by private IP**.
- **Outbound HTTP:** Don Best (odds feed, production only), ESPN,
  basketball-reference, weather.gov / weatherapi.com, Anthropic (Job Jar), the
  experts site.
- **Uploaded files are not all in git.** They land in:
  - `storage/app/public/` (blog images, home-settings images; served via the
    `public/storage` symlink)
  - `storage/app/romper*.json` (four Romper data files, ignored by git)
  - `public/img/blog/`, `public/img/logos/`, `public/img/helmets/`. As of
    2026-11-05 these were all in git, but admin uploads can add to them, so
    copy them anyway.
- **`public/.htaccess`** does three things nginx must reproduce: gzip
  compression (team pages are ~2 MB of HTML and compress about 9:1, so this
  matters a lot), the front-controller rewrite, and redirecting trailing slashes.

---

## Phase 0: Record the old server (read-only)

Nothing in this phase changes the old server. SSH in as `ec2-user`, then:

- [ ] **PHP modules and settings**
  ```bash
  php -m > ~/old-php-modules.txt
  php -i | grep -E '^(memory_limit|max_execution_time|max_input_vars|upload_max_filesize|post_max_size|date.timezone) '
  grep -E '^(max_execution_time|max_input_time)' /etc/php.ini
  ```
  The second command matters because `php -i` reports the command-line values,
  and the command line always shows `max_execution_time` as 0. `/etc/php.ini` has
  the value web requests use.
- [ ] **Hostnames and TLS.** Which names does Apache answer to, and who issues the certificate?
  ```bash
  sudo httpd -S
  sudo ls /etc/letsencrypt/live/ 2>/dev/null
  sudo grep -rE '^(authenticator|renew_hook)' /etc/letsencrypt/renewal/ 2>/dev/null
  ```
- [ ] **Apache site rules.** Redirects and custom directives must be rebuilt in
  nginx. These files hold certificate paths, not keys:
  ```bash
  sudo sed -n '40,70p' /etc/httpd/conf/httpd.conf
  sudo cat /etc/httpd/conf/httpd-le-ssl.conf
  sudo sh -c 'cat /etc/httpd/conf.d/le-redirect-*.conf'
  sudo grep -vE '^[[:space:]]*(#|$)' /etc/httpd/conf.d/ssl.conf
  ```
- [ ] **Certificate renewal.** Confirm it works and find what triggers it:
  ```bash
  sudo certbot certificates
  systemctl list-timers --all | grep -i certbot
  sudo grep -rn certbot /etc/cron* /var/spool/cron 2>/dev/null
  sudo tail -30 /var/log/letsencrypt/letsencrypt.log
  sudo certbot renew --dry-run
  ```
- [ ] **Other apps on this server.** The old Wise Guys contest site is not being
  moved, but it may hold the only copy of its files and data:
  ```bash
  ls -la /var/www/html
  sudo du -sh /var/www/html/wiseguyscontest
  sudo grep -E '^(DB_HOST|DB_DATABASE)=' /var/www/html/wiseguyscontest/wiseguys/.env
  mysql -u root -p -e 'SHOW DATABASES;'
  ```
  Decide whether to archive anything before the old server is shut down.
- [ ] **Every crontab** (the scheduler line must be copied exactly):
  ```bash
  for u in root apache ec2-user; do echo "== $u"; sudo crontab -u "$u" -l 2>/dev/null; done
  ls -la /etc/cron.d/
  ```
- [ ] **Timezone of the OS and MySQL:**
  ```bash
  timedatectl | grep 'Time zone'
  sudo mysql -e "SELECT @@global.time_zone, @@system_time_zone, NOW();"
  ```
  (Use `mysql -u root -p` if `sudo mysql` is refused.)
- [ ] **Work that exists only on the server.** Untracked or ignored files,
  local edits, and stashes:
  ```bash
  cd /var/www/html/sportsdata-odds
  git status --porcelain
  git status --porcelain --ignored public storage/app | grep -v '^!! storage/app/public/.gitignore'
  git stash list
  git log -1 --format='%h %ad %s' --date=short
  ```
  Ten stashes existed on 2026-11-05. A fresh clone will not have them, so Phase 9
  saves them before cutover.
  Anything else must be understood before cutover.
- [ ] **Size of uploaded files:**
  ```bash
  du -sh storage/app/public public/img/blog public/img/logos public/img/helmets
  ```
- [ ] **`.env` key names** (names only, not values) so nothing is missed:
  ```bash
  cut -d= -f1 .env | grep -v '^#' | grep -v '^$'
  ```
- [ ] **The API host** the app calls:
  ```bash
  sudo mysql sports_odds -e "SELECT id, hostname FROM sd_api_details;"
  ```
- [ ] **Outbound IP allow-lists.** Ask: does Don Best (or any other provider)
  allow-list our server's public IP? After cutover the new server sends from the
  same Elastic IP, but **during testing it sends from a different IP**.

Write the results into [Recorded values](#recorded-values).

## Phase 1: AWS preparation

- [ ] **Launch the instance:** Ubuntu Server 24.04 LTS (x86_64), **t3.medium**,
  subnet in **us-east-1d**, 30 GB gp3 root volume, the existing key pair.
  Name it `SportsDataOdds-ubuntu` (rename after cutover). In the launch wizard
  also set:
  - **Storage → Encrypted: yes** (default `aws/ebs` key).
  - **Advanced details → Metadata version: V2 only (token required).** This limits
    what an attacker could read from the instance metadata service if the app were
    ever compromised.
  - **Advanced details → Termination protection: Enable.**
- [ ] **Daily snapshots.** EC2 console → Lifecycle Manager → EBS snapshot policy,
  targeting this instance's volume by tag: one snapshot a day, keep 7. This is
  the only automatic backup of the database until the S3 job in
  [Follow-ups](#follow-ups) exists.
- [ ] **New security group** `sportsdataodds-web`:
  - 22/tcp from the admin IP only
  - 80/tcp and 443/tcp from the **admin IP only until cutover**, then
    `0.0.0.0/0` and `::/0`
- [ ] Do **not** attach an Elastic IP yet. The production EIP `34.225.0.167`
  moves over at cutover.
- [ ] **Record the new private IP** (`172.31.x.x`).
- [ ] **`sportsdatadb-2` security group:** allow 3306/tcp from
  `sportsdataodds-web` (security group reference, not an IP).
- [ ] **`playbook-api` firewall:** add the new private IP to its `ufw` allow-list
  **now**. Leave the old IP until after cutover. If this is missed, every API call
  from the new server is refused the moment it goes live.
  ```bash
  # on playbook-api
  sudo ufw status numbered
  sudo ufw allow from <new-private-ip> to any port <port shown for 172.31.1.121> proto tcp comment 'SportsDataOdds ubuntu 2026-10'
  ```

## Phase 2: Base OS

SSH in as `ubuntu`.

- [ ] **Updates and basics:**
  ```bash
  sudo apt update && sudo apt -y full-upgrade
  sudo apt -y install unzip git curl acl
  sudo reboot
  ```
- [ ] **Timezone:** set it to whatever Phase 0 recorded for the old server:
  ```bash
  sudo timedatectl set-timezone UTC   # same as the old server (recorded 2026-11-05)
  ```
- [ ] **Swap** (2 GB). The old server had none, which is what turned memory
  pressure into outages:
  ```bash
  sudo fallocate -l 2G /swapfile && sudo chmod 600 /swapfile
  sudo mkswap /swapfile && sudo swapon /swapfile
  echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
  echo 'vm.swappiness=10' | sudo tee /etc/sysctl.d/90-swappiness.conf
  sudo sysctl --system
  ```
- [ ] **Automatic security updates** are on by default in Ubuntu 24.04. Confirm:
  ```bash
  systemctl is-enabled unattended-upgrades
  ```
  When PHP is updated, php-fpm must be restarted to load the fix. `needrestart`
  does this automatically on Ubuntu 24.04. Check after the next PHP update with
  `ps -o lstart= -C php-fpm8.3`.
- [ ] **journald cap** (so logs cannot fill the disk):
  ```bash
  sudo mkdir -p /etc/systemd/journald.conf.d
  printf '[Journal]\nSystemMaxUse=500M\n' | sudo tee /etc/systemd/journald.conf.d/size.conf
  sudo systemctl restart systemd-journald
  ```

## Phase 3: Packages

- [ ] **Install:**
  ```bash
  sudo apt -y install nginx mariadb-server composer certbot python3-certbot-nginx \
    php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring php8.3-xml php8.3-gd \
    php8.3-zip php8.3-curl php8.3-bcmath php8.3-intl php8.3-opcache
  ```
- [ ] **Compare PHP modules** with the old server. Copy `~/old-php-modules.txt`
  across, then:
  ```bash
  php -m > ~/new-php-modules.txt
  diff ~/old-php-modules.txt ~/new-php-modules.txt
  ```
  Anything listed with `<` is on the old server but not the new one. Install the
  matching `php8.3-*` package unless it is clearly unused.

  Two differences are expected and need no action. `bz2`, `pdo_sqlite` and
  `sqlite3` are on the old server, but the code does not use them (checked
  2026-11-05). `Zend OPcache` is only on the new server, because the old one never
  had it; it makes PHP faster and needs no app changes.
- [ ] **Confirm the PHP2Shell fix is in the installed package.** The version
  string stays `8.3.6` even when patched, so check the changelog:
  ```bash
  dpkg -l 'php8.3*' | grep ^ii
  zcat /usr/share/doc/php8.3-common/changelog.Debian.gz | grep -m3 -E '10961[89]'
  ```
  The second command must print a line mentioning CVE-2026-109618 or 109619.
  **Do not go live without it.**

## Phase 4: MariaDB

- [ ] **Tuning** for a 4 GB host shared with php-fpm:
  ```bash
  sudo vi /etc/mysql/mariadb.conf.d/90-sportsdataodds.cnf
  ```
  ```ini
  # SportsDataOdds 2026-10: sized for t3.medium shared with php-fpm.
  # The database is ~95 MB, so the buffer pool holds all of it.
  [mysqld]
  innodb_buffer_pool_size = 512M
  max_connections         = 50
  performance_schema      = OFF
  table_open_cache        = 400
  # Binary logging is off by default in Ubuntu's MariaDB. Leave it off unless
  # replication or point-in-time recovery is set up deliberately
  # (see incident-2026-09-21-binlog-growth.md).
  ```
  ```bash
  sudo systemctl restart mariadb
  ```
- [ ] **Database and user.** Use the **same username and password** as
  `DB_USERNAME` / `DB_PASSWORD` in the old `.env`, so `.env` needs fewer edits:
  ```bash
  sudo mariadb
  ```
  ```sql
  CREATE DATABASE sports_odds CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  CREATE USER '<DB_USERNAME>'@'localhost' IDENTIFIED BY '<DB_PASSWORD>';
  GRANT ALL PRIVILEGES ON sports_odds.* TO '<DB_USERNAME>'@'localhost';
  ```
  `ALL` on the one database is needed because developers run migrations.

## Phase 5: Application

Layout: code at `/var/www/sportsdata-odds`, owned by `ubuntu`, group
`www-data`. `storage/` and `bootstrap/cache/` are owned by `www-data`, the user
php-fpm and cron run as. `ubuntu` joins the `www-data` group so it can run
artisan without permission errors (Option B in `storage-permissions.md`).

- [ ] **Read-only GitLab deploy key** for this host:
  ```bash
  ssh-keygen -t ed25519 -f ~/.ssh/gitlab_deploy -C 'sportsdataodds-ubuntu deploy (read-only)' -N ''
  cat ~/.ssh/gitlab_deploy.pub
  ```
  Add it in GitLab → `sportsdata1/sportsdata-odds` → Settings → Repository →
  Deploy keys, **without** write access. Then:
  ```bash
  printf 'Host gitlab.com\n  IdentityFile ~/.ssh/gitlab_deploy\n  IdentitiesOnly yes\n' >> ~/.ssh/config
  chmod 600 ~/.ssh/config
  ```
- [ ] **Clone and install:**
  ```bash
  sudo mkdir -p /var/www/sportsdata-odds && sudo chown ubuntu:www-data /var/www/sportsdata-odds
  git clone git@gitlab.com:sportsdata1/sportsdata-odds.git /var/www/sportsdata-odds
  cd /var/www/sportsdata-odds
  composer install --no-dev --optimize-autoloader
  ```
  `--no-dev` leaves out PHPUnit and other development tools, which have no place
  on a public server.
- [ ] **Permissions:**
  ```bash
  sudo usermod -aG www-data ubuntu        # log out and back in afterwards
  sudo chown -R www-data:www-data storage bootstrap/cache
  sudo find storage bootstrap/cache -type d -exec chmod 2775 {} +
  sudo find storage bootstrap/cache -type f -exec chmod 664 {} +
  ```
  The `2` (setgid) on directories keeps new files in the `www-data` group.
  Still run artisan as `www-data` (`sudo -u www-data php artisan …`): files
  php-fpm creates are not group-writable, so running artisan as `ubuntu` can hit
  the same log-permission errors as on the old server.
- [ ] **RDS certificate bundle** in Ubuntu's standard location (the old server
  used the Red Hat path `/etc/pki/rds/`):
  ```bash
  sudo curl -fsSo /etc/ssl/certs/rds-global-bundle.pem https://truststore.pki.rds.amazonaws.com/global/global-bundle.pem
  ```
- [ ] **`.env`:** copy the old server's `.env` across with `scp` (never through
  chat or email), then edit:
  ```bash
  vi /var/www/sportsdata-odds/.env
  ```
  | Key | New value |
  |---|---|
  | `DB_HOST` | `127.0.0.1` |
  | `SPORTS_DB_SSL_CA` | `/etc/ssl/certs/rds-global-bundle.pem` |
  | `MAIL_MAILER` | **`log` until cutover**, so test runs cannot email anyone. Note the original value here: ______ |
  | `APP_ENV` / `APP_DEBUG` | `production` / `false` |

  Leave everything else as on the old server.
  ```bash
  sudo chown ubuntu:www-data .env && sudo chmod 640 .env
  php artisan storage:link        # as ubuntu: it writes the public/storage symlink, and public/ belongs to ubuntu
  ```

## Phase 6: Copy the data (test copy)

This copy is for testing. It is repeated at cutover, so it can be redone as
often as needed. It takes about two minutes.

- [ ] **Dump on the old server:**
  ```bash
  mysqldump -u root -p --single-transaction --routines --triggers --events \
    --set-gtid-purged=OFF --no-tablespaces --hex-blob --default-character-set=utf8mb4 \
    sports_odds | gzip > ~/sports_odds-$(date +%F-%H%M).sql.gz
  ```
  `--single-transaction` gives a consistent snapshot without locking the site.
- [ ] **Copy it to the new server** (`scp`, via your workstation if the two
  hosts cannot reach each other).
- [ ] **Check the dump before loading it** on the new server:
  ```bash
  zgrep -c 'utf8mb4_0900' sports_odds-*.sql.gz      # must print 0
  zgrep -c 'DEFINER=' sports_odds-*.sql.gz          # if not 0, see below
  ```
  If `DEFINER=` appears, views, triggers or routines name a MySQL user that will
  not exist on MariaDB. Note which ones before going further.
- [ ] **Load it.** This strips a MySQL 8-only clause that MariaDB rejects:
  ```bash
  zcat sports_odds-*.sql.gz \
    | sed -e "s#/\*!80016 DEFAULT ENCRYPTION='N' \*/##g" \
    | sudo mariadb sports_odds
  ```
  Record any error, fix it here in this runbook, and reload.
- [ ] **Compare row counts** between old and new. Run on **both** servers
  (`sudo mysql` on the old one, `sudo mariadb` on the new one), then diff the two
  files:
  ```bash
  sudo mysql -N -e "SELECT CONCAT('SELECT ''', table_name, ''', COUNT(*) FROM \`', table_name, '\`;') FROM information_schema.tables WHERE table_schema='sports_odds' AND table_type='BASE TABLE' ORDER BY table_name" \
    | sudo mysql -N sports_odds > counts-$(hostname).txt
  ```
  On the old server, if `sudo mysql` is refused, use `mysql -u root -p` in both
  places (it asks for the password twice).
  Busy tables may differ by a few rows if the site kept writing between the dump
  and the count. Anything else is a problem.
- [ ] **Copy uploaded files** that are not in git (paths from Phase 0):
  ```bash
  # on the old server
  cd /var/www/html/sportsdata-odds
  tar czf ~/uploads-$(date +%F).tgz storage/app/public storage/app/romper*.json public/img/blog public/img/logos public/img/helmets
  # on the new server, after copying the tarball across
  cd /var/www/sportsdata-odds && tar xzf ~/uploads-*.tgz
  sudo chown -R www-data:www-data storage/app/public storage/app/romper*.json
  git status --porcelain     # files that are in git and changed on the old server show here
  ```

## Phase 7: php-fpm and nginx

- [ ] **PHP settings:** keep today's values:
  ```bash
  sudo vi /etc/php/8.3/fpm/conf.d/90-sportsdataodds.ini
  ```
  ```ini
  ; SportsDataOdds 2026-10: same limits as the old server. See Follow-ups before raising them.
  memory_limit = 128M
  upload_max_filesize = 2M
  post_max_size = 8M
  session.upload_progress.enabled = Off
  expose_php = Off
  ```
  Do **not** set `memory_limit = -1`. An unbounded worker can take the database
  down with it, which is the failure pattern of the 2026-10-01 outage.
- [ ] **Apply the same memory limit to command-line PHP.** Ubuntu's PHP
  command-line config ships with `memory_limit = -1` (no limit), while the old
  server limited scheduled jobs to 128M. Keep the limit so a runaway job cannot
  use all the memory:
  ```bash
  echo 'memory_limit = 128M' | sudo tee /etc/php/8.3/cli/conf.d/90-sportsdataodds.ini
  php -i | grep '^memory_limit '
  ```
- [ ] **php-fpm worker cap.** The old Apache had none, which made the
  2026-10-01 outage self-reinforcing:
  ```bash
  sudo vi /etc/php/8.3/fpm/pool.d/www.conf
  ```
  ```ini
  pm = dynamic
  pm.max_children = 12
  pm.start_servers = 3
  pm.min_spare_servers = 2
  pm.max_spare_servers = 5
  pm.max_requests = 500
  ```
  ```bash
  sudo php-fpm8.3 -t && sudo systemctl restart php8.3-fpm
  ```
- [ ] **Catch-all that answers nothing.** Scanners mostly hit the bare IP, and
  the `isc` incident (2026-10-22) showed what a default site with an app behind
  it can leak:
  ```bash
  sudo rm /etc/nginx/sites-enabled/default
  sudo vi /etc/nginx/sites-available/000-catchall
  ```
  ```nginx
  # Requests for any name we do not serve: drop them. No docroot, no PHP.
  server {
      listen 80 default_server;
      listen [::]:80 default_server;
      listen 443 ssl default_server;
      listen [::]:443 ssl default_server;
      server_name _;
      ssl_protocols TLSv1.2 TLSv1.3;   # nginx uses this block's value for the whole port
      ssl_reject_handshake on;
      return 444;
  }
  ```
  This is a deliberate change: the old server answered requests made to its bare
  IP address with the site, and the new one drops them. Use a hostname instead.
- [ ] **The site.** The certificate files arrive in Phase 8. The only redirect to
  carry over is HTTP to HTTPS, which keeps the hostname the visitor used. Apache
  has no www or `sportsdata.com`/`sportsdataodds.com` redirect (checked 2026-11-05),
  so all four names stay as they are. Adding one would change where logins and
  cookies land. `wiseguyscontest.com` is deliberately left out: the old Apache
  config still lists it, but the domain no longer exists.
  ```bash
  sudo vi /etc/nginx/sites-available/sportsdata-odds
  ```
  ```nginx
  server {
      listen 80;
      listen [::]:80;
      server_name sportsdataodds.com www.sportsdataodds.com sportsdata.com www.sportsdata.com;
      location ^~ /.well-known/acme-challenge/ { root /var/www/letsencrypt; }
      location / { return 301 https://$host$request_uri; }
  }

  server {
      # Ubuntu 24.04 ships nginx 1.24, which does not accept the newer "http2 on;" line.
      listen 443 ssl http2;
      listen [::]:443 ssl http2;
      server_name sportsdataodds.com www.sportsdataodds.com sportsdata.com www.sportsdata.com;

      ssl_certificate     /etc/letsencrypt/live/sportsdataodds.com/fullchain.pem;
      ssl_certificate_key /etc/letsencrypt/live/sportsdataodds.com/privkey.pem;
      ssl_protocols TLSv1.2 TLSv1.3;   # same minimum as the old server

      root  /var/www/sportsdata-odds/public;
      index index.php;
      charset utf-8;
      server_tokens off;

      # Matches the old LimitRequestBody stopgap. PHP rejects anything over 8M anyway.
      client_max_body_size 10m;

      # Replaces the mod_deflate block in public/.htaccess. Team pages are ~2 MB of HTML.
      gzip on;
      gzip_vary on;
      gzip_comp_level 5;
      gzip_min_length 1024;
      gzip_types text/plain text/css text/xml application/javascript application/json
                 application/xml application/rss+xml image/svg+xml;

      # No dotfiles (.env, .git, .htaccess), except ACME challenges.
      location ~ /\.(?!well-known) { deny all; }

      location / {
          # Replaces "Redirect Trailing Slashes If Not A Folder" in public/.htaccess.
          if (!-d $request_filename) { rewrite ^/(.+)/$ /$1 permanent; }
          try_files $uri $uri/ /index.php?$query_string;
      }

      location = /favicon.ico { access_log off; log_not_found off; }
      location = /robots.txt  { access_log off; log_not_found off; }

      # Only index.php runs as PHP. It is the only PHP file in public/ (checked
      # 2026-11-11), so a .php file that lands in an upload folder cannot run.
      location = /index.php {
          include snippets/fastcgi-php.conf;   # contains try_files $fastcgi_script_name =404
          fastcgi_pass unix:/run/php/php8.3-fpm.sock;
          fastcgi_param HTTP_AUTHORIZATION $http_authorization;
          fastcgi_read_timeout 120s;
      }
      location ~ \.php$ { return 404; }
  }
  ```
  ```bash
  sudo mkdir -p /var/www/letsencrypt
  sudo ln -s /etc/nginx/sites-available/000-catchall /etc/nginx/sites-enabled/
  sudo ln -s /etc/nginx/sites-available/sportsdata-odds /etc/nginx/sites-enabled/
  ```
  `nginx -t` fails until the certificate exists (Phase 8).
- [ ] **Confirm** `snippets/fastcgi-php.conf` still contains
  `try_files $fastcgi_script_name =404;` (the Ubuntu default). Without it,
  php-fpm can be tricked into running uploaded files as PHP.

## Phase 8: TLS certificate

The old server uses Let's Encrypt through certbot's Apache plugin. One
certificate, named `sportsdataodds.com`, covers all four hostnames. **Renewal on
the old server is manual:** nothing schedules it (checked 2026-11-05). Someone runs
`certbot renew` as root, then reloads Apache. Check the expiry date before relying
on the copy, and renew on the old server first if under 30 days remain.

- [ ] **Copy `/etc/letsencrypt/` across** so HTTPS works the moment the IP moves:
  ```bash
  # old server
  sudo tar czf ~/letsencrypt.tgz -C /etc letsencrypt
  # new server, after copying the tarball across
  sudo tar xzf ~/letsencrypt.tgz -C /etc
  sudo nginx -t && sudo systemctl reload nginx
  ```
  The copied renewal settings still describe the old Apache server, so renewal
  is switched to nginx **after** cutover (Phase 10), once the domain points here.
  Re-issuing with the webroot method rewrites the renewal settings correctly in
  one step. Do not hand-edit them.

## Phase 9: Test before cutover

The scheduler stays **off** on the new server until cutover. Otherwise two
servers would both pull the Don Best feed and run the grading jobs, and the new
one would be writing to a test copy of the data.

- [ ] **Browse the new server privately.** On your workstation, point the
  hostnames at the new server's public IP with a hosts-file entry (Windows:
  `C:\Windows\System32\drivers\etc\hosts`, edited as Administrator):
  ```text
  <new-public-ip>  sportsdataodds.com www.sportsdataodds.com sportsdata.com www.sportsdata.com
  ```
  The security group only lets your IP in. Remove the line afterwards.
  The app's own calls to `https://sportsdata.com/api/weather/…` still reach the old
  server during testing, because the hosts-file entry only affects your workstation.
- [ ] **Pages to check:** home page, `/odds`, a team page (check it arrives
  gzip-compressed in the browser's network tab), `/finalscore`, `/results`,
  `/standings`, `/mlb2026`, `/nba4core`, `/2mins-matrix`, `/romper-lobby`, admin
  login and one admin screen, member login.
- [ ] **Artisan checks** (run as `www-data`):
  ```bash
  cd /var/www/sportsdata-odds
  sudo -u www-data php artisan about
  sudo -u www-data php artisan schedule:list          # flags must render bare (see Kernel.php)
  sudo -u www-data php artisan picks:db-check         # RDS sportsdatadb-2 over TLS
  sudo -u www-data php artisan oddsscores:store       # playbook-api: ufw allow-list + OAuth
  ```
  Do **not** run `mlb:sync-donbest` or other Don Best commands here. The feed is
  production-only, and the provider may allow-list our IP.
- [ ] **Read the log** for errors and PHP 8.3 deprecation notices:
  ```bash
  grep -cE 'production\.(ERROR|CRITICAL)' storage/logs/laravel-$(date +%F).log
  grep -oE 'Deprecated: .{0,120}' storage/logs/laravel-$(date +%F).log | sort | uniq -c | sort -rn | head -20
  ```
  Deprecations from `vendor/` are expected (Laravel 8 on PHP 8.3). Deprecations
  from `app/` go to the developers. Neither blocks cutover. Errors do.
  If the second command prints nothing, check `LOG_DEPRECATIONS_CHANNEL` in
  `.env`: when it is empty or `null`, Laravel discards deprecation notices.
- [ ] **Save the old server's git stashes** as patch files while the old server
  is still easy to reach, then copy them off with `scp` and ask the developers
  whether any are still needed:
  ```bash
  cd /var/www/html/sportsdata-odds
  git stash list > ~/stash-list.txt
  n=$(git stash list | wc -l); i=0
  while [ "$i" -lt "$n" ]; do git stash show -p "stash@{$i}" > ~/stash-$i.patch; i=$((i+1)); done
  ```
- [ ] **Tell Ian and Landogz** the server exists and ask them to click through
  their areas (through the hosts-file entry and an allowed IP).

## Phase 10: Cutover

Expect about 15 minutes of read-only time. Choose a quiet hour, not during
games.

**Everyone will be logged out.** Sessions are stored as files on the old server
(`SESSION_DRIVER=file`) and are deliberately not copied. Warn the developers and
members who need to know. Logging back in is all that is required.

- [ ] **Freeze deploys.** Tell Ian and Landogz: no merges to `main`, and no
  edits on either server, until cutover is confirmed.
- [ ] **Bring the new code up to date** (only if commits landed since Phase 5):
  ```bash
  cd /var/www/sportsdata-odds && git pull --ff-only && composer install --no-dev --optimize-autoloader
  ```
- [ ] **Old server: stop writes.**
  ```bash
  sudo crontab -u apache -e        # comment out the schedule:run line: "# cutover 2026-MM-DD EJK"
  cd /var/www/html/sportsdata-odds && sudo -u apache php artisan down
  ```
  Wait for any running `artisan` processes to finish: `pgrep -af artisan`.
- [ ] **Final data copy:** repeat Phase 6 (dump, copy, load, row counts,
  uploads). On the new server, drop and recreate the database first:
  ```bash
  sudo mariadb -e "DROP DATABASE sports_odds; CREATE DATABASE sports_odds CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
  ```
  Row counts must now match **exactly**, because nothing is writing.
- [ ] **New server: go live.**
  ```bash
  vi /var/www/sportsdata-odds/.env                    # MAIL_MAILER back to the original value
  cd /var/www/sportsdata-odds
  sudo -u www-data php artisan config:cache       # not route:cache: Laravel 8 refuses it while routes use closures
  sudo mkdir -p /var/log/sportsdata-odds && sudo chown www-data:www-data /var/log/sportsdata-odds
  sudo crontab -u www-data -e
  ```
  ```cron
  # Laravel scheduler. Same line as the old apache crontab (Phase 0), new path.
  * * * * * cd /var/www/sportsdata-odds && /usr/bin/php artisan schedule:run >> /var/log/sportsdata-odds/schedule.log 2>&1
  ```
- [ ] **Move the Elastic IP:** EC2 console → Elastic IPs → `34.225.0.167` →
  Associate → the new instance. This takes seconds and needs no DNS change.
  **Both servers change address when this happens, so expect your SSH sessions
  to drop.** The new server is now reached at `34.225.0.167`; SSH will warn that
  the host key changed, because your workstation remembers the old server at that
  address (`ssh-keygen -R 34.225.0.167` clears it). The old server loses that
  address; look up its new public IP in the EC2 console before you need it for a
  rollback.
- [ ] **Open the site:** security group `sportsdataodds-web`, set 80/443 to
  `0.0.0.0/0` and `::/0`.
- [ ] **Verify from outside** (no hosts-file entry):
  ```bash
  curl -sI https://sportsdataodds.com/ | head -5
  curl -sI https://sportsdata.com/ | head -5
  curl -sI http://34.225.0.167/                  # catch-all: no response (444)
  curl -s https://sportsdataodds.com/.env | head -1   # must be 403, not file contents
  curl -sI https://sportsdataodds.com/anything.php | head -1   # must be 404
  tail -f /var/log/sportsdata-odds/schedule.log  # scheduler runs each minute
  ```
- [ ] **Switch certificate renewal to nginx:**
  ```bash
  sudo certbot certonly --webroot -w /var/www/letsencrypt --cert-name sportsdataodds.com \
    -d sportsdataodds.com -d www.sportsdataodds.com -d sportsdata.com -d www.sportsdata.com \
    --force-renewal --deploy-hook 'systemctl reload nginx'
  sudo certbot renew --dry-run
  systemctl list-timers --all | grep -i certbot   # must list certbot.timer
  ```
- [ ] **Watch for one hour:** `storage/logs/laravel-*.log`,
  `/var/log/nginx/error.log`, `free -m`, and a few pages.
- [ ] **End the freeze.** Developers now deploy to the new server (see
  [Deploys after cutover](#deploys-after-cutover)).

### Rollback

If something serious is wrong in the first hours:

1. Associate the Elastic IP back to the old instance.
2. Old server: `sudo -u apache php artisan up`, and uncomment the apache crontab line.
3. New server: `sudo crontab -u www-data -r` (stop its scheduler).

Data written on the new server after cutover would then be missing from the old
one. Dump `sports_odds` from the new server first if that matters.

## Phase 11: After cutover

- [ ] **Old server:** after 24 hours without problems, **stop** it (do not
  terminate). Take a snapshot. Terminate after about two weeks.
- [ ] **`playbook-api`:** remove `172.31.1.121` from its `ufw` allow-list.
- [ ] **Backups:** the local MariaDB has no automatic backups. Until the database
  moves to RDS, set up a nightly `mysqldump` to S3. This needs a bucket, an IAM
  role for the instance, and a script. It is a separate task, tracked under
  [Follow-ups](#follow-ups). Until it is done, the daily snapshots from Phase 1
  are the backup. Confirm the first ones exist.
- [ ] **Log rotation** for the scheduler log:
  ```bash
  sudo vi /etc/logrotate.d/sportsdata-odds
  ```
  ```text
  /var/log/sportsdata-odds/*.log {
      weekly
      rotate 8
      compress
      missingok
      notifempty
      copytruncate
  }
  ```
- [ ] **Update the AWS environment document:** instance ID, AZ, private IP, OS,
  PHP, `sportsdatadb-2` consumers (add SportsDataOdds via `sd_experts_stgdb`).
- [ ] **Rename** the instance to `SportsDataOdds`, and the old one to
  `SportsDataOdds-AL2-retired`.

### Deploys after cutover

Same as before, new path and user:

```bash
cd /var/www/sportsdata-odds
git pull --ff-only
composer install --no-dev --optimize-autoloader   # only when composer.lock changed
sudo -u www-data php artisan migrate --force      # only when there are new migrations
sudo -u www-data php artisan config:cache         # whenever config/ or .env changed
```

The server caches config, so a new `config/*.php` key is invisible until
`config:cache` runs.

Developer SSH access to the new server is an open decision (see Follow-ups).
Until then, deploys go through Eric.

---

## Recorded values

Fill in during Phase 0 and the build. Date each entry.

| Item | Value |
|---|---|
| Old server PHP modules (2026-11-05) | Nothing unusual. `bz2`, `pdo_sqlite`, `sqlite3` are unused by the code. No OPcache. Compare again at Phase 3. |
| Old `memory_limit` / `max_input_vars` (2026-11-05) | 128M / 1000 |
| Old `max_execution_time` / `max_input_time` for web requests (2026-11-05) | 30 / 60. Both match Ubuntu's defaults, so no change is needed. |
| Old `upload_max_filesize` / `post_max_size` / `date.timezone` (2026-11-05) | 2M / 8M / not set |
| Hostnames served (2026-11-05) | `sportsdataodds.com`, `www.sportsdataodds.com`, `sportsdata.com`, `www.sportsdata.com`. Also `wiseguyscontest.com` and `www.`: domain no longer exists, not carried over. |
| TLS (2026-11-05) | Let's Encrypt, certificate name `sportsdataodds.com`, covers the four hostnames, authenticator `apache`, no `renew_hook`. |
| Certificate renewal (2026-11-05) | **Manual.** No crontab entry, cron folder job or systemd timer; root's shell history shows `certbot renew` run by hand. Dry run succeeded for all four hostnames. Apache must be reloaded after each renewal. Certbot 1.11.0. Renewed by hand 2026-11-05, expires 2027-02-03. If the old server is still live in January 2027, renew it again. |
| Apache redirects and custom rules (2026-11-05) | HTTP to HTTPS only, hostname kept. No www or domain redirects. TLS 1.2 and up. The default HTTPS site also serves `www.sportsdataodds.com`, `www.sportsdata.com` and direct requests to the IP. |
| Wise Guys site (2026-11-05) | Disabled in Apache that day (block commented out in `httpd-le-ssl.conf`, backup `.bak-2026-11-05`). Files remain at `/var/www/html/wiseguyscontest/wiseguys/public`, 247 MB. Its `.env` points at database `worldfantasypools` on RDS `pbexperts`, which was retired in August 2024 and no longer resolves, so the app has no working database. The server snapshot taken in Phase 11 keeps its files. Whether the database was migrated is unconfirmed; if not, the only copy is probably `pbexperts-final-snapshot`. |
| Other apps in `/var/www/html` (2026-11-05) | None. Only `sportsdata-odds` and `wiseguyscontest`. |
| Databases on local MySQL (2026-11-06) | `sports_odds` is the only one to copy. `sports_chats` also exists but has no tables, so it is not carried over. |
| Old server memory tuning (2026-11-05) | 2 GB swap, Apache capped at 10 workers, MySQL `performance_schema = OFF`, `table_open_cache = 400`, `max_connections = 50`, `MALLOC_ARENA_MAX=2`. `memwatch` records usage once a minute to `/var/log/memwatch.log`. No kills on 2026-11-06. |
| `sportsdata.com` registration (2026-11-05) | Registrar PDR Ltd. (PublicDomainRegistry.com), expires 2027-04-30, DNS on Oracle Cloud. **Not** in MJR's Namecheap account. Owned by a known third party who has agreed to point it at this server. We do not control its DNS or renewal. |
| Old apache crontab (2026-11-05) | `* * * * * cd /var/www/html/sportsdata-odds && /usr/bin/php artisan schedule:run >> /var/log/sportsdata-odds/schedule.log 2>&1` |
| Other cron entries (2026-11-05) | Root: none. `ec2-user`: two commented-out old scheduler lines. `/etc/cron.d`: OS defaults only. |
| OS timezone / MySQL `@@global.time_zone` (2026-11-06) | UTC / `SYSTEM`, which resolves to UTC. MariaDB's default is also `SYSTEM`, so no setting is needed. |
| `.env` drivers (2026-11-06) | `APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=debug`, cache, session and filesystem are all local files, `QUEUE_CONNECTION=sync`, `BROADCAST_DRIVER=log`, `MAIL_MAILER=smtp`. Redis and Memcached are not needed. |
| Untracked or ignored files on old server (2026-11-06) | `git status` clean, at commit `94345a6c`. Ignored: `public/storage`, `storage/app/public/{blog_images,home_settings,romper-marquee-buzz}`, four `storage/app/romper*.json` files. |
| Stashes on old server (2026-11-06) | 10, newest "server: odds-pipeline commented out 2026-09-21". |
| Size of uploaded files (2026-11-06) | `storage/app/public` 31M, `public/img/blog` 4.0M, `logos` 5.6M, `helmets` 9.0M. |
| `sd_api_details.hostname` (2026-11-06) | `172.31.69.168`, the private IP of `playbook-api`. |
| Outbound IP allow-lists (2026-11-06) | None known (Eric); Don Best has never raised one. Not verified with the provider. The Elastic IP moves at cutover, so this only matters during testing, when Don Best commands are not run anyway. |
| New instance ID / private IP / public IP | |
| PHP package revision with the PHP2Shell fix | |
| Dump load errors and fixes | |
| Cutover date and time | |

## Follow-ups

Not part of this change. Listed so they are not lost.

- **`sportsdata.com` is a known risk.** It is the main brand domain, but a third
  party owns it. They have agreed to point it at this server, and we do not control
  its DNS or renewal (registered through PublicDomainRegistry, expires 2027-04-30).
  Two consequences: keep Elastic IP `34.225.0.167`, because changing it would need
  their cooperation, and keep the HTTP certificate challenge, because a DNS challenge
  needs DNS access. Ask MJR whether the code should move to a domain the business
  controls, such as `sportsdataodds.com`.
- **Wise Guys site.** Its domain and database are both gone, so nothing should
  depend on it. Ask MJR whether its data still matters before anyone deletes RDS
  snapshot `pbexperts-final-snapshot`, which probably holds `worldfantasypools`.
  Keep the Phase 11 server snapshot until that is answered.
- **Upload limits.** The server allows 2 MB per file and 8 MB per request, but the
  code validates up to 50 MB (Two Minutes 4D import), 10 MB (email attachments),
  8 MB (home hero image) and 4 MB (team logos). Those uploads cannot work as
  configured. Ask the developers which are in use, then raise
  `upload_max_filesize`, `post_max_size` and nginx `client_max_body_size`
  together. The 50 MB XLSX import may also need more than 128M of memory.
- **Move `sports_odds` to RDS `sportsdatadb-2`.** This removes local backups from
  our hands and frees half the server's memory. The new host is already in the
  same AZ.
- **Nightly database backup to S3**, until the RDS move happens.
- **Outbound email from the server** (do this first: the next three items depend
  on it). Nothing on the server can send system mail today. Install a small relay
  client such as `msmtp-mta` and send through an authenticated SMTP service on
  port 587, because EC2 blocks outbound port 25 by default. Then set
  `Unattended-Upgrade::Mail` and `MailReport "on-change"` in
  `/etc/apt/apt.conf.d/50unattended-upgrades`, and `MAILTO=` in the crontabs, so
  automatic updates and failed cron jobs report to Eric.
- **Monitoring and alerts.** The old server ran out of memory daily for five weeks
  before anyone noticed. Add an outside uptime check on both domains, and
  CloudWatch alarms for failed status checks. Consider keeping a `memwatch`-style
  memory log on the new server.
- **`fail2ban`.** SSH is already limited to the admin IP, so the useful jails are
  the nginx ones: repeated probes for `wp-login.php`, random `.php` names and other
  404 floods. Those probes were part of the traffic during the November 2026
  memory outages.
- **Consider `aide`** (file integrity checking). It needs exclusions for
  `storage/`, uploads and logs, a database refresh after each deploy, and
  somewhere to send its report, so set up outbound email first.
- **Dev server** built from this runbook, with Don Best and API credentials kept
  off it (see the AWS environment document).
- **Developer access and the GitLab workflow:** protected `main`, merge-request
  deploys, and whether developers keep SSH on production.
- **`teams_name` is the only `latin1` table.** Convert it to `utf8mb4` in a
  migration once someone confirms what it holds.
- **Laravel upgrade.** Laravel 8 has been out of support since 2023. Deprecation
  notices collected in Phase 9 are the starting list.
