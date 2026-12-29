# Deployment & hosting guide

AATech Integrated Solutions Ltd — corporate website

This covers (a) suggested domain names, (b) free PHP hosting for your initial
demonstration, (c) how to deploy, and (d) when to move to paid hosting.

> Prices and availability change constantly — **always confirm on the
> registrar/host's own site before purchasing.** Figures below are indicative.

---

## 1. Domain name recommendations

Suggested names (in order of preference). Check availability on your registrar's
search before registering:

| Domain | Why | Typical first-year price (verify) |
| --- | --- | --- |
| `aatech.com.ng` | Most professional for a Nigerian company | ≈ ₦10,000–₦18,000 / yr |
| `aatechintegratedsolutions.com` | Full company name, .com trust | ≈ $10–$18 / yr |
| `aatech.ng` | Short, national TLD | ≈ ₦20,000–₦35,000 / yr |
| `aatechsolutions.com` | Shorter, brandable | ≈ $10–$18 / yr |
| `aatech.tech` | Matches "technology" focus | ≈ $15–$40 / yr |
| `aatech.africa` | Pan-African reach | ≈ $10–$20 / yr |

**Recommendation:** register **`aatech.com.ng`** as the primary and
**`aatechintegratedsolutions.com`** as a secondary pointing to the same site.
`.ng` / `.com.ng` domains are registered through Nigerian registrars
(e.g. Whogohost, Qservers, Upperlink, or any NiRA-accredited registrar).
Set the primary domain to use HTTPS (free Let's Encrypt is available on most hosts
and registrars).

---

## 2. Free PHP hosting (initial demonstration)

The app runs on any host that supports **PHP 8+ and MySQL/MariaDB**. Reasonable
free options to trial the demonstration:

| Host | Free tier | Notes |
| --- | --- | --- |
| **InfinityFree** | PHP + MySQL, free subdomain, free SSL | Popular, no ads forced, has file/DB limits |
| **000webhost** | PHP + MySQL, free SSL | Simple; may show a footer brand |
| **FreeHostia** | PHP + MySQL | Small storage |
| **AwardSpace** | PHP + MySQL | Monthly limits |

Free hosts are fine for a **demonstration** but usually:
- do not allow SSH,
- cap database size / inode counts / daily hits,
- suspend idle sites,
- may not support the `.htaccess` directives you need (ask before relying on them),
- offer limited or no automated backups.

### Deploying to a free host

1. Create the account and a MySQL database from the control panel; note the
   host, database name, user and password.
2. Upload the project — usually via the File Manager or FTP. Put the app in the
   account's web folder. If you can set the document root to `public/`, do so;
   otherwise upload so that `public/` contents sit at the web root and keep
   `app/`, `database/`, `.env` out of public access.
3. Make `public/uploads/` and `storage/logs/` writable (e.g. `755`, or `777` only
   if the host requires it).
4. Visit `https://your-subdomain/install.php` and complete the 3 steps.
5. **Delete `public/install.php`.**
6. Enable the host's free SSL (Let's Encrypt) and force HTTPS.

---

## 3. When to move to paid hosting

Upgrade to a paid plan when any of these apply:

- You need a **custom domain with reliable up-time** and no advertising.
- Storage for **project images and videos** exceeds the free limit.
- You need **SSL, daily backups and email** that work reliably.
- Traffic grows (business hours peak visits) or you run **POS/CRM integrations**.
- You need **SSH/Git deployment** and staging.

For a Nigerian business, a small shared cPanel plan (with PHP 8, MySQL, SSL and
daily backups) is usually the most cost-effective first paid step. The company
email can also be provided through Google Workspace / Zoho Mail with your
domain, replacing the free Gmail address for a more professional presence.

---

## 4. Production checklist

- [ ] HTTPS forced; valid certificate installed.
- [ ] `APP_ENV=production` and `APP_DEBUG=false` in `.env`.
- [ ] `public/install.php` removed from the server.
- [ ] `.env` not web-accessible and not committed to Git.
- [ ] `APP_URL` set to the real HTTPS URL.
- [ ] SMTP configured so enquiry replies and password resets can be delivered.
- [ ] Backups enabled (host + off-server copy) — see [INSTALL.md](INSTALL.md#7-backups).
- [ ] Real company details, services and genuine projects published; demo content
      removed or clearly labelled.

---

## 5. Git-based deployment (optional)

Once the source is on GitHub, many hosts let you deploy by pulling the repo:

```bash
git clone https://github.com/<account>/aatech-integrated-solutions-website.git
cd aatech-integrated-solutions-website
cp .env.example .env      # then edit .env with your real values
```

Keep `.env`, `install.lock`, `vendor/` and `public/uploads/*` out of version
control (already handled by `.gitignore`).
