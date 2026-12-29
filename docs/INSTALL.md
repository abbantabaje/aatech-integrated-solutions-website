# Installation guide

AATech Integrated Solutions Ltd — Corporate Website & Admin System

This guide takes you from the source code to a working website with your own
administrator account. No default passwords exist in the code — **you create
the first administrator during installation.**

---

## 1. Requirements

| Requirement | Minimum | Notes |
| --- | --- | --- |
| PHP | 8.0+ | 8.1–8.5 recommended |
| PHP extensions | `pdo_mysql`, `mbstring`, `fileinfo`, `json`, `openssl`, `gd` | `gd` is used to re-encode uploads safely |
| Database | MySQL 5.7+ / MariaDB 10.3+ | utf8mb4 |
| Web server | Apache with `mod_rewrite`, or Nginx | clean URLs |
| HTTPS | Recommended | required for secure admin cookies |

Check your PHP at any time with a temporary `info.php` containing `<?php phpinfo();`
(delete it afterwards), or ask your host.

---

## 2. Upload the files

Upload the **contents** of the project to your host. Two common layouts:

### Option A — subdomain / domain root (recommended)
Point the domain (or subdomain) document root directly at the `public/` folder:

```
/home/youraccount/public_html   ->  .../public
```

### Option B — shared host where you cannot change the document root
Upload everything to `public_html/`, then create a small root `.htaccess`
(or move the contents of `public/` up and adjust `BASE_PATH`), OR set the
document root to `.../public`. If you cannot point to `public/`, the included
`.env` `APP_URL` and the front controller still work, but for best security
keep `app/`, `database/`, `.env` **outside** the web root.

Set these permissions (adjust user/group for your host):

```bash
chmod -R 755 storage public/uploads
# The installer needs to create .env in the project root:
chmod 775 .        # or ensure the PHP user can write here
```

> `public/uploads/` holds user media and `storage/logs/` holds logs. They must be
> writable by PHP. Everything else can stay read-only.

---

## 3. Run the installer

1. Open `https://your-domain/install.php`.
2. **Step 1 — Server requirements.** The page lists each requirement. Fix any
   red items (usually a missing PHP extension) before continuing.
3. **Step 1 — Database connection.** Enter your MySQL host, port, database
   name, user and password. If the database does not exist and your user has
   permission, the installer creates it automatically.
4. **Step 3 — Website & administrator.**
   - Website URL — e.g. `https://aatech.com.ng` (no trailing slash).
   - Environment — `Production` for a live site (`Local` enables debug output).
   - Administrator name / email / password — choose a **strong, unique password**.
   - Leave "Import sample content" ticked for a pre-filled site, or untick for a
     completely empty website.
5. The installer writes `.env`, imports the schema, creates your administrator
   and locks itself.
6. **Delete or rename `public/install.php` immediately.** Anyone who can reach it
   while unlocked could run the installer again.

Log in at `https://your-domain/admin/login`.

---

## 4. Manual installation (alternative)

If your host blocks `.env` writing, set it up manually:

1. Copy `.env.example` to `.env` and fill in your values
   (generate `APP_KEY` with `php -r "echo bin2hex(random_bytes(32));"`).
2. Import the database:

   ```bash
   mysql -u DB_USER -p DB_NAME < database/schema.sql
   mysql -u DB_USER -p DB_NAME < database/seed.sql    # optional sample data
   ```

3. Create your administrator (replace the placeholders — never hardcode a real
   password into any file that is committed):

   ```bash
   php -r '$p=getenv("PW"); require "app/config/config.php";
     $pdo=new PDO("mysql:host=".DB_HOST.";port=".DB_PORT.";dbname=".DB_NAME.";charset=utf8mb4",DB_USER,DB_PASS);
     $s=$pdo->prepare("INSERT INTO users (name,email,password_hash,role,is_active) VALUES (?,?,?,?,1)");
     $s->execute([getenv("NAME"), getenv("MAIL"), password_hash($p,PASSWORD_DEFAULT), "admin"]);'
   ```

   Run it with the values only in the environment, e.g.:

   ```bash
   NAME="Abba Abubakar" MAIL="admin@example.com" PW="your-strong-password" php create-admin.php && rm create-admin.php
   ```

4. Create an empty `install.lock` in the project root so the web installer stays
   disabled.

---

## 5. Post-installation checklist

- [ ] `public/install.php` deleted or renamed.
- [ ] `.env` exists, **not** web-accessible, and not committed to Git.
- [ ] `install.lock` present.
- [ ] HTTPS enabled (most hosts offer free Let's Encrypt certificates).
- [ ] From the dashboard: **Company Info**, **Contact Info** and **Homepage**
      updated with your real details and removed demo content.
- [ ] Mail settings configured (see below) so enquiry replies and password
      resets can be sent.

---

## 6. Email configuration (enquiry replies & password reset)

Enquiries are stored in the database regardless of mail settings. To send
replies by email, edit `.env`:

```ini
MAIL_FROM=no-reply@your-domain
MAIL_TRANSPORT=smtp
SMTP_HOST=smtp.yourprovider.com
SMTP_PORT=587
SMTP_USER=you@your-domain
SMTP_PASS=your-smtp-password
SMTP_SECURE=tls
```

Use your company mailbox provider's SMTP details (for example a Gmail/Google
Workspace app password, or your host's SMTP). Keep these values only in `.env`.

---

## 7. Backups

**Database**

```bash
mysqldump -u DB_USER -p DB_NAME > backup-$(date +%F).sql
```

**Files** — back up the project folder, especially:
- `public/uploads/` (all uploaded images/videos)
- `.env` (your secrets)

**Restore**

```bash
mysql -u DB_USER -p DB_NAME < backup-2026-01-01.sql
```

Many hosts also provide automated daily backups in the control panel — enable
them if available, and keep an off-server copy.

---

## 8. Troubleshooting

| Symptom | Likely cause / fix |
| --- | --- |
| 404 on `/admin/login` or other pages | `mod_rewrite` disabled, or document root not pointed at `public/`. |
| "Could not connect" during install | Wrong DB host/user/password, or DB user lacks privileges. |
| Blank page / 500 | Check `storage/logs/php-error.log`; set `APP_DEBUG=true` temporarily. |
| Uploads fail | `public/uploads/` not writable, or file larger than `UPLOAD_MAX_MB` / PHP `upload_max_filesize`. |
| Cannot send email | Set `MAIL_TRANSPORT=smtp` and correct SMTP values in `.env`. |
| Locked out | Use "Forgot password" (requires working mail), or create a new admin via SQL (see manual step 3). |
