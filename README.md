# Collaborator-Users-Portal

A standalone PHP, JavaScript, HTML, and CSS web application for managing portal users, user profiles, role-based collaboration workflows, and basic portal branding settings.

> **Project Status:** This repository has undergone static security hardening, code cleanup, and documentation improvements, **but it has not been executed or tested end-to-end against a live PHP server or MySQL database**. It should **not** be treated as production-ready without thorough integration testing and environment verification.

---

## Overview & Purpose

Collaborator-Users-Portal provides a lightweight, framework-free user management portal backed by MySQL (via PDO). It addresses the need for a simple role-based directory where:

- Standard users can register, sign in, view the collaborator directory, search users by role, and manage their own profile and password.
- Editors can add, edit, and remove non-administrator accounts.
- Administrators can manage all collaborator accounts (including role assignments) and update portal-wide branding metadata (site title, description, and logo).

---

## Features (Based on Current Source Code)

- **Authentication & Sessions**
  - User registration (`includes/signup.inc.php`) and sign-in (`includes/signin.inc.php`) with `password_hash()` / `password_verify()`.
  - Session-based authentication with configurable inactivity expiration, periodic session ID regeneration, `HttpOnly` / `SameSite=Lax` cookie settings, and POST-only CSRF-protected logout (`includes/logout.inc.php`).
  - Basic session-scoped failed sign-in throttling.
- **Role-Based Access Control (RBAC)**
  - Three roles defined in the schema: `admin`, `editor`, and `user`.
  - `user`: View user directory, search by role, update own profile details, profile photo, and password.
  - `editor`: All `user` capabilities plus adding, editing, and deleting `editor` and `user` accounts (restricted from modifying or creating `admin` accounts).
  - `admin`: Full user CRUD management (including `admin` role assignment) and access to website settings (`templates/managesite/managesite.inc.php`).
- **User Profile Management** (`profilepage.php`)
  - Update display name (`profile_name`), personal bio (`bio`), profile photo (`forms/uplodeimg.inc.php`), and account password (`includes/updatepassword.inc.php`).
- **Collaborator Directory & Search** (`dashboard.php`, `templates/search.inc.php`)
  - Tabular user listing with role-aware edit/delete controls.
  - Authenticated AJAX role search returning JSON results rendered via safe DOM methods (`searchform.js`).
- **Portal Branding Settings (Admin Only)** (`templates/managesite/managesite.inc.php`)
  - Upload portal logo (`forms/userportal_logo.inc.php`), update site title (`includes/updatetitle.inc.php`), and update site description (`includes/updatesitebio.inc.php`).

---

## Technology Stack

- **Backend:** Plain PHP (8.0+ recommended; uses typed properties/union types, `match`, `str_starts_with`, `PDO`, `fileinfo`, `session`)
- **Database:** MySQL / MariaDB (accessed via PHP `PDO` with prepared statements)
- **Frontend:** Vanilla HTML5, CSS3 (`style.css`), and Vanilla JavaScript (`script.js`, `searchform.js`, `submitprofile.js`)
- **Dependencies:** None (no framework, Composer packages, or npm build tooling)

---

## Project Structure

```text
Collaborator-Users-Portal/
├── index.php                                  # Sign-in and sign-up entry page
├── dashboard.php                              # Authenticated collaborator directory & site banner
├── profilepage.php                            # Authenticated user profile & password settings
├── script.js                                  # Login/Sign-up tab switching
├── searchform.js                              # Authenticated role search & delete confirmation handler
├── submitprofile.js                           # Client-side image pre-check & auto-submit
├── style.css                                  # Application stylesheet
├── .env.example                               # Template environment configuration (placeholders only)
├── .gitignore                                 # Git ignore rules
├── CONTRIBUTING.md                            # Contribution guidelines
├── SECURITY.md                                # Security policy & reporting instructions
├── database/
│   └── schema.sql                             # Inferred MySQL schema (requires verification)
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
    ├── .htaccess                              # Apache rules disabling script execution & directory listing
    └── .gitkeep                               # Preserves uploads directory in Git
```

---

## Prerequisites

- **PHP 8.0 or later** with the following extensions enabled:
  - `pdo`
  - `pdo_mysql`
  - `fileinfo` (required for server-side MIME type verification on uploads)
  - `session`
