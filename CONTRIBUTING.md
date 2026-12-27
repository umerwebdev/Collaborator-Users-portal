# Contributing to Collaborator-Users-Portal

Thank you for your interest in contributing to **Collaborator-Users-Portal**.

## Git Workflow

1. Fork the repository and clone your fork locally.
2. Create a feature or fix branch from the latest `main` branch:
   ```bash
   git checkout main
   git pull origin main
   git checkout -b fix/short-description
   ```
3. Never commit directly to `main`.
4. Keep commits focused, atomic, and descriptive.
5. Open a pull request targeting `main` with a clear summary of what changed and why.

## Coding & Security Standards

Because this is a standalone PHP/MySQL web application without a framework, every contributor must follow these baseline rules:

- **Database Access:** Always use PDO prepared statements with bound parameters (`bindValue` / `execute`). Never concatenate user input into SQL queries and avoid `SELECT *` when specific columns suffice.
- **Authentication & Authorization:** Never rely on hidden links or frontend controls for access control. Enforce `require_auth()` or `require_role()` server-side on every protected page and form handler.
- **CSRF Protection:** Every state-changing request must use `POST` (not `GET`) and validate the session CSRF token via `require_valid_csrf()`.
- **Output Escaping:** Escape all dynamic output in HTML/attribute contexts with `e()` (`htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`). In JavaScript, prefer `textContent` and DOM element creation over `innerHTML`.
- **Error Handling:** Never expose raw database errors (`PDOException::getMessage()`), stack traces, or filesystem paths to end users. Log internal errors with `error_log()` and display user-safe feedback.
- **Secrets & Runtime Files:** Never commit `.env` files, database credentials, database dumps, or runtime uploads in `Uploads/`.
- **Input Validation:** Validate and constrain all user-controlled input on the server (types, lengths, allowlisted roles, MIME types for uploads).

## Verification Before Opening a Pull Request

- Check PHP syntax across all modified PHP files where PHP is available (`find . -name '*.php' -exec php -l {} +`).
- Verify no credentials, `.env` files, or uploaded runtime files are staged (`git status` and `git diff`).
- Clearly note in your pull request description what was tested and what was not tested.

## Reporting Security Issues

Please do **not** open a public GitHub issue for security vulnerabilities. See [SECURITY.md](SECURITY.md) for responsible disclosure instructions.
