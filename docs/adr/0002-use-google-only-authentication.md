# ADR 0002: Use Google-Only Authentication

## Status

Accepted

## Context

The product needs a simple authentication experience without retaining responsibility for password registration, verification, recovery, and credential security. Supporting both passwords and Google would preserve a fallback but would also retain two authentication paths and require account-linking UX.

## Decision

Use Google as the only credential verifier. Laravel Socialite handles Google OAuth, while Laravel continues to own the User and Sanctum Authenticated Session. A verified Google Identity links to exactly one User; a new identity requires explicit account-creation confirmation.

Password authentication endpoints and password credential storage are retired. A forward migration removes the password column and password-reset token table from existing databases; structural rollback can recreate empty nullable structures, but only a verified pre-migration database backup can restore retired credential data.

## Consequences

The application avoids password handling and presents one authentication path. It depends on Google availability and eligibility, excludes people without Google access, and would require deliberate schema and interface changes to add another provider or restore passwords.
