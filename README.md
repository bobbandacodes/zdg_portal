# Zambezi Diamond Group – Portal

Landing page for **portal.zambezidiamond.co.zm** showcasing the Zambezi Diamond Group of Companies.

## Companies
- ZD Limited
- ZDC Limited
- IBS Limited
- Blu Reef Limited

## Tech Stack
HTML, CSS, JavaScript, PHP 7.4+, MySQL 5.7+

---

## Local Development (XAMPP)

1. Import `database/setup.sql` via phpMyAdmin
2. The `.env` file is pre-configured for XAMPP defaults (`root` / no password)
3. Visit `http://localhost/zdgportal/`

---

## HostGator Deployment

### Step 1 – Create the Database

1. Log in to **cPanel** → **MySQL Databases**
2. Create a new database (e.g. `zdgportal`)
   - HostGator will prefix it: `cpaneluser_zdgportal`
3. Create a new database user with a strong password
   - HostGator will prefix it: `cpaneluser_dbuser`
4. Add the user to the database with **ALL PRIVILEGES**
5. Go to **phpMyAdmin**, select your new database, click **Import**, and upload `database/setup.sql`

### Step 2 – Configure the Subdomain

1. In cPanel → **Subdomains**
2. Create subdomain: `portal`
3. Domain: `zambezidiamond.co.zm`
4. Document Root: `public_html/portal` (or wherever you want the files)

### Step 3 – Upload Files

Upload **all** project files to the subdomain document root via **File Manager** or **FTP**:

```
portal/                     ← subdomain document root
├── .htaccess               ← security, HTTPS, caching
├── .user.ini               ← PHP settings
├── .env                    ← credentials (create from .env.example)
├── index.php
├── config/
│   ├── database.php
│   └── .htaccess           ← blocks direct access
├── api/
│   ├── companies.php
│   └── contact.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
└── database/
    ├── setup.sql
    └── .htaccess           ← blocks direct access
```

**Do NOT upload:** `.env.example`, `README.md`, `.gitignore` (not needed on server)

### Step 4 – Create the `.env` File

On the server, create `.env` in the document root with your real credentials:

```
APP_ENV=production

DB_HOST=localhost
DB_NAME=cpaneluser_zdgportal
DB_USER=cpaneluser_dbuser
DB_PASS=your_strong_password
DB_CHARSET=utf8mb4
```

Replace `cpaneluser` with your actual cPanel username.

### Step 5 – Set Permissions

Via File Manager or SSH:
- Directories: `755`
- PHP/HTML/CSS/JS files: `644`
- `.env` file: `600` (owner read/write only)

### Step 6 – SSL Certificate

1. cPanel → **SSL/TLS Status** or **AutoSSL**
2. Ensure `portal.zambezidiamond.co.zm` has a valid certificate
3. The `.htaccess` already forces HTTPS automatically

### Step 7 – Verify

Visit `https://portal.zambezidiamond.co.zm` — the site should load with all four companies.

---

## Security Notes

- `.env` is blocked from web access by `.htaccess`
- `config/` and `database/` directories are blocked from direct access
- Error display is disabled in production; errors are logged server-side
- All form inputs are validated and parameterised (no SQL injection)
- Security headers (X-Frame-Options, XSS protection, etc.) are set via `.htaccess`
