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
| Server access | **Named accounts, no shared login.** Eric has his own account. A `deploy` account owns the code, and deploys run through one script. `ubuntu` and the AWS launch key are for emergencies only. Developer accounts come later (see [Follow-ups](#follow-ups)). | The old server had one shared key for everyone, so one person's access could not be removed without re-keying everyone, and hand edits on the server kept blocking deploys. Decided 2026-11-11. |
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
  subnet in **us-east-1d**, 30 GB gp3 root volume, and a **new key pair** created in the launch wizard (for
  example `sportsdataodds-2026`). Do not reuse the old shared key pair: this key
  becomes the emergency login, and the whole team has the old one.
  Name it `sdodds-prod` (the name used on 2026-11-13). In the launch wizard
  also set:
  - **Storage → Encrypted: yes** (default `aws/ebs` key).
  - **Advanced details → Metadata version: V2 only (token required).** This limits
    what an attacker could read from the instance metadata service if the app were
    ever compromised.
  - **Advanced details → Termination protection: Enable.**
- [ ] **Daily snapshots.** This is the only automatic backup of the database
  until the S3 job in [Follow-ups](#follow-ups) exists, so it must be in place
  before cutover.
  1. Add a tag to the instance: `Backup` = `daily`. The policy finds the server
     by this tag, not by its name, so renaming the instance cannot stop them.
  2. EC2 console → Elastic Block Store → Lifecycle Manager → Create lifecycle
     policy → EBS snapshot policy.
  3. Target resource type **Instance**, target tag `Backup` = `daily`, default
     IAM role.
  4. Schedule: daily at 09:00 UTC (4 am Eastern). Retention: count, 7.
  5. The day after, check EC2 → Snapshots for a new snapshot tagged with the
     instance's ID. Until one appears, the policy is untested.
- [ ] **New security group** `sdodds-prod-sg`:
  - 22/tcp from the admin IP only
  - 80/tcp and 443/tcp from the **admin IP only until cutover**, then
    `0.0.0.0/0` and `::/0`
- [ ] Do **not** attach an Elastic IP yet. The production EIP `34.225.0.167`
  moves over at cutover.
- [ ] **Record the new private IP** (`172.31.x.x`).
- [ ] **Let the new server reach RDS `sportsdatadb-2`.** The app's second
  database connection (`sports_db`, used for Picks grading) lives there, and RDS
  refuses connections from servers it does not recognise. `sportsdatadb-2` uses
  the pair of security groups AWS creates for this: the database carries
  `rds-ec2-2` (`sg-0e6bd85ec7ca9fab0`), which accepts port 3306 only from servers
  carrying `ec2-rds-2` (`sg-03efc95b52b4b5d2c`) (seen 2026-11-13). So give the new
  server that second group; do not edit the database's own group. EC2 console →
  the instance → Actions → Security → Change security groups → add `ec2-rds-2`,
  **keeping `sdodds-prod-sg`** → Save. Then test from the new server:
  ```bash
  nc -zv -w 5 sportsdatadb-2.cwsfw78yvwwm.us-east-1.rds.amazonaws.com 3306   # must say "succeeded"
  ```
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
- [ ] **Accounts.** Create Eric's account and the `deploy` account. `adduser`
  asks for a password for `eknauer`; it is used for `sudo` only, because this
  server does not accept password logins over SSH.
  ```bash
  sudo groupadd sdo-ssh                     # who may log in over SSH
  sudo groupadd sdo-deploy                  # who may run the deploy script
  sudo adduser --gecos 'Eric Knauer' eknauer
  sudo usermod -aG sudo,sdo-ssh,sdo-deploy eknauer
  sudo install -d -m 700 -o eknauer -g eknauer /home/eknauer/.ssh
  sudo install -m 600 -o eknauer -g eknauer eknauer.pub /home/eknauer/.ssh/authorized_keys
  sudo usermod -aG sdo-ssh ubuntu           # keeps the emergency login working
  sudo adduser --disabled-password --gecos 'Code owner, no login' deploy
  sudo usermod -aG www-data deploy
  ```
  `eknauer.pub` is Eric's **public** key, copied up with `scp`. Private keys never
  leave their owner's machine.
- [ ] **Limit SSH to the `sdo-ssh` group:**
  ```bash
  echo 'AllowGroups sdo-ssh' | sudo tee /etc/ssh/sshd_config.d/90-sportsdataodds.conf
  sudo sshd -t && sudo systemctl reload ssh
  ```
  **Keep this session open** and log in as `eknauer` from a second window before
  closing it, so a mistake cannot lock you out. From here on, work as `eknauer`.
- [ ] **Escrow the emergency key.** Store the AWS launch key (the `ubuntu` login)
  where MJR can reach it, and do not use it day to day. See
  [Emergency access](#emergency-access).
- [ ] **Hostname.** The default is the private IP (`ip-172-31-39-253`), which
  makes prompts and logs hard to tell apart from other servers:
  ```bash
  sudo hostnamectl set-hostname sdodds-prod
  echo 'preserve_hostname: true' | sudo tee /etc/cloud/cloud.cfg.d/99-hostname.cfg
  echo '127.0.1.1 sdodds-prod' | sudo tee -a /etc/hosts
  hostnamectl --static
  ```
  The second line stops the cloud image's startup tooling from resetting the
  name. The third stops `sudo` warning that it cannot resolve the host. The new
  name shows in the prompt at the next login. The app does not use it.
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
  had it; it makes PHP faster and needs no app changes. It is listed twice
  because `php -m` shows it under both PHP modules and Zend modules.

  The real diff (2026-11-13) also showed three more modules only on the new
  server. All are normal and need no action: `random` (built into PHP since 8.2),
  `sodium` and `FFI` (both ship with Ubuntu's base PHP package; FFI is off for
  web requests by default).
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
  # Hash joins. The app's queries were written against MySQL 8, which uses a
  # hash join when a join has no index. MariaDB only does that at level 3 and up
  # (default 2). Without this the homepage took 3.8 s instead of 0.9 s (2026-11-16).
  join_cache_level        = 8
  # Record queries slower than 1 second, to catch other MySQL/MariaDB differences.
  slow_query_log          = ON
  slow_query_log_file     = /var/log/mysql/mariadb-slow.log
  long_query_time         = 1
  # Binary logging is off by default in Ubuntu's MariaDB. Leave it off unless
  # replication or point-in-time recovery is set up deliberately
  # (see incident-2026-09-21-binlog-growth.md).
  ```
  The folder for the slow query log does not exist on Ubuntu 24.04, and MariaDB
  silently logs nothing without it. Create it before restarting:
  ```bash
  sudo install -d -o mysql -g adm -m 2750 /var/log/mysql
  sudo systemctl restart mariadb
  sudo mariadb -e "SELECT @@join_cache_level, @@slow_query_log, @@long_query_time;"   # 8, 1, 1.000000
  sudo ls -la /var/log/mysql/     # mariadb-slow.log must exist
  ```
  Ubuntu's `/etc/logrotate.d/mariadb` already rotates this folder.
- [ ] **Check the install is already locked down.** `mariadb-secure-installation`
  is not needed on Ubuntu 24.04, because the package ships with its changes
  already made. Confirm instead of assuming:
  ```bash
  sudo mariadb -e "SELECT User, Host FROM mysql.user; SHOW DATABASES; SELECT @@bind_address; SHOW GRANTS FOR root@localhost;"
  ```
  Expect: only `mariadb.sys`, `mysql` and `root`, all on `localhost`, and no
  user with an empty name. No `test` database. `bind_address` is `127.0.0.1`, so
  the database is not reachable from the network. The `root` grant ends in
  `USING 'invalid' OR unix_socket`, which means root has no usable password and
  can only log in through `sudo mariadb`. If any of these differ, run
  `sudo mariadb-secure-installation`.
- [ ] **Database and user.** The old server's app connected as MySQL `root`
  (found 2026-11-13). Do not carry that over: the app gets its own user,
  **`odds_prod`**, with rights on its one database only. The name follows the
  `<app>_<environment>` pattern already used on RDS (`odds_stg`, `pbapi_stg`).
  Generate a new password on the server, so it never passes through chat or email:
  ```bash
  openssl rand -hex 24        # letters and digits only, so it needs no quoting in .env
  sudo mariadb
  ```
  ```sql
  CREATE DATABASE sports_odds CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  CREATE USER 'odds_prod'@'localhost' IDENTIFIED BY '<the generated password>';
  GRANT ALL PRIVILEGES ON sports_odds.* TO 'odds_prod'@'localhost';
  ```
  `ALL` on the one database is needed because deploys run migrations. Put the
  password straight into `.env` in Phase 5, and into the password manager.

## Phase 5: Application

Layout: code at `/var/www/sportsdata-odds`, owned by `deploy`, group
`www-data`. `storage/` and `bootstrap/cache/` are owned by `www-data`, the user
php-fpm and cron run as. `deploy` is in the `www-data` group (Phase 2). Nobody
logs in as `deploy`; commands run as it through `sudo -u deploy`.

- [ ] **Read-only GitLab deploy key** for this host, held by `deploy`:
  ```bash
  sudo -u deploy mkdir -m 700 /home/deploy/.ssh
  sudo -u deploy -H ssh-keygen -t ed25519 -f /home/deploy/.ssh/gitlab_deploy -C 'sportsdataodds-ubuntu deploy (read-only)' -N ''
  sudo cat /home/deploy/.ssh/gitlab_deploy.pub
  ```
  Add it in GitLab → `sportsdata1/sportsdata-odds` → Settings → Repository →
  Deploy keys, **without** write access. Then:
  ```bash
  printf 'Host gitlab.com\n  IdentityFile ~/.ssh/gitlab_deploy\n  IdentitiesOnly yes\n' | sudo -u deploy tee /home/deploy/.ssh/config
  sudo chmod 600 /home/deploy/.ssh/config
  ```
- [ ] **Clone and install:**
  ```bash
  sudo mkdir -p /var/www/sportsdata-odds && sudo chown deploy:www-data /var/www/sportsdata-odds
  sudo -u deploy -H git clone git@gitlab.com:sportsdata1/sportsdata-odds.git /var/www/sportsdata-odds
  cd /var/www/sportsdata-odds
  sudo -u deploy -H composer install --no-dev --optimize-autoloader
  ```
  `--no-dev` leaves out PHPUnit and other development tools, which have no place
  on a public server.

  Three warnings are expected and do not mean the install failed (seen
  2026-11-16): `fruitcake/laravel-cors` and `swiftmailer/swiftmailer` are
  "abandoned", and `TestAdminController` in `Nba4s.php` "does not comply with
  psr-4". See [Follow-ups](#follow-ups) for both.
- [ ] **Permissions:**
  ```bash
  sudo chown -R www-data:www-data storage bootstrap/cache
  sudo find storage bootstrap/cache -type d -exec chmod 2775 {} +
  sudo find storage bootstrap/cache -type f -exec chmod 664 {} +
  ```
  The `2` (setgid) on directories keeps new files in the `www-data` group.
  Always run artisan as `www-data` (`sudo -u www-data php artisan …`): files
  php-fpm creates are not group-writable, so running artisan as anyone else can
  hit the same log-permission errors as on the old server.
- [ ] **RDS certificate bundle** in Ubuntu's standard location (the old server
  used the Red Hat path `/etc/pki/rds/`):
  ```bash
  sudo curl -fsSo /etc/ssl/certs/rds-global-bundle.pem https://truststore.pki.rds.amazonaws.com/global/global-bundle.pem
  ```
- [ ] **`.env`:** copy the old server's `.env` across with `scp` (never through
  chat or email), move it into place, then edit:
  ```bash
  sudo install -m 640 -o deploy -g www-data ~/.env /var/www/sportsdata-odds/.env && rm ~/.env
  sudo -u deploy vi /var/www/sportsdata-odds/.env
  ```
  | Key | New value |
  |---|---|
  | `DB_HOST` | `127.0.0.1` |
  | `DB_USERNAME` | `odds_prod` (was `root` on the old server) |
  | `DB_PASSWORD` | the password generated in Phase 4 |
  | `SPORTS_DB_SSL_CA` | `/etc/ssl/certs/rds-global-bundle.pem` |
  | `MAIL_MAILER` | **`log` until cutover**, so test runs cannot email anyone. It must be lowercase: Laravel does not recognise `LOG`. The original value is `smtp`. |
  | `APP_ENV` / `APP_DEBUG` | `production` / `false` |

  Leave everything else as on the old server.
  ```bash
  sudo -u deploy php artisan storage:link   # as deploy: it writes the public/storage symlink, and public/ belongs to deploy
  ```
- [ ] **Deploy script.** Every deploy runs through this, so files always end up
  with the right owner and no step is forgotten:
  ```bash
  sudo mkdir -p /var/log/sportsdata-odds && sudo chown www-data:www-data /var/log/sportsdata-odds
  sudo vi /usr/local/sbin/deploy-sportsdata-odds
  ```
  ```bash
  #!/bin/bash
  # Deploys sportsdata-odds from GitLab main. Run with: sudo deploy-sportsdata-odds
  # Since 2026-12-11 it shows what would go live and asks for the reviewed
  # commit before changing anything. It deploys exactly the commit it showed.
  set -euo pipefail
  APP=/var/www/sportsdata-odds
  LOG=/var/log/sportsdata-odds/deploy.log
  WHO=${SUDO_USER:-root}
  g() { sudo -H -u deploy git -C "$APP" "$@"; }

  # Only one deploy at a time.
  exec 9>/run/lock/deploy-sportsdata-odds.lock
  flock -n 9 || { echo "Another deploy is running."; exit 1; }

  cd "$APP"
  g fetch --quiet origin
  before=$(g rev-parse HEAD)
  target=$(g rev-parse origin/main)
  if [ "$before" = "$target" ]; then echo "Already up to date."; exit 0; fi

  if ! g merge-base --is-ancestor "$before" "$target"; then
      echo "ABORT: origin/main is not a fast-forward of the deployed commit ${before:0:8}. Nothing changed."
      exit 1
  fi

  # Show what would go live.
  echo "Deployed now:  ${before:0:8}  $(g log -1 --format=%s "$before")"
  echo "Would deploy:  ${target:0:8}  $(g log -1 --format=%s "$target")"
  echo
  echo "Commits that would go live ($(g rev-list --count "$before..$target"), newest first, up to 40):"
  g log --oneline --no-decorate -n 40 "$before..$target"
  newmig=$(g diff --name-only --diff-filter=A "$before" "$target" -- database/migrations)
  if [ -n "$newmig" ]; then
      echo
      echo "New migrations (run by hand, by name, after the deploy):"
      printf '%s\n' "$newmig" | sed 's/^/  /'
  fi
  if ! g diff --quiet "$before" "$target" -- composer.lock; then
      echo
      echo "composer.lock changed: composer install will run."
  fi
  echo

  # Confirm against the reviewed commit.
  if [ ! -t 0 ]; then echo "ABORT: needs a terminal to confirm. Nothing changed."; exit 1; fi
  read -r -p "Type the first 8 characters of the commit you reviewed: " answer
  answer=$(printf '%s' "$answer" | tr 'A-F' 'a-f' | tr -d '[:space:]')
  if [ "${#answer}" -lt 8 ] || [ "${target#"$answer"}" = "$target" ]; then
      echo "ABORT: '$answer' does not match ${target:0:8}. Nothing changed."
      exit 1
  fi

  # Move to exactly the commit that was shown, even if main has moved since.
  g merge --ff-only --quiet "$target"
  after=$(g rev-parse HEAD)

  # Composer only when the lock file changed.
  if ! g diff --quiet "$before" "$after" -- composer.lock; then
      sudo -H -u deploy composer install --no-dev --optimize-autoloader --no-interaction
  fi

  # Commented out 2026-11-18 EJK sudo -u www-data php artisan migrate --force
  # Migrations are reported, not run (decided 2026-11-18): production's
  # migrations table does not match its schema, so "migrate" would try to redo
  # changes already made by hand. Developers run migrations themselves, as before.
  # Normal baseline is 23 not run.
  pending=$(sudo -u www-data php artisan migrate:status | grep -c '| No' || true)
  if [ "$pending" -gt 0 ]; then echo "NOTE: $pending migration(s) not run (baseline 23). Run new ones by hand, by name."; fi
  # Config is NOT cached (2026-11-20): app code calls env() directly, which returns nothing once config is cached. Matches the old server.
  sudo -u www-data php artisan config:clear

  echo "$(date -u '+%F %T') $WHO $before -> $after (confirmed)" >> "$LOG"
  echo "Deployed $after"
  ```
  ```bash
  sudo chown root:root /usr/local/sbin/deploy-sportsdata-odds
  sudo chmod 755 /usr/local/sbin/deploy-sportsdata-odds
  sudo EDITOR=vi visudo -f /etc/sudoers.d/sdo-deploy
  ```
  ```text
  %sdo-deploy ALL=(root) NOPASSWD: /usr/local/sbin/deploy-sportsdata-odds ""
  ```
  The script is owned by root so the people who run it cannot change it, and the
  `""` means it accepts no arguments. Test it:
  ```bash
  sudo deploy-sportsdata-odds        # prints "Already up to date."
  ```
  The confirmation prompt (everything from `g fetch` to `g merge`) was added on
  2026-12-11; before that the script ran `git pull --ff-only` straight away. The
  previous version is kept on the server at
  `/root/deploy-sportsdata-odds.bak-2026-12-11`.
  That test passed on 2026-11-16, but it only covers the "nothing to do" path.
  The composer, migration and config steps first run when a new commit lands. If
  one fails, fix the script and correct this page. **Do not run the script again
  until the data is loaded in Phase 6:** with a new commit it would run every
  migration against the empty database.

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
  zgrep -n -E 'utf8mb4_0900|DEFINER=' sports_odds-*.sql.gz | cut -c1-300
  ```
  Expect exactly two lines (as on 2026-11-16), both belonging to one stored
  procedure, `_add_col_if_missing`: a `SET collation_connection =
  utf8mb4_0900_ai_ci` line and a `CREATE DEFINER=...sportsdata_odds... PROCEDURE`
  line. MariaDB 10.11 does not know that collation, and that MySQL user does not
  exist here, so the load command below rewrites both. **If more lines appear,
  stop and read them:** the rewrite is a plain text replacement, and it must not
  touch table data.
- [ ] **Load it.** This strips a MySQL 8-only clause that MariaDB rejects, and
  rewrites the two lines above:
  The rewrites go in a file. Typed on the command line, the `!` in the first one
  makes an interactive bash shell fail with "event not found" (this happened on
  2026-11-16).
  ```bash
  vi ~/fix-dump.sed
  ```
  ```text
  s#/\*!80016 DEFAULT ENCRYPTION='N' \*/##g
  s/utf8mb4_0900_ai_ci/utf8mb4_unicode_ci/g
  s/DEFINER=`[^`]*`@`[^`]*`/DEFINER=`odds_prod`@`localhost`/g
  ```
  ```bash
  zcat sports_odds-*.sql.gz | sed -f ~/fix-dump.sed | sudo mariadb sports_odds
  sudo mariadb -e "SHOW PROCEDURE STATUS WHERE Db='sports_odds'\G" | grep -E 'Name|Definer'
  ```
  No output from the load means it worked. The last command should show
  `_add_col_if_missing` with definer `odds_prod@localhost`. If a load fails part
  way, drop and recreate the database (the command is in Phase 10) and load again.
  Record any error, fix it here in this runbook, and reload.
- [ ] **Compare row counts** between old and new. On the **old** server (each
  command asks for the MySQL root password):
  ```bash
  mysql -u root -p -N -e "SELECT CONCAT('SELECT ''', table_name, ''', COUNT(*) FROM \`', table_name, '\`;') FROM information_schema.tables WHERE table_schema='sports_odds' AND table_type='BASE TABLE' ORDER BY table_name" > ~/count-queries.sql
  mysql -u root -p -N sports_odds < ~/count-queries.sql > ~/counts-old.txt
  ```
  On the **new** server:
  ```bash
  sudo mariadb -N -e "SELECT CONCAT('SELECT ''', table_name, ''', COUNT(*) FROM \`', table_name, '\`;') FROM information_schema.tables WHERE table_schema='sports_odds' AND table_type='BASE TABLE' ORDER BY table_name" > ~/count-queries.sql
  sudo mariadb -N sports_odds < ~/count-queries.sql > ~/counts-new.txt
  ```
  Copy `counts-old.txt` to the new server (it holds only table names and counts),
  then compare. A plain `diff` reports every line, because the two databases sort
  names differently and copying changes the spacing, so tidy both sides first:
  ```bash
  wc -l ~/counts-old.txt ~/counts-new.txt
  diff <(awk '{print $1, $2}' ~/counts-old.txt | sort) <(awk '{print $1, $2}' ~/counts-new.txt | sort)
  ```
  Both files must have the same number of lines, one per table (80 on
  2026-11-16). Busy tables may be a few rows higher on the old server, because
  the site kept writing after the dump: on 2026-11-16 only `last_hour`, `odds`,
  `open_odds` and `scores` differed, by 4 to 6 rows. Anything else is a problem:
  a missing table, a zero on the new side, or the new side being higher.
- [ ] **Copy uploaded files** that are not in git (paths from Phase 0):
  ```bash
  # on the old server
  cd /var/www/html/sportsdata-odds
  tar czf ~/uploads-$(date +%F).tgz storage/app/public storage/app/romper*.json public/img/blog public/img/logos public/img/helmets
  # on the new server, after copying the tarball across
  cd /var/www/sportsdata-odds && sudo tar xzf ~/uploads-*.tgz
  sudo chown -R www-data:www-data storage/app/public storage/app/romper*.json
  sudo chown -R deploy:www-data public/img
  sudo -u deploy git status --porcelain
  ```
  **No output is the expected result** (as on 2026-11-16). It means no file that
  is in git had been changed on the old server. The server-only uploads are in
  folders git ignores, so check those directly, and compare the first line with
  the same command on the old server:
  ```bash
  sudo du -sh storage/app/public && sudo find storage/app/public -type f | wc -l
  ls -la storage/app/romper*.json     # four files, owned by www-data
  ls -la public/storage               # a link to storage/app/public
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
  Change each setting where it already is in the file, so there is only one
  definition of each. `pm.max_requests` ships commented out (`;pm.max_requests`);
  remove the `;`. Then print the values php-fpm will actually use, and restart:
  ```bash
  sudo php-fpm8.3 -tt 2>&1 | grep -E 'pm(\.| =)'     # dynamic, 12, 3, 2, 5, 500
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
          try_files $uri $uri/ /index.php?$query_string;
      }

      # Replaces "Redirect Trailing Slashes If Not A Folder" in public/.htaccess.
      # Keep this in its own block. An "if" placed inside "location /" switches off
      # try_files for every request it matches, and every page except the homepage
      # returns 404 (this happened on 2026-11-16).
      location ~ ^/(.+)/$ {
          if (!-d $request_filename) { return 301 /$1$is_args$args; }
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
- [ ] **Confirm the nginx PHP snippet is intact.** The site config includes
  nginx's own file `/etc/nginx/snippets/fastcgi-php.conf`, which must contain the
  line `try_files $fastcgi_script_name =404;` (the Ubuntu default). Without it,
  php-fpm can be tricked into running uploaded files as PHP.
  ```bash
  grep -n 'try_files' /etc/nginx/snippets/fastcgi-php.conf
  ```
  It should print one line: `try_files $fastcgi_script_name =404;`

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
  sudo -u www-data php artisan --version              # Laravel 8 has no "about" command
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
  sudo deploy-sportsdata-odds
  ```
- [ ] **Old server: stop writes.**
  ```bash
  sudo crontab -u apache -e        # comment out the schedule:run line: "# cutover 2026-MM-DD EJK"
  cd /var/www/html/sportsdata-odds && sudo -u apache php artisan down
  ```
  Wait for any running `artisan` processes to finish: `pgrep -af artisan`.
- [ ] **Final data copy:** repeat Phase 6 (dump, copy, load, row counts,
  uploads). On the new server, first move the test copy's files out of the way:
  the Phase 6 commands use `sports_odds-*.sql.gz` and `uploads-*.tgz`, which
  would otherwise load the old test dump as well. Then drop and recreate the
  database:
  ```bash
  mkdir -p ~/test-copy && mv ~/sports_odds-*.sql.gz ~/uploads-*.tgz ~/test-copy/
  sudo mariadb -e "DROP DATABASE sports_odds; CREATE DATABASE sports_odds CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
  ```
  After the load, `migrate:status` should list 23 pending migrations, not 24
  (see the migrations follow-up). The deploy script does not run them.
  Row counts must now match **exactly**, because nothing is writing.
- [ ] **New server: go live.**
  ```bash
  sudo -u deploy vi /var/www/sportsdata-odds/.env     # MAIL_MAILER back to the original value
  cd /var/www/sportsdata-odds
  sudo -u www-data php artisan config:clear       # never config:cache or route:cache, see "Config is not cached" below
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
- [ ] **Open the site:** security group `sdodds-prod-sg`, set 80/443 to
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
      su www-data www-data
      weekly
      rotate 8
      compress
      missingok
      notifempty
      copytruncate
  }
  ```
  The folder belongs to `www-data`, so logrotate needs the `su` line to rotate
  there. Dry run, which changes nothing:
  `sudo logrotate -d /etc/logrotate.d/sportsdata-odds` (no `error:` lines).
- [ ] **Update the AWS environment document:** instance ID, AZ, private IP, OS,
  PHP, `sportsdatadb-2` consumers (add SportsDataOdds via `sd_experts_stgdb`).
- [ ] **Rename** the old instance to `SportsDataOdds-AL2-retired`. The new one
  keeps the name `sdodds-prod`.

### Deploys after cutover

1. **Merge to `main` on GitLab.** The server only deploys `main`; work on other
   branches (for example `ROLAN`) does not reach it.
   **Check that `main` actually contains the commit you reviewed** before
   deploying; don't rely on being told "it's merged". On 2026-11-25 the merge
   request was still open when it was reported merged, and the deploy shipped
   the version without the fixes. On a workstation clone:
   ```bash
   git fetch origin && git merge-base --is-ancestor <reviewed-commit> origin/main && echo "on main"
   ```
   Or open the commit in GitLab and check that its branch list includes `main`.
2. **Note any new migrations** in the merge: files added under
   `database/migrations/`. The developer usually names them, and the deploy
   script lists them before asking for confirmation.
3. **Deploy:**
   ```bash
   sudo deploy-sportsdata-odds
   ```
   It fetches `main` and, before changing anything, shows the deployed and
   target commits, the commits that would go live, any new migration files,
   and whether `composer.lock` changed. It then asks for **the first 8
   characters of the commit you reviewed**. Anything else, or running it
   without a terminal, aborts with "Nothing changed". If they match, it
   fast-forwards to exactly that commit (a push made while you were reading
   doesn't slip in), runs `composer install` if `composer.lock` changed,
   clears any config cache, and records who deployed which commit in
   `/var/log/sportsdata-odds/deploy.log` (the line ends in "(confirmed)"). It
   does **not** run migrations. It prints `NOTE: N migration(s) not run`; N
   includes the 23 old unrecorded ones (see [Follow-ups](#follow-ups)) plus
   any new ones.
4. **Run each new migration by name, straight away.** Until it runs, any page
   that needs the new column or table may error. `--force` skips the
   production-mode confirmation:
   ```bash
   cd /var/www/sportsdata-odds
   sudo -u www-data php artisan migrate --force --path=database/migrations/<file>.php
   ```
   Never run a plain `php artisan migrate` on production. It would try to run
   the 23 old ones too, and it fails on the first (`create_nfl4s_table`, "table
   already exists"). Two of them delete duplicate rows.
5. **Check:** the count of pending migrations is back to what it was before the
   deploy (23 until the old ones are reconciled), and the site still loads:
   ```bash
   sudo -u www-data php artisan migrate:status | grep -c '| No'
   ```
   Then, for any page the change touched, confirm a `200`:
   ```bash
   curl -s -o /dev/null -w '%{http_code}\n' https://sportsdata.com/<page>
   ```

#### Rolling back a deploy

If a deploy breaks the site, put the previous commit back first and diagnose
afterwards. Used on 2026-11-25 (`d61efc2c` → `ebfd9f6e`, `/picks` returned 500).

1. **Find the previous commit.** The last line of the deploy log reads
   `<date> <who> <before> -> <after>`; you want `<before>`:
   ```bash
   sudo tail -n 3 /var/log/sportsdata-odds/deploy.log
   ```
2. **Confirm the code directory has no local changes.** Expect no output. If
   anything is listed, stop and find out what it is before continuing:
   ```bash
   cd /var/www/sportsdata-odds && sudo -H -u deploy git status --short
   ```
3. **Move the code back:**
   ```bash
   cd /var/www/sportsdata-odds && sudo -H -u deploy git reset --hard <before>
   ```
   This only moves the local `main` back. The next `sudo deploy-sportsdata-odds`
   offers to fast-forward it again, because GitLab's `main` builds on
   `<before>`. So **don't confirm a deploy until the fix is on `main`**, or the
   broken version comes straight back.
4. **Clear compiled views and config:**
   ```bash
   cd /var/www/sportsdata-odds && sudo -u www-data php artisan view:clear && sudo -u www-data php artisan config:clear
   ```
5. **Check the page that broke.** Expect `200`:
   ```bash
   curl -s -o /dev/null -w '%{http_code}\n' https://sportsdata.com/<page>
   ```
6. **Record it in the deploy log:**
   ```bash
   echo "$(date -u '+%F %T') $USER <after> -> <before> ROLLBACK: <reason>" | sudo tee -a /var/log/sportsdata-odds/deploy.log
   ```

**When the rollback is not this simple:**
- **`composer.lock` changed** between the two commits (the deploy printed
  Composer output). After the reset, run
  `sudo -H -u deploy composer install --no-dev --optimize-autoloader --no-interaction`
  from `/var/www/sportsdata-odds`.
- **A migration was run** for the bad deploy. Rolling the code back does not
  undo it. Additive changes (a new table or nullable column) can usually stay
  in place under the older code. Anything else needs the developer, and
  possibly the latest daily snapshot.
- **The broken version wrote files or data** (for example through a new
  endpoint). Check what it created before deleting anything; the code rollback
  doesn't remove it.

Before running a migration you have not seen before, read it. Additive changes
(a new nullable column, a new table) are routine. Anything that drops,
deletes or rewrites data should be confirmed with the developer and run right
after a fresh daily snapshot, or after a manual `mysqldump`.

Do not edit code on the server: a hand edit blocks the next pull, which is how
the old server collected ten stashes.

**Config is not cached** (decided 2026-11-20). Several parts of the app read
`.env` with `env()` outside the `config/` files, and once Laravel's config is
cached those calls return nothing. On the new server that broke `/picks` (500
on every request from cutover until 2026-11-20) and the WeatherAPI key. The old
server never cached its config, so this matches it. Do **not** run
`php artisan config:cache` here until the developers have moved those settings
into `config/` (see [Follow-ups](#follow-ups)). A hand edit to `.env` takes
effect on the next request, with no command needed.

Until developer accounts exist, deploys go through Eric.

### Adding a person

Each person gets their own account and key, so one person's access can be
removed without affecting anyone else. They generate a key pair and send **only
the `.pub` file**. Example for a user `ian`:

```bash
sudo adduser --disabled-password --gecos 'Ian Villanueva' ian
sudo usermod -aG sdo-ssh,sdo-deploy ian
sudo install -d -m 700 -o ian -g ian /home/ian/.ssh
sudo install -m 600 -o ian -g ian ian.pub /home/ian/.ssh/authorized_keys
```

Their IP must also be allowed on port 22 in security group `sdodds-prod-sg`.
This account can log in, read the code and run the deploy script. It cannot read
`.env`, change code or run `artisan`.

To remove a person:

```bash
sudo usermod -L -e 1 ian      # -e 1 expires the account; locking alone does not block key logins
sudo pkill -KILL -u ian       # ends any open sessions
```

### Emergency access

For when Eric is unavailable and something cannot wait.

1. **Get the emergency key** from MJR. It is the AWS launch key, which logs in
   as `ubuntu` with full `sudo`. Location: ______
2. **Open SSH for your IP.** Someone with AWS console access (Eric or MJR): EC2 →
   Security Groups → `sdodds-prod-sg` → Edit inbound rules → Add rule: SSH,
   source "My IP", with a description saying who and why.
3. **Log in:** `ssh -i <key file> ubuntu@34.225.0.167`
4. **Afterwards:** remove the security group rule, tell Eric what was done, and
   Eric replaces the emergency key, since it has now been shared.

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
| New server's security groups (2026-11-13) | `sdodds-prod-sg` (`sg-04bb16eb143009e62`) for SSH and web, plus `ec2-rds-2` (`sg-03efc95b52b4b5d2c`) for RDS. |
| RDS endpoint for `sports_db` (2026-11-13) | `sportsdatadb-2.cwsfw78yvwwm.us-east-1.rds.amazonaws.com`, port 3306. Reachable from the new server (`nc` test passed). |
| New instance (2026-11-13) | `i-0d1a4a3efe6d2fe8d`, named `sdodds-prod`, t3.medium, us-east-1d, private IP `172.31.39.253`, IMDSv2 required, root volume encrypted. Temporary public IP `13.222.201.228`, which changes on stop/start and is replaced by the Elastic IP at cutover. |
| PHP package revision with the PHP2Shell fix (2026-11-13) | `8.3.6-0ubuntu0.24.04.13`, all 13 `php8.3-*` packages. Changelog lists `CVE-2026-109618_109619.patch`. |
| Homepage response time, measured on each server itself (2026-11-16) | Old server 1.35 s. New server 3.8 s as first built, then 0.88 s with `join_cache_level = 8`. |
| `/nfltouchdown2026` and `/cfbplayoffs2026` response times, three loads each, measured on each server itself (2026-11-16) | `/nfltouchdown2026`: old 1.07 s each; new 0.52, 0.75, 1.95 s. `/cfbplayoffs2026`: old 3.13–3.16 s; new 2.24–2.96 s. Slow on both servers, so not caused by the move. |
| Phase 9 checks (2026-11-16) | `schedule:list`, `picks:db-check` and `oddsscores:store` passed as `www-data`. Admin login and admin screens work. No errors in the Laravel log or nginx error log after testing. `LOG_DEPRECATIONS_CHANNEL=null`, so deprecation notices are discarded, as on the old server. Slow query log had no entries. |
| Old server's 10 git stashes (2026-11-16) | Saved as patch files and copied off the server (`sdo-stashes-2026-11-16.tgz`, kept outside the repo). Stashes 1 (Romper marquee admin and login, 2026-08-31), 3 (revenge flags, NFL/CFB touchdown controllers, 2026-08-25) and 4 (CFB header wings views) need a developer to say whether anything is still wanted. Stash 5 is probably stale. Stashes 0, 2, 6, 7, 8 and 9 are stale, already in `main`, or file-permission changes only. |
| Dump load errors and fixes (2026-11-16) | One stored procedure needed its collation and definer rewritten; the load command had to move its rewrites into a sed file. Both are fixed in Phase 6. |
| Daily snapshot policy (2026-11-18) | `policy-0051332545857ec74`, "Daily Snapshots": instances tagged `Backup` = `daily`, every 24 h from 09:00 UTC, keep 7. Tag confirmed on `sdodds-prod`. First snapshot expected 2026-11-19 09:00 UTC. |
| Certificate after cutover (2026-11-19 UTC) | Re-issued on the new server with the webroot method (`/var/www/letsencrypt`), key type kept as RSA (`--key-type rsa`), deploy hook `systemctl reload nginx`. Expires 2027-02-17; `certbot renew --dry-run` passed; renewed automatically by `certbot.timer` (twice daily). |
| First deploy after cutover (2026-11-20) | `cb1ad04e`, merge of branch `ROLAN`. The script printed `NOTE: 25 migration(s) not run`, skipped composer (lock unchanged), rebuilt the config cache (later found to break `/picks`; the script now clears it instead). The two new `play_on` migrations were then run by name with `--path`; pending count back to 23. |
| Phase 11 (2026-11-20) | First two daily snapshots confirmed (2026-11-19 and 11-20). Old server (`i-0985dc2d21fb6a9ee`) stopped, final snapshot `snap-03c523beafbde7e04` (20 GiB) taken, renamed `SportsDataOdds-AL2-retired`, tagged `Terminate-after` = `2026-12-04`. `playbook-api` ufw: rule for `172.31.1.121` removed (backup `/etc/ufw/user.rules.bak-2026-11-20`); remaining consumers `isc`, experts staging, `sdodds-prod`. |
| Data copies cleaned up (2026-11-20) | `sports_odds` dumps and `uploads` archives removed from `sdodds-prod` (home directory and `~/test-copy`) and the 2026-11-16 test copy from Eric's workstation. The final cutover copy (`sports_odds-2026-11-19-0133.sql.gz`, `uploads-2026-11-19.tgz`) stays on Eric's workstation until 2026-12-04, then is deleted with the old server. The old server's copy goes when it is terminated. |
| Cutover date and time | 2026-11-18 evening, Eastern (2026-11-19 UTC). Final copy: 80 tables, row counts identical, 23 pending migrations as expected. New server's scheduler first ran about 20:55 Eastern (01:55 UTC); EIP `34.225.0.167` moved to `sdodds-prod` shortly after. `sportsdataodds.com` and `sportsdata.com` answer 200 from nginx, `/.env` 403. |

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
- **Developer accounts on production.** The server is built for named accounts
  (see [Adding a person](#adding-a-person)), but only Eric has one. Discuss with
  MJR and the team: who gets an account, whether developers need more than the
  deploy script until a dev server exists, and how their IPs reach port 22.
- **GitLab workflow:** protected `main` and merge-request deploys.
- **AWS console logins.** MJR needs his own IAM user so the AWS root login is no
  longer used day to day, and the root login needs MFA. Developers have no AWS
  access today.
- **Staging names on a production path.** Production reads Picks data from RDS
  as user `odds_stg`, in database `sd_experts_stgdb`. Both names say "staging".
  Rename them when the experts production database is built, and change the user
  and database together so the names do not end up half-fixed.
- **`teams_name` is the only `latin1` table.** Convert it to `utf8mb4` in a
  migration once someone confirms what it holds.
- **Laravel upgrade.** Laravel 8 has been out of support since 2023. Deprecation
  notices collected in Phase 9 are the starting list. Composer also reports two
  abandoned packages, `fruitcake/laravel-cors` and `swiftmailer/swiftmailer`.
  Both are tied to Laravel 8 and go away with the upgrade (Laravel 9 and later
  have CORS built in and use `symfony/mailer`), so do not replace them separately.
- **Update the PHP packages (developers, after cutover).** `composer audit` on
  2026-11-16 listed 56 advisories across 14 packages; the full list is in
  `~/composer-audit-2026-11-16.txt` on the new server. The old server runs the
  same packages, so this is not new and does not block the rebuild. Reading the
  titles against the code: most do not apply (the app has no token-based login,
  renders no Markdown, and uses no signed URLs), and the ones that do sit behind
  the admin login (spreadsheet import, file uploads, email sending).
  `CVE-2024-52301` (environment change through the URL) needs PHP's
  `register_argc_argv` to be on, and it is `Off` for php-fpm on the new server
  (checked 2026-11-16). A
  `composer update` within the current version limits should clear most of them,
  including Laravel `8.83.27` → the last 8.x patch release. Do it on a dev copy,
  test, and commit the new `composer.lock`. Wait until after cutover, so the
  lock file is resolved for PHP 8.3 only. What remains afterwards is the case for
  the Laravel upgrade. Re-run `composer audit` to see.
- **Migrations out of step with the schema (developers).** Found 2026-11-18,
  when the deploy script's `migrate` failed on `create_nfl4s_table` ("table
  already exists"). Production's `migrations` table has no record of 23
  migrations dated 2025-08-20 to 2026-09-23. A check against the live schema
  showed most of their tables and columns exist (applied some other way), but
  these do **not**: the Job Jar tables (`2026_09_14_225500`, `2026_09_23_232600`),
  `live_chat_reactions` (`2026_01_28_170000`) and the Q3 SU/OU columns on
  `team_situational_records` (`2026_08_07_083004`, checked by `q3_ou_away_w`).
  Index changes were not checked. Two of them delete duplicate rows
  (`2026_07_20_100000`, `2026_07_30_000000`), so neither may simply be re-run.
  Until a developer records the applied ones and runs the missing ones, the
  deploy script only reports pending migrations and does not run them.
  *Update 2026-11-27:* Ian's check against the 12 Nov copy
  (`docs/db-changes-2026-11-24.md`, section 2) agrees that the three Job Jar
  and live chat migrations were never applied, which means **8 tables are
  absent** (`live_chat_reactions`, five `job_jar_*` from `2026_09_14_225500`,
  `job_jar_agent_runs` and `job_jar_money_ledger` from `2026_09_23_232600`).
  He found the Q3 SU/OU columns present, but a live re-check the same day
  settled it: `team_situational_records` has 12 older `q3_*` columns
  (`q3_away_w`, `q3_home_l`, `q3_nickname`, …) and **none of the 16
  `q3_su_*` / `q3_ou_*` columns** that `2026_08_07_083004` adds. So **four**
  migrations were never applied (live chat, two Job Jar, Q3 SU/OU): 8 missing
  tables plus 16 missing columns. The backlog cannot simply be marked as run.
  Those four need a decision (run them, or drop the features) with Ian and
  Marc.
- **`env()` calls outside `config/` (developers).** These read `.env` directly
  and return nothing when config is cached, which is why the server does not
  cache it: `GET_SD_PICKS` (`PicksController`, broke `/picks` until
  2026-11-20), `WEATHERAPI_KEY` and `WEATHERAPI_BASE_URL`
  (`Services/Weather/WeatherApiService`), `ENABLE_HEADERS` (60 CFB team-page
  views), `AUTOMATION_TOKEN` (`routes/web.php`), `WEATHER_API_CONTACT`
  (`Api/WeatherForecast`, has a default). Fix: add each to a `config/` file and
  read it with `config()`. Then config caching can go back into the deploy
  script.
- **Remove `/run-2026-schedule-automation` (developers).** A one-time route in
  `routes/web.php` that runs migrations and data jobs over the web when given
  `AUTOMATION_TOKEN`. Its own comment says to remove it once used.
- **`/nfltouchdown` errors (developers).** The 2025 view expects `$weatherData`,
  which the controller never passes ("Undefined variable $weatherData"). It
  errored on the old server too (12 times on 2026-11-18).
- **Laravel log retention: done 2026-11-20 (ops).** `config/logging.php` kept
  one day of logs (set deliberately in 2024, probably for disk space). Now 14
  days, or `LOG_DAILY_DAYS` in `.env`. A day is about 250 KB on the new server.
- **Weather 422s for stadiums without coordinates (developers).** Found
  2026-11-19 in the nginx access log: many `GET /api/weather/{id}` requests
  return 422. `Api/WeatherForecast::weather()` looks up the team's next game,
  takes the **home** team, and returns 422 when that team has no `lat`/`long`
  in `teams` (for example team 175, Western Ky, plays at Liberty, team 280,
  which has none). A code comment says 84 of the 212 CFB teams on the 2026
  board lack coordinates. The 422 is returned before the payload cache, so
  every card on every page load repeats the lookup query (which also uses
  `whereDate()`) and logs another 422. Fix: fill in the missing coordinates,
  and cache the "no coordinates" answer like a forecast. Not related to the
  "Sign in to view weather" message, which only means the visitor is not
  logged in.
- **Missing join indexes (developers).** Several scoreboard queries join
  `scores` and `odds` on columns with no usable index (for example
  `CfbConferenceScoreboardService`, joining on `event_id` and `team_id`). MySQL 8
  hid this with hash joins, and the new server's `join_cache_level = 8` does the
  same. Proper indexes are the real fix. `/var/log/mysql/mariadb-slow.log` on the
  new server lists queries that take over a second. `/cfbplayoffs2026` is the
  slowest page found in testing: about 3.1 s on the old server and 2.2–3.0 s on
  the new one.
- **Leftover stored procedure (developers).** `sports_odds` contains one stored
  procedure, `_add_col_if_missing`, that nothing in the repo calls. It was
  probably created by hand for a one-off change. It is copied across as is;
  confirm it is unused and drop it.
- **Stray controller file (developers).** `app/Http/Controllers/Nba4s.php`
  declares the class `TestAdminController`, which already exists in its own
  correctly named file. Composer skips the stray copy with a warning on every
  install. It looks like a leftover duplicate; confirm and delete it.
