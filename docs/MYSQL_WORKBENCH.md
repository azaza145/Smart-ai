# MySQL Workbench – connection config

Use these settings to connect to the **SmartRecruit** database when MySQL runs in Docker (e.g. `docker compose up`).

## Connection parameters

| Setting    | Value                |
|-----------|----------------------|
| **Host**  | `127.0.0.1` or `localhost` |
| **Port**  | **3307**             |
| **Database** | `smartrecruit`   |
| **User**  | `smartrecruit`      |
| **Password** | `smartrecruit_secret` |

Port **3307** is used because Docker maps host `3307` → container `3306`. Do **not** use port 3306 in Workbench when connecting to the host.

## Optional: root connection

| Setting    | Value                |
|-----------|----------------------|
| **User**  | `root`               |
| **Password** | `root_secret`     |

Same host, port **3307**, database `smartrecruit`.

## Why tables are empty (0 rows)

The schema creates tables but does **not** insert users. To see data:

1. **Create the admin user** (so `users` has at least one row):

   ```bash
   docker compose exec php php /var/www/html/scripts/seed_admin.php
   ```

   Then log in in the app with: **admin@smartrecruit.local** / **Admin123!**

2. Or **register** a new user in the app (login page → Register).

3. Create jobs (as admin/recruiter) and add candidates (register as candidate or use admin CSV import) to see data in `jobs`, `candidates`, `applications`, etc.

After running the seed, run `SELECT * FROM smartrecruit.users;` again in Workbench to see the admin row.
