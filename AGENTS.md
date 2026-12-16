# Calendari Agent Instructions

## Critical release incident: v4.8.1

The v4.8.1 WordPress release ZIP was built without an explicit top-level `calendari/` ZIP directory entry. Its file paths had the `calendari/` prefix, but the directory entry itself was missing. WordPress 7.1.5 installed the plugin beneath a generated directory instead of the canonical plugin path, so it could not find `calendari/calendari.php` and deactivated the plugin.

The separate flat ZIP made for the WordPress uploader also installed into a generated directory. Do not use a flattened package for this project.

v4.8.2 fixed the packaging by explicitly adding the `calendari/` directory entry. WordPress was restored with the wrapped package, and the active plugin was verified at `calendari/calendari.php`, version 4.8.2.

## Mandatory ZIP layout

The versioned release archive must have this structure:

```text
calendari/
  calendari.php
  includes/
  assets/
  CHANGELOG.md
  Calendari v<version>.nfo
```

Every archive entry must be under `calendari/`. The first ZIP entry must be the explicit directory entry `calendari/`.

### Required package creation procedure

1. Build the archive from the contents of the `Project/` directory.
2. Use `System.IO.Compression.ZipArchive` (or an equivalent ZIP writer that explicitly creates directory entries).
3. Create `calendari/` as the first entry, then explicit directory entries such as `calendari/assets/`, `calendari/assets/css/`, `calendari/assets/js/`, and `calendari/includes/`.
4. Add every project file using a forward-slash path prefixed with `calendari/`.
5. Do **not** create the updater release ZIP with `Compress-Archive -Path <plugin-folder>`; that produced an archive without the required explicit root directory entry.
6. Use this same wrapped package for the WordPress uploader. Do **not** flatten its contents into the ZIP root.

### Mandatory archive validation before publishing or uploading

Inspect the archive entry list (for example, with `tar -tf`) and confirm:

- The first entry is exactly `calendari/`.
- `calendari/calendari.php` exists.
- `calendari/assets/` and `calendari/includes/` exist.
- No `calendari/calendari/calendari.php` nested path exists.
- There is no root-level `calendari.php` outside the `calendari/` directory.

Do not publish or upload if any check fails. A successful ZIP creation command is not proof that WordPress will install the plugin at the correct path.

## WordPress deployment and verification

- Follow `../DEPLOYMENT.md` for authentication and the WordPress upload form, but this file's wrapped ZIP layout overrides any instruction there to flatten the archive.
- Never put the deployment password into source code, a script, command output, or another file.
- Never use desktop or mouse-control tools unless the user explicitly authorizes them.
- Before reporting deployment complete, verify in WordPress that the active plugin path is exactly `calendari/calendari.php`, the displayed version matches the release, and only one Calendari copy is active.
- If an update fails, inspect the installed plugin path and the WordPress upgrader result before guessing. Do not infer a successful deployment from a release upload alone.
- The updater must only attempt to restore activation after a successful upgrade and when `WP_PLUGIN_DIR . '/' . $plugin_basename` is an existing file.
- Refresh WordPress's update check after publishing, but do not install an update unless the user has authorized that installation.

## Known residual from the incident

After v4.8.2 was installed and activated at the canonical path, WordPress still displayed an inactive v4.8.1 entry even though its delete action reported success. Treat such an entry as an orphan until its actual files and active status are verified. Never activate it or claim it was removed based only on the delete response.

## Italian changelog for the plugin details window

`CHANGELOG-IT.md` feeds the "View details" changelog tab (see `Calendari_Updater::provide_plugin_information`). Every release must add an Italian entry at the top, using the same format as the existing entries, in addition to the English `CHANGELOG.md` entry.

## Project context file

`opencode.json` loads `../PROJECT-CONTEXT.md` as instructions in every session, including after compaction; never delete it, and never ship it in the release ZIP (exclude it together with `AGENTS.md`). Read `../PROJECT-CONTEXT.md` at the start of a session and after any context compaction if it is not already in context. It describes the plugin, the language rules (Italian GUI and changelog) and the mandatory release routine.
