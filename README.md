# Collaborator-Users-Portal

A standalone PHP, JavaScript, HTML, and CSS web application for managing portal users, user profiles, role-based collaboration workflows, and basic portal branding settings.

> **Current Project Status — Non-Operational / Unverified End-to-End:**
> This application is **currently non-operational** and has **not** been executed, deployed, or verified end-to-end against a live PHP server or MySQL database. Recent work focused strictly on static security remediation, syntax validation (`php -l` and `node --check`), code cleanup, and repository documentation. Do **not** treat this project as working out of the box or production-ready without full runtime verification and database schema confirmation.

---

## Overview & Purpose

Collaborator-Users-Portal is a lightweight, framework-free PHP/MySQL user management portal designed around three user roles:

- **Standard users (`user`):** Register, sign in, view the collaborator directory (usernames and roles, without exposing other users' email addresses), search collaborators by role, and manage their own profile, profile photo, and password.
- **Editors (`editor`):** View collaborator emails and add, edit, or delete `editor` and `user` accounts while being restricted from modifying or creating `admin` accounts.
- **Administrators (`admin`):** Manage all collaborator accounts (including `admin` role assignments) and update portal-wide branding metadata (site title, description, and logo).

---

## Features (Based on Current Source Code)

- **Authentication & Sessions**
  - Self-registration (`includes/signup.inc.php`) and sign-in (`includes/signin.inc.php`) using `password_hash(..., PASSWORD_DEFAULT)` and `password_verify()`.
  - Password validation enforcing 8+ UTF-8 characters, a 72-byte ceiling (matching bcrypt's truncation limit), and NUL-byte rejection (`includes/validation.inc.php`).
  - Centralized session initialization (`includes/configSessions.inc.php`) with server-side inactivity expiration, periodic session ID regeneration, session rotation on sign-in and password change, `HttpOnly` / `SameSite=Lax` cookies, and POST-only CSRF-protected logout (`includes/logout.inc.php`).
  - Basic session-scoped failed sign-in attempt throttling.
- **Role-Based Access Control (RBAC)**
  - Server-side role checks (`require_role()` in `includes/security.inc.php`) on all administrative, editor, and site-management endpoints.
  - Role-based email privacy: `dashboard.php` and `templates/search.inc.php` expose email addresses only to `admin` and `editor` roles, omitting other users' emails for standard `user` accounts.
- **User Profile Management** (`profilepage.php`)
  - Update display name (`profile_name`), personal bio (`bio`), profile photo (`forms/uplodeimg.inc.php`), and account password (`includes/updatepassword.inc.php`).
- **Collaborator Directory & Search** (`dashboard.php`, `templates/search.inc.php`)
  - Tabular user listing with role-aware edit and POST-only delete controls.
  - Authenticated AJAX role search returning JSON rendered via safe DOM methods (`textContent`, zero `innerHTML`) in `searchform.js`.
- **Portal Branding Settings (Admin Only)** (`templates/managesite/managesite.inc.php`)
  - Upload portal logo (`forms/userportal_logo.inc.php`), update site title (`includes/updatetitle.inc.php`), and update site description (`includes/updatesitebio.inc.php`).

---

## Technology Stack

- **Backend:** Plain PHP (8.0+ required; uses union types, `match`, `str_starts_with`, `str_contains`, `PDO`, `fileinfo`, `session`, optional `mbstring`)
- **Database:** MySQL / MariaDB (accessed via PHP `PDO` with prepared statements)
- **Frontend:** Vanilla HTML5, CSS3 (`style.css`), and Vanilla JavaScript (`script.js`, `searchform.js`, `submitprofile.js`)
- **Dependencies:** None (no PHP framework, Composer packages, or npm build tooling)
- **CI Checks:** Lightweight GitHub Actions syntax check workflow (`.github/workflows/syntax-check.yml`) running `php -l` and `node --check` only

---

## Project Structure

```text
Collaborator-Users-Portal/
├── .github/
│   └── workflows/
│       └── syntax-check.yml                   # Static PHP & JS syntax check workflow (no DB/deploy)
├── index.php                                  # Sign-in and sign-up entry page
├── dashboard.php                              # Authenticated collaborator directory & site banner
├── profilepage.php                            # Authenticated user profile & password settings
├── script.js                                  # Login/Sign-up tab switching
├── searchform.js                              # Authenticated role search & delete confirmation handler
├── submitprofile.js                           # Client-side image pre-check & auto-submit
├── style.css                                  # Application stylesheet
├── .env.example                               # Template environment configuration (placeholders only)
├── .gitignore                                 # Git ignore rules
├── .htaccess                                  # Apache hardening rules (blocks dotfiles, database/, script execution in Uploads/)
├── CONTRIBUTING.md                            # Contribution guidelines
├── SECURITY.md                                # Security policy & reporting instructions
├── database/
│   └── schema.sql                             # Unverified draft MySQL schema inferred from source code
├── Crud/
│   ├── deletecrud.inc.php                     # POST handler: delete user (admin/editor)
│   ├── deletecrud_view.inc.php                # Delete error feedback helper
│   ├── editcrud.inc.php                       # Edit user page (admin/editor)
│   ├── editcrudOperations_model.inc.php       # POST handler: update user (admin/editor)
│   ├── editcrudOperations_view.inc.php        # Edit error feedback helper
│   └── AddUser/
│       ├── adduser.inc.php                    # Add user form page (admin/editor)
│       ├── adminAdduser.inc.php               # POST handler: admin user creation
│       ├── adminAdduser_contr.inc.php         # Admin add-user validation helper
│       ├── adminAdduser_model.inc.php         # Admin add-user persistence helper
│       ├── adminAdduser_view.inc.php          # Admin add-user feedback helper
│       ├── editorAdduser.inc.php              # POST handler: editor user creation
│       ├── editorAdduser_contr.inc.php        # Editor add-user validation helper
│       ├── editorAdduser_model.inc.php        # Editor add-user persistence helper
│       └── editorAdduser_view.inc.php         # Editor add-user feedback helper
├── forms/
│   ├── uplodeimg.inc.php                      # POST handler: user profile photo upload
│   ├── userportal_logo.inc.php                # POST handler: admin portal logo upload
│   └── userportal_logo_view.inc.php           # Portal logo view & feedback helper
├── includes/
│   ├── env.inc.php                            # .env loader, URL helper, error display config
│   ├── security.inc.php                       # Security headers, escaping, CSRF, auth & RBAC helpers
│   ├── configSessions.inc.php                 # Hardened session bootstrap & timeout management
│   ├── dbh.inc.php                            # Environment-driven PDO database connection
│   ├── validation.inc.php                     # Shared server-side input validation helpers
│   ├── upload.inc.php                         # Shared MIME/image-verified file upload helper
│   ├── logout.inc.php                         # POST handler: session termination
│   ├── signin.inc.php                         # POST handler: user authentication
│   ├── signin_contr.inc.php                   # Sign-in validation helpers
│   ├── signin_model.inc.php                   # Sign-in database queries
│   ├── signin_view.inc.php                    # Sign-in feedback helper
│   ├── signup.inc.php                         # POST handler: user registration
│   ├── signup_contr.inc.php                   # Sign-up validation helpers
│   ├── signup_model.inc.php                   # Sign-up database persistence
│   ├── signup_view.inc.php                    # Sign-up feedback helper
│   ├── submitprofile.inc.php                  # POST handler: bio update
│   ├── submitprofile_contr.inc.php            # Bio validation helper
│   ├── submitprofile_model.inc.php            # Bio display helper
│   ├── submitprofile_view.inc.php             # Bio feedback helper
│   ├── submitprofileUsername.inc.php          # POST handler: display name update
│   ├── submitprofileUsername_contr.inc.php    # Display name validation helper
│   ├── submitprofileUsername_model.inc.php    # Display name display helper
│   ├── submitprofileUsername_view.inc.php     # Display name feedback helper
│   ├── updatepassword.inc.php                 # POST handler: password change
│   ├── updatepassword_contr.inc.php           # Password update validation helper
│   ├── updatepassword_model.inc.php           # Current password verification helper
│   ├── updatepassword_view.inc.php            # Password feedback helper
│   ├── updatesitebio.inc.php                  # POST handler: admin website bio update
│   ├── updatesitebio_contr.inc.php            # Website bio validation helper
│   ├── updatesitebio_model.inc.php            # Website bio persistence & display
│   ├── updatesitebio_view.inc.php             # Website bio feedback helper
│   ├── updatetitle.inc.php                    # POST handler: admin site title update
│   ├── updatetitle_contr.inc.php              # Site title validation helper
│   ├── updatetitle_model.inc.php              # Site title persistence & display
│   └── updatetitle_view.inc.php               # Site title feedback helper
├── templates/
│   ├── header.php                             # Shared navigation header fragment
│   ├── footer.php                             # Shared footer fragment
│   ├── search.inc.php                         # Authenticated JSON role-search endpoint
│   └── managesite/
│       └── managesite.inc.php                 # Admin website settings page
└── Uploads/
    └── .gitkeep                               # Preserves empty uploads directory in Git (no images stored in repo)
```

---

## Prerequisites

- **PHP 8.0 or later** with the following extensions enabled:
  - `pdo`
  - `pdo_mysql`
  - `fileinfo` (required for server-side MIME type verification on uploads)
  - `session`
  - `mbstring` (recommended for multibyte UTF-8 length checks; falls back to UTF-8 regex when absent)
- **MySQL 8.0+ or MariaDB 10.4+**
- **Web server** capable of executing PHP (such as Apache with `mod_php`/PHP-FPM or Nginx + PHP-FPM)

---

## Configuration & Database Setup (Reference Only)

> **Important:** The steps below document how the codebase expects to be configured based on static inspection of the source files. Because the application is currently non-operational and untested end-to-end, following these steps does **not** guarantee a working runtime environment without further debugging and verification.

1. **Clone the repository:**
   ```bash
   git clone https://github.com/umerwebdev/Collaborator-Users-Portal.git
   cd Collaborator-Users-Portal
   ```

2. **Create a local `.env` file from the template:**
   ```bash
   cp .env.example .env
   ```
   Edit `.env` with your environment-specific database settings. Never commit `.env` (it is ignored via `.gitignore`).

3. **Review the unverified draft SQL schema before importing:**
   [database/schema.sql](database/schema.sql) is an **unverified draft schema** reconstructed from the original partial SQL snippet and PHP queries—**not** a verified database migration. Confirm all column names, lengths, and constraints against your database before running:
   ```bash
   mysql -u <your_db_user> -p < database/schema.sql
   ```
   > **Admin account setup (requires confirmation):** Public registration on `index.php` always creates `user`-role accounts. Accessing `admin` features (`Add User` with admin privileges or `Manage Website`) requires manually assigning `role = 'admin'` to an account in `site_users`.

4. **Upload directory permissions & server hardening:**
   Ensure the PHP process can write to `Uploads/` and that your web server prevents script execution inside `Uploads/` (see [Security Considerations](#security-considerations)).

---

## Environment Variables

All supported variables are documented with placeholders in [.env.example](.env.example):

| Variable | Required | Default | Description |
| --- | --- | --- | --- |
| `APP_BASE_PATH` | No | *(empty)* | URL path prefix if hosted under a subdirectory (e.g. `/Collaborator-Users-Portal`). Leave empty when served from the document root. |
| `APP_DEBUG` | No | `false` | Controls PHP `display_errors`. Keep `false` outside local debugging. |
| `SESSION_LIFETIME` | No | `1800` | Session cookie lifetime and server-side inactivity timeout in seconds (minimum `300`). |
| `APP_SESSION_SECURE` | No | *(auto-detected)* | Forces the `Secure` attribute on session cookies (`true` or `false`). When unset, auto-detects HTTPS. |
| `APP_SESSION_DOMAIN` | No | *(empty)* | Optional cookie domain scope. Leave empty for host-only cookies. |
| `MAX_UPLOAD_BYTES` | No | `2097152` | Maximum allowed uploaded image size in bytes (default 2 MB). |
| `DB_HOST` | No | `127.0.0.1` | MySQL server hostname or IP address. |
| `DB_PORT` | No | `3306` | MySQL server port (digits only). |
| `DB_NAME` | **Yes** | *(none)* | Target MySQL database name (e.g., `user_portal_management`). |
| `DB_USER` | **Yes** | *(none)* | Least-privilege MySQL username (avoid `root`). |
| `DB_PASS` | No | *(empty)* | Password for `DB_USER`. |
| `DB_CHARSET` | No | `utf8mb4` | Character set for the PDO connection. |

---

## Local Serving Notes

Because the repository consists of plain PHP files with no build step, the directory layout is structured to be served directly by a PHP-capable web server pointed at the repository root (such as Apache DocumentRoot or `php -S 127.0.0.1:8000` with `APP_BASE_PATH=` empty).

> **Reminder:** Local startup and end-to-end workflows have **not** been tested. Expect to troubleshoot runtime or database schema discrepancies if you attempt to run the project.

---

## Security Considerations

Key defensive controls implemented in the source code include:

- **Prepared Statements:** Database queries use PDO prepared statements with `PDO::ATTR_EMULATE_PREPARES => false`.
- **Password Hashing & Validation:** Passwords use `password_hash(..., PASSWORD_DEFAULT)` / `password_verify()`, reject NUL bytes, require at least 8 UTF-8 characters, and cap length at 72 bytes to avoid silent bcrypt truncation.
- **CSRF Protection:** State-changing forms (sign-in, sign-up, profile updates, password changes, user CRUD, site settings, uploads, and logout) submit session-bound CSRF tokens validated with `hash_equals()`.
- **Server-Side RBAC & Data Minimization:** Administrative and editor endpoints verify the user's current role from the database on each request; email addresses in the directory and role search are restricted to `admin` and `editor` roles.
- **Output Escaping & Strict CSP:** Server-rendered dynamic output uses `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`, `searchform.js` builds DOM nodes via `textContent` and CSS classes (no `innerHTML` or inline style mutations), and responses emit `Content-Security-Policy`, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, and `Permissions-Policy`.
- **Hardened File Uploads:** Uploads check `is_uploaded_file()`, actual file size limits, `finfo` MIME detection, and `getimagesize()` (`image/jpeg` and `image/png` only), generate `random_bytes(16)` filenames, and pair with a root Apache `.htaccess` blocking dotfiles, `database/`, and non-image execution inside `Uploads/`.

Additional deployment-level hardening is mandatory before exposing this project to any network (TLS/HTTPS, Nginx upload execution rules if not using Apache, moving uploads outside the webroot, and IP/account-level brute-force rate limiting). See [SECURITY.md](SECURITY.md) for details.

---

## Project Limitations & Current Status

- **Non-Operational & Untested End-to-End:** The application has not been started, connected to MySQL, or tested end-to-end. Only static analysis and syntax validation (`php -l` and `node --check`) have been performed.
- **Unverified Draft Schema:** [database/schema.sql](database/schema.sql) was inferred from the original partial SQL snippet and PHP queries (`profile_name`, `site_logo`, `site_title`, `site_discription`) and has not been validated against a live database.
- **Legacy Global Site Settings Architecture:** Global portal metadata (`site_title` and `site_discription`) is stored directly on `site_users` rows rather than in a dedicated `site_settings` table. Updating either field runs `UPDATE site_users SET ...` across every user row. Migrating these fields into a separate `site_settings` table is recommended in a future schema revision.
- **Session-Only Login Throttling:** Failed sign-in throttling is tracked per PHP session (`$_SESSION['login_attempts']`), which an attacker can bypass by discarding session cookies. Any future internet-facing deployment requires IP- and account-level rate limiting via a reverse proxy, WAF, or database/Redis store.
- **Apache-Specific Upload & Directory Protection:** The root `.htaccess` only applies to Apache servers with `mod_rewrite` and appropriate `AllowOverride` settings. Nginx and other servers ignore `.htaccess` and must explicitly block `.env`, `.git/`, `database/`, and PHP execution in `/Uploads/`, or uploads should be moved outside the webroot.
- **Legacy File & Column Naming:** Original spellings such as `forms/uplodeimg.inc.php` and `site_discription` were preserved to avoid breaking existing links or database tables.
- **No Automated Runtime Test Suite:** Only static PHP and JavaScript syntax checks are configured in CI; there are no unit, integration, or browser tests.

---

## Contributing

Contributions are welcome. Please read [CONTRIBUTING.md](CONTRIBUTING.md) before opening a pull request.

---

## License

No `LICENSE` file is currently present in this repository, and the software license has not been confirmed. Until a license is explicitly added by the repository owner, all rights remain reserved and reuse terms require confirmation from the maintainer.
