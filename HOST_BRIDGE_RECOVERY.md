# Host Bridge recovery handoff

Target branch: `release/cpanel-final-20260921`.

This stage restores only a low-risk authenticated health endpoint. It does not restore the historical arbitrary file API.

## Required host-side installation

1. Copy `host_bridge/` to the domain document root as `/host_bridge/`.
2. Create `/home/zomorodm/.host_bridge_token` outside the document root; set owner to the cPanel account and mode 0600.
3. Ensure HTTPS is active and PHP receives `HTTPS=on`.
4. Request `https://zomorodmelal.ir/host_bridge/health.php` with the Bearer token from a secure client.
5. Confirm HTTP 200 and all five boolean checks true.

No production token is generated or stored by this repository. GitHub source changes alone do not install the endpoint on cPanel.

## Next stage

Only after live health verification, design a narrowly scoped deployment mechanism. Do not re-enable the historical `write_file`, `create_file`, or `delete_file` operations as-is.
