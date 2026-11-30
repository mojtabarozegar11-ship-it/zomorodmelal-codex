# Host Bridge recovery handoff

Status verified: 2026-11-30.

## Source status

- PR #23 was merged into `release/cpanel-final-20260921`.
- Merge commit: `7cb427de0380d2088947794aa6e1ee6d0ce0d229`.
- The new `host_bridge/health.php` endpoint is read-only by design.
- The endpoint has **not** been installed on cPanel.
- No production Bearer token has been created.
- No HTTP 200 response from `/host_bridge/health.php` has been verified.

## Current access path

The current cPanel account and live Passenger application were verified through the existing private-key-protected self-hosted relay in the separate `Saeit` repository. This path successfully performed read-only inspection and a guarded homepage content release.

Therefore, Host Bridge installation is not currently required to regain operational access. Do not install a second access mechanism merely to duplicate the working relay.

## Live application boundary

This repository's Django project is separate from the live Saeit application. Do not deploy this project over the existing Passenger root or database. The current production homepage is served from the existing live site; its content-only update was completed through the Saeit relay.

## Security rules

1. Keep `health.php` read-only and limited to the intended application root.
2. Generate any future token only on the host, outside the document root, with owner-only permissions.
3. Never commit tokens, private keys, passwords, or environment values.
4. Do not restore the historical arbitrary-file API or its `write_file`, `create_file`, or `delete_file` operations.
5. Do not claim Host Bridge is operational until it is installed and a live authenticated HTTP 200 response plus all five checks are verified.

## Next decision

First provision and review the isolated Passenger application architecture for this Codex project. Revisit Host Bridge only if the existing relay is retired or a narrowly scoped independent health endpoint becomes operationally necessary.
