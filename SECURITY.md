# Security Policy

## Supported version

Security fixes are prioritized for the latest code on the `main` branch. The latest published release may not contain every subsequent fix or improvement.

## Reporting a vulnerability

Please do not publish exploitable details, credentials, personal data, or proof-of-concept payloads in a public issue.

1. Use GitHub's **Report a vulnerability** option in the repository Security tab when private vulnerability reporting is available.
2. If private reporting is unavailable, contact the repository maintainer through the maintainer's GitHub profile and request a private reporting channel.
3. Include the affected area, impact, reproduction conditions, and any safe mitigation you have identified. Avoid including real customer data or production secrets.

The maintainer will review the report and coordinate a fix or clarification. Please allow reasonable time for investigation before public disclosure.

## Security notes for deployment

- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Use HTTPS and strong, unique credentials.
- Keep `.env`, application keys, database credentials, backups, and customer data out of Git.
- Change demo credentials before any public deployment.
- Apply migrations only after reviewing the migration and backing up important production data.
- Enforce authorization and tenant ownership on the server for every sensitive operation.
- Do not treat the PWA cache as offline transaction storage.
- Database backup and restore routes are not currently enabled as a complete multi-tenant-safe feature.

This policy does not represent a completed independent security audit or a guarantee that the application is free of vulnerabilities.
