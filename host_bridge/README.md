# Zomorod Melal Host Bridge — recovery stage 1

This release-stage bridge intentionally exposes **one authenticated, read-only GET endpoint**:

- `GET /host_bridge/health.php`

It reports only boolean checks for the canonical cPanel app root, Passenger entrypoint, Django project directory, host requirements file, and writable restart directory. It never returns file contents, environment variables, secrets, directory listings, or arbitrary paths. It does not execute commands and cannot modify or delete files.

## Host prerequisites

- Deploy this directory under the domain's document root at `/host_bridge`.
- Store a high-entropy random token outside the web root at `/home/zomorodm/.host_bridge_token`.
- Restrict that token file to the cPanel account owner (normally mode 0600).
- The endpoint requires HTTPS as reported by the web server through `$_SERVER['HTTPS'] = on`. Do not weaken this check by trusting arbitrary forwarded headers.
- Optional environment overrides: `HOST_BRIDGE_TOKEN_FILE`, `HOST_BRIDGE_ROOT`.

## Verification

Call the endpoint with `Authorization: Bearer <token>`. Expected success is HTTP 200 and all five checks true. HTTP 401 means token/authentication failed; HTTP 400 means the server did not expose HTTPS to PHP; HTTP 503 means one or more required host paths are missing.

## Security boundary

This is not a shell, SSH, cPanel, deployment, or general file-management API. A later write-capable bridge requires a separate security review, strict path allowlisting, race-safe file handling, mandatory audit logging, and explicit authorization. Never commit or paste the production token into GitHub issues, workflow logs, or chat.
