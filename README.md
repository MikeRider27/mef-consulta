# MEF Payments Lookup

🇪🇸 [Leer en español](README.es.md)

Laravel app to look up your payments from Paraguay's Ministry of Economy and Finance (MEF) using your CI (ID number) and IC code.

## Getting started

All you need is Docker with Compose:

```bash
git clone <repo-url>
cd mef-consulta
docker compose up -d
```

The first run takes a few minutes: it builds the image, installs dependencies, generates the `APP_KEY`, creates the database and runs the migrations. Follow progress with `docker compose logs -f app`.

When the log shows `Server running`, open http://localhost:8089 and create an account with **Crear cuenta** (Create account).

| Service | Description | Host port |
|---------|-------------|-----------|
| `app`   | Laravel (PHP 8.4, `artisan serve`) | 8089 |
| `pgsql` | PostgreSQL 15 with a persistent volume | 5437 |

### Optional configuration

Everything works out of the box. To change something, copy `.env.example` to `.env` before the first start:

- `FORWARD_APP_PORT` / `FORWARD_DB_PORT`: published ports, in case 8089 or 5437 are taken.
- `DB_PASSWORD`: database password (defaults to `secret`, development only).
- `WWWUSER` / `WWWGROUP`: set these if your Linux user is not UID/GID 1000 (`id -u && id -g`).

### Useful commands

```bash
docker compose exec app php artisan migrate   # run migrations
docker compose exec app php artisan tinker    # console
docker compose logs -f app                    # logs
docker compose down                           # stop (keeps data)
docker compose down -v                        # stop and delete the database
```

## How it works

1. Sign in, then choose a year and month.
2. Type the code shown in the MEF captcha image (always entered manually).
3. The app queries the MEF with your CI and IC code and shows the results with a total.

## Author

Miguel Villalba — [mike.mavc27@gmail.com](mailto:mike.mavc27@gmail.com)

## License

Built on [Laravel](https://laravel.com), which is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
