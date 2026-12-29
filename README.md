# AATech Integrated Solutions Ltd — Corporate Website & Admin System

**Technology. Innovation. Reliable Solutions.**

A complete, production-ready corporate website, project portfolio and secure
administration dashboard for **AATech Integrated Solutions Ltd**
(CAC **RC 9801367**, Katsina State, Nigeria).

Built with plain PHP 8 + MySQL and a small custom MVC layer — no heavy
framework, easy to deploy on any standard shared PHP host.

**Source repository:** https://github.com/abbantabaje/aatech-integrated-solutions-website

---

## Company details (used throughout the site)

| Field | Value |
| --- | --- |
| Company name | AATech Integrated Solutions Ltd |
| CAC registration | RC 9801367 |
| Company type | Private Company Limited by Shares |
| Registration date | 25 August 2026 |
| Status | Active |
| Country / State | Nigeria / Katsina State |
| Address | No. 10, Amadi Kurti Road, Rimi, Katsina State, Nigeria. |
| Email | aatechsolutionltd@gmail.com |
| Phone | +2348101014911 |
| Director | Abba Abubakar |

All of the above are editable from the admin dashboard (Company Info / Contact Info).

---

## Features

**Public website (10 pages)**
Home · About Us · Our Services (+ per-service pages) · Our Projects (+ per-project pages) ·
Our Technology · Blog & News · Contact Us · Request a Quotation · Privacy Policy · Terms & Conditions.
Plus `sitemap.xml` and `robots.txt`.

Homepage includes: professional hero, company introduction, services overview,
featured projects, "Why Choose AATech", working process, customer enquiry form,
floating WhatsApp button and a footer with official contact details.

**Seven service categories**
Software Development · Computer Networking · CCTV & Security Systems ·
Solar & Inverter Solutions · IT Support & Consultancy · Drone Technology ·
AI & Emerging Technology.

**Secure admin dashboard**
- Project management — add/edit/delete, multi-image upload, video upload or embed,
  descriptions, category, technologies, complete date, client (with authorisation flag),
  location, live URL, GitHub URL, featured flag, publish/unpublish, demo flag.
- Service management — CRUD, feature lists, images, drag-free re-order, publish/unpublish.
- Website content — homepage, company info, contact info, social links, legal pages.
- Blog & news — full article management.
- Testimonials — managed, only for genuine/authorised quotes.
- Categories — project and blog categories.
- Enquiries & quotation requests — inbox, status tracking and reply-by-email.
- Dashboard overview — totals for projects (published/draft), enquiries, services,
  articles, recent activity and latest uploads.
- Administrators — role-based access (`admin` / `editor`), activate/deactivate.

**Security**
- Administrator login with `password_hash()` (bcrypt/argon), no default passwords in code.
- The **first administrator is created by you during installation**.
- CSRF protection on every state-changing form.
- Secure sessions (HttpOnly, SameSite=Lax, periodic ID regeneration, HTTPS-aware cookie).
- File-upload validation: MIME sniffing + image re-encoding to strip payloads,
  size limits, safe randomised filenames, script execution disabled in `/uploads`.
- Prepared statements (PDO, emulation off), HTML escaping on output, honeypot
  fields and login throttling, password reset flow.

---

## Requirements

- PHP **8.0+** (8.1–8.5 recommended) with `pdo_mysql`, `mbstring`, `fileinfo`, `json`, `openssl`, `gd`
- MySQL 5.7+ / MariaDB 10.3+
- Apache with `mod_rewrite` (or Nginx equivalent) — needed for clean URLs

---

## Quick start

1. Upload the project to your host (see [docs/INSTALL.md](docs/INSTALL.md)).
2. Point your web root to the **`public/`** directory.
3. Make sure `public/uploads/` and `storage/logs/` are writable.
4. Open `https://your-domain/install.php` in a browser and follow the 3 steps:
   database connection → website + administrator → done.
5. **Delete `public/install.php`** when finished.

The installer writes your `.env`, imports the database schema (and sample data
if you choose), and creates your first administrator account.

Full instructions: **[docs/INSTALL.md](docs/INSTALL.md)**.
Using the dashboard: **[docs/ADMIN_MANUAL.md](docs/ADMIN_MANUAL.md)**.
Deployment & domain guidance: **[docs/DEPLOYMENT.md](docs/DEPLOYMENT.md)**.

---

## Project structure

```
aatech-integrated-solutions-website/
├── app/
│   ├── bootstrap.php          # autoloader, error handling, secure session
│   ├── routes.php             # all route definitions
│   ├── config/config.php      # configuration + .env loader
│   ├── core/                  # Router, Controller, Model, Database, Auth, Csrf,
│   │                          #   Uploader, Mailer, Validator, View, helpers
│   ├── controllers/           # public controllers
│   │   └── Admin/             # admin controllers
│   ├── models/                # data models
│   └── views/                 # layouts, pages, admin views, error pages
├── database/
│   ├── schema.sql             # full database schema
│   └── seed.sql               # sample data (company info, services, demo content)
├── public/                    # ← web root
│   ├── index.php              # front controller
│   ├── install.php            # one-time installer (delete after use)
│   ├── .htaccess              # routing + security headers
│   ├── assets/                # css, js, logo, favicon
│   └── uploads/               # uploaded media (git-ignored)
├── storage/logs/              # application logs
├── .env.example               # secure configuration example
├── composer.json
└── LICENSE
```

---

## Sample & demonstration content

Sample data is included so the site is not empty on first run. Any project or
article that is **not** a real, completed piece of work is clearly labelled
`is_demo` / `[DEMO]` and is marked as a *demonstration* both in the dashboard
and on the public site. No customers, installations or results have been
invented — replace the demonstration rows with your genuine work.

---

## Licence

Released under the [MIT Licence](LICENSE).

© 2026 AATech Integrated Solutions Ltd.
