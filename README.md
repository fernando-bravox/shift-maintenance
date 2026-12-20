# Shift · Maintenance orders

**PHP · JavaScript · HTML · CSS · Firebase Realtime Database emulator**

Create, update and remove open work orders. Starting a job preserves the diagnosis and locks the original task. Closing a job adds its resolution to the asset history.

[Open application ↗](https://fernando-bravox.github.io/fernando-bravox/shift.html) · [Portfolio](https://fernando-bravox.github.io/fernando-bravox/)

![Shift application](preview.jpg)

## Workflow

Track repairs across stages, filter by asset or priority, print and export the visible work orders. The interface starts in English. Choose ES for Spanish or EN to switch back. The browser remembers your selection.

Download [index.html](https://github.com/fernando-bravox/shift-maintenance/raw/refs/heads/main/index.html) and open it locally in a desktop browser. The standalone application saves changes in browser storage and uses fictional data. The API edition runs separately.

## Server edition

Use PHP 8.2+ with HTTP streams, Java and Firebase CLI. Start the local emulator with `firebase emulators:start --only database --project demo-workshop`. Updates validate the workflow stage and use If-Match with the Firebase ETag to detect competing writes. Only the local emulator is supported.

Run `php -S 127.0.0.1:8181 -t public` and open http://127.0.0.1:8181. In another terminal run `python3 test.py` to seed fictional data and test the API against a disposable database. Refresh the page to load the records.

GET /api.php lists records. POST /api.php accepts application/json. See [test requests](test.py). Use `python3 build.py` to regenerate the offline application. Keep the service local until HTTPS and a reverse proxy are configured.

## Accounts and local data

Install PHP 8.2+ with PDO SQLite. Run the server with `-t public` and open `account.php` to register. Sessions and password hashes persist locally; each account has isolated operational records. Account profiles, recent activity and logout are available from the workspace. No cloud database subscription is required. `data/` contains runtime SQLite data and PHP sessions and is excluded from Git; the schema is in `database/accounts.sql`. Set `APP_DATA_DIR` to your private persistent directory. Configure HTTPS, `COOKIE_SECURE=true` and `APP_ORIGIN` before public deployment. Use `firebase emulators:start --only database --project demo-workshop --import=./data/firebase --export-on-exit=./data/firebase` after an initial snapshot exists; for first run omit `--import`.
No password reset/email delivery is configured. Use `python3 test.py` on a disposable instance to test registration and the workflow.
