# Security Policy

## Reporting a Vulnerability

If you discover a security vulnerability in **Collaborator-Users-Portal**, please report it responsibly and **do not** disclose details publicly via GitHub issues, pull requests, or discussion threads before a fix is available.

To report a vulnerability:

1. Use GitHub's **Private Vulnerability Reporting** feature on the repository's **Security** tab (if enabled), or contact the repository maintainer directly through a private channel.
2. Include only the details needed to understand and reproduce the issue:
   - Affected file(s) and endpoint(s)
   - Type of vulnerability and potential impact
   - Clear reproduction steps or a minimal proof of concept
   - Any suggested remediation, if known
3. Allow reasonable time for triage and remediation before any public disclosure.

Do not include real user data, private credentials, or unrelated sensitive information in your report.

---

## Security Architecture & Deployment Notes

This repository contains static security improvements, including parameterized PDO queries, password hashing (`password_hash` / `password_verify`), session cookie hardening, CSRF token validation, server-side role checks, output escaping, HTTP security headers, and MIME-verified image uploads.

Before deploying this application outside a local development machine, administrators must also address the following operational requirements:

1. **HTTPS / TLS:** Always serve the application over HTTPS and set `APP_SESSION_SECURE=true` in `.env`.
2. **Least-Privilege Database Account:** Configure `DB_USER` with only the privileges required on the application database (never use `root` or an empty password).
3. **Upload Directory Execution Blocking & Image Re-encoding:**
   - Apache servers can rely on the root `.htaccess` file (requires `mod_rewrite` and `AllowOverride` permitting `Options`, `FileInfo`, and `AuthConfig`/`Limit` directives) to block dotfiles, `database/`, and non-image execution under `/Uploads/`.
   - **Nginx or other web servers ignore `.htaccess` files.** You must configure equivalent server rules to block sensitive files/directories and disable PHP execution in `/Uploads/`, or move uploaded files outside the webroot and serve them through a dedicated PHP download handler.
   - For production use, consider re-encoding uploaded JPEG/PNG files through GD or Imagick to strip embedded EXIF/XMP metadata and neutralize polyglot image payloads.
4. **Rate Limiting & Brute-Force Protection:** The codebase includes only session-scoped failed-login throttling. Configure IP- and account-based rate limiting at the reverse proxy, web server, or database layer for any internet-facing deployment.
5. **Production Error Handling:** Keep `APP_DEBUG=false` so PHP errors and stack traces are logged rather than shown to users.
6. **Git History Hygiene:** Initial commit `87f1ec5` in Git history contains previously committed files under `Uploads/`—including a screenshot displaying plaintext credentials from an external registration prompt and a personal workspace photograph—as well as default local development database settings (`root` with empty password). Rotate any exposed credentials immediately and evaluate rewriting Git history (for example, using `git filter-repo`) before considering the repository history clean.
