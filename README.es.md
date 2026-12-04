# Consulta de Pagos MEF

🇬🇧 [Read in English](README.md)

Aplicación Laravel para consultar tus pagos del Ministerio de Economía y Finanzas (MEF) de Paraguay con tu CI y código IC.

## Puesta en marcha

Solo necesitas Docker con Compose:

```bash
git clone <url-del-repo>
cd mef-consulta
docker compose up -d
```

La primera vez tarda unos minutos: construye la imagen, instala las dependencias, genera la `APP_KEY`, crea la base de datos y ejecuta las migraciones. Puedes seguir el avance con `docker compose logs -f app`.

Cuando el log diga `Server running`, abre http://localhost:8089 y crea una cuenta desde **Crear cuenta**.

| Servicio | Descripción | Puerto en tu máquina |
|----------|-------------|----------------------|
| `app`    | Laravel (PHP 8.4, `artisan serve`) | 8089 |
| `pgsql`  | PostgreSQL 15 con volumen persistente | 5437 |

### Configuración opcional

Todo funciona sin tocar nada. Si necesitas cambiar algo, copia `.env.example` a `.env` antes del primer arranque:

- `FORWARD_APP_PORT` / `FORWARD_DB_PORT`: puertos publicados si el 8089 o el 5437 están ocupados.
- `DB_PASSWORD`: contraseña de la base (por defecto `secret`, solo para desarrollo).
- `WWWUSER` / `WWWGROUP`: si tu usuario de Linux no es UID/GID 1000 (`id -u && id -g`).

### Comandos útiles

```bash
docker compose exec app php artisan migrate   # migraciones
docker compose exec app php artisan tinker    # consola
docker compose logs -f app                    # logs
docker compose down                           # detener (conserva los datos)
docker compose down -v                        # detener y borrar la base
```

## Cómo funciona

1. Ingresa y elige año y mes.
2. Escribe el código de la imagen del captcha del MEF (siempre se ingresa a mano).
3. La app consulta al MEF con tu CI y código IC y muestra los resultados con el total.

## Autor

Miguel Villalba — [mike.mavc27@gmail.com](mailto:mike.mavc27@gmail.com)

## Licencia

Construido sobre [Laravel](https://laravel.com), software de código abierto bajo la [licencia MIT](https://opensource.org/licenses/MIT).