- **MySQL 8.0+ or MariaDB 10.4+**
- **Web server** capable of executing PHP (such as Apache with `mod_php` / PHP-FPM, Nginx + PHP-FPM, or PHP's built-in development server for local inspection)

---

## Installation & Configuration

1. **Clone the repository:**
   ```bash
   git clone https://github.com/umerwebdev/Collaborator-Users-Portal.git
   cd Collaborator-Users-Portal
   ```

2. **Create your local environment file:**
   ```bash
   cp .env.example .env
   ```
   Edit `.env` and configure your database connection and application settings. Do **not** commit `.env` to Git (it is listed in `.gitignore`).

3. **Create the database and table:**
   Review [database/schema.sql](database/schema.sql) and confirm that its columns match your target database before importing it:
   ```bash
   mysql -u <your_db_user> -p < database/schema.sql
   ```
   > **Important:** Self-registration via `index.php` always assigns the `user` role. To access administrator features (`Add User` with `admin` role or `Manage Website`), you must manually promote an initial user account to `role = 'admin'` in the `site_users` table (needs confirmation/configuration during setup).

4. **Ensure upload directory permissions:**
   Verify that your PHP process user has write permission to the `Uploads/` directory and that your web server prevents script execution inside `Uploads/` (see [Security Considerations](#security-considerations)).

---

## Environment Variables

All configurable settings are documented in [.env.example](.env.example):

| Variable | Required | Default | Description |
| --- | --- | --- | --- |
| `APP_BASE_PATH` | No | *(empty)* | URL path prefix if hosted under a subdirectory (for example, `/Collaborator-Users-Portal`). Leave empty when served from the document root. |
| `APP_DEBUG` | No | `false` | Controls PHP `display_errors`. Keep `false` outside local debugging. |
| `SESSION_LIFETIME` | No | `1800` | Session cookie lifetime and server-side inactivity timeout in seconds (minimum `300`). |
| `APP_SESSION_SECURE` | No | *(auto-detected)* | Forces the `Secure` attribute on session cookies (`true` or `false`). When unset, auto-detects HTTPS. |
| `APP_SESSION_DOMAIN` | No | *(empty)* | Optional cookie domain scope. Leave empty for host-only cookies. |
| `MAX_UPLOAD_BYTES` | No | `2097152` | Maximum allowed uploaded image size in bytes (default 2 MB). |
| `DB_HOST` | No | `127.0.0.1` | MySQL server hostname or IP address. |
| `DB_PORT` | No | `3306` | MySQL server port. |
| `DB_NAME` | **Yes** | *(none)* | Target MySQL database name (e.g., `user_portal_management`). |
| `DB_USER` | **Yes** | *(none)* | Least-privilege MySQL username (avoid using `root`). |
| `DB_PASS` | No | *(empty)* | Password for `DB_USER`. |
| `DB_CHARSET` | No | `utf8mb4` | Character set for the PDO connection. |

---

## Running Locally

The repository uses plain PHP files and does not require a build step. Once PHP and MySQL are configured and `.env` is populated, the application is designed to be served from a PHP-capable web server pointed at the repository root (for example, Apache DocumentRoot or `php -S 127.0.0.1:8000` with `APP_BASE_PATH=` empty).

> **Note:** End-to-end runtime execution has **not** been tested during the recent security and cleanup refactor. You should verify database schema compatibility, web server configuration, and user workflows locally before relying on any feature.

---

## Security Considerations

Key defensive controls implemented in the source code include:

- **Prepared Statements:** Database queries use PDO prepared statements with `PDO::ATTR_EMULATE_PREPARES => false`.
- **Password Hashing:** Passwords are hashed using `password_hash(..., PASSWORD_DEFAULT)` and verified with `password_verify()`.
- **CSRF Protection:** All state-changing forms (including login, sign-up, profile updates, password changes, user CRUD, site settings, file uploads, and logout) include session-bound CSRF tokens validated with `hash_equals()`.
- **Server-Side RBAC:** Administrative and editor endpoints validate the authenticated user's role from the database on every request and enforce strict role allowlists.
- **Output Escaping & Safe DOM Rendering:** Server-rendered dynamic values are escaped via `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`, and role search renders JSON responses using `textContent` rather than `innerHTML`.
- **Hardened File Uploads:** Image uploads validate `is_uploaded_file()`, size limits, actual MIME type via `finfo`, image dimensions via `getimagesize()`, generate cryptographically random filenames, and include an Apache `Uploads/.htaccess` file blocking script execution.
- **Security Headers:** Responses emit `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, and `Content-Security-Policy`.

Additional deployment-level hardening is still required before exposing this application to a network (such as TLS/HTTPS, Nginx upload-directory execution blocking if not using Apache, moving uploads outside the webroot, and IP/account-level brute-force rate limiting). See [SECURITY.md](SECURITY.md) for details.

---

## Project Limitations & Current Status

- **Not End-to-End Tested:** The application has not been executed against a live PHP runtime or MySQL server as part of the recent audit and cleanup. Runtime behavior and SQL queries require verification.
- **Schema Verification Needed:** The original repository included only a partial draft SQL snippet (previously named `untitiled`). Columns such as `profile_name`, `site_logo`, `site_title`, and `site_discription` were inferred from the PHP code and added to [database/schema.sql](database/schema.sql), but should be confirmed against any existing database.
- **Legacy Global Site Settings Storage:** Global settings (`site_title` and `site_discription`) are stored directly on `site_users` rows rather than in a dedicated `site_settings` table. Updating them updates all rows in `site_users`. Refactoring this into a separate table is recommended in a future database migration.
- **Legacy File Naming:** Some existing filenames (such as `forms/uplodeimg.inc.php` and the `site_discription` column) preserve original spellings to avoid breaking existing references or database columns.
- **Session-Only Login Throttling:** Failed sign-in throttling is tracked per PHP session rather than by IP address or database record; production environments should add server/proxy-level rate limiting.
- **Uploads Inside Webroot:** Uploaded images remain under `Uploads/` to preserve the existing architecture. Moving uploaded assets outside the webroot and serving them via an authenticated controller is recommended for production use.
- **No Automated Test Suite:** The repository currently has no unit, integration, or browser tests.

---

## Contributing

Contributions are welcome. Please read [CONTRIBUTING.md](CONTRIBUTING.md) before opening a pull request.

---

## License

No `LICENSE` file is currently present in this repository, and the software license has not been confirmed. Until a license is explicitly added by the repository owner, all rights remain reserved and redistribution or reuse terms require confirmation from the maintainer.
