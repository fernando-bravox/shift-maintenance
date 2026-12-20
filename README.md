# Shift · Maintenance orders

**PHP · JavaScript · HTML · CSS · Firebase Realtime Database emulator**

Create, update and remove open work orders. Starting a job preserves the diagnosis and locks the original task. Closing a job adds its resolution to the asset history.

[Open application ↗](https://fernando-bravox.github.io/fernando-bravox/shift.html) · [Portfolio](https://fernando-bravox.github.io/fernando-bravox/)

![Shift application](preview.jpg)

## Workspace navigation

**Overview** · Work orders · Asset history · Parts inventory · Service plan · Maintenance report

**Resumen** · Órdenes · Historial de equipos · Repuestos · Preventivos · Mantenimiento

Open a report row to schedule a follow-up. Search and filter the report before exporting CSV. The calendar and parts inventory records are saved with the active account and workspace. Guest changes last only for the current visit.

Entra desde el portafolio o usa el servidor SQLite para ver las seis secciones. El archivo HTML sin sesión mantiene la vista principal.

## Run Shift with accounts and SQLite

[Download this repository as a ZIP](https://github.com/fernando-bravox/shift-maintenance/archive/refs/heads/main.zip). Extract it, open a terminal at the repository root and use Node.js 24. This edition uses built-in Node modules and the bundled browser client.

```sh
node platform/server.mjs
```

Open http://127.0.0.1:4107 and create an account. Choose a username with 3–32 letters, numbers, periods, underscores or hyphens and a unique password of 12–128 characters. Use sample data. Each account gets an isolated workspace, JSON export, password changes and up to five earlier versions. Signing out or changing your password ends the previous session. There is no email recovery.

- [Database schema](platform/schema.sql) runs on startup. SQLite stores users, expiring sessions, workspace documents and snapshots in `platform/data/shift.sqlite`. The database and backups are ignored by Git. Keep the entire data directory private and persistent across upgrades.
- `node platform/check.mjs` runs an isolated account and recovery test. `node platform/backup.mjs` creates a private database copy in the data directory. Stop the server and preserve the current data folder before restoring a backup into a fresh folder as `shift.sqlite`.
- The default server listens on loopback. For your own host configure `DATA_DIR`, `HOST`, `PORT` and `PUBLIC_ORIGIN` (the exact browser origin without a trailing slash). Use HTTPS behind a reverse proxy that preserves the Host header. Set `REGISTRATION=closed` to disable new registrations.
- This personal edition saves client-managed records as versioned JSON. It does not authorize real transactions, verify business data independently or share records between users. Keep it separate from the original stack below.

**En español** · Descarga y descomprime el ZIP completo. Con Node.js 24, ejecuta `node platform/server.mjs` en la carpeta principal y abre http://127.0.0.1:4107. El servidor crea la base de datos automáticamente. Para conservar tus cuentas y registros al actualizar, guarda la carpeta `platform/data` en privado.

The portfolio link offers device-only accounts and a temporary guest session. Clearing site storage removes local accounts. The downloadable SQLite edition has separate accounts. Opening the standalone HTML directly skips the account portal.


## Workflow

Track repairs across stages, filter by asset or priority, print and export the visible work orders. The interface starts in English. Choose ES for Spanish or EN to switch back. The browser remembers your selection.

Download [index.html](https://github.com/fernando-bravox/shift-maintenance/raw/refs/heads/main/index.html) and open it locally in a desktop browser. The standalone application saves changes in browser storage and uses fictional data. The API edition runs separately.

## Original API edition

Use PHP 8.2+ with HTTP streams, Java and Firebase CLI. Start the local emulator with `firebase emulators:start --only database --project demo-workshop`. Updates validate the workflow stage and use If-Match with the Firebase ETag to detect competing writes. Only the local emulator is supported.

Run `php -S 127.0.0.1:8181 -t public` and open http://127.0.0.1:8181. In another terminal run `python3 test.py` to seed fictional data and test the API against a disposable database. Refresh the page to load the records.

GET /api.php lists records. POST /api.php accepts application/json. See [test requests](test.py). Use `python3 build.py` to regenerate the offline application. Keep the unauthenticated service on localhost.
