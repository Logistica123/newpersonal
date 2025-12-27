# personal

## Puesta en producción con base vacía

- La base se crea con solo las tablas; no se cargan personas, clientes ni reclamos de ejemplo.
- Para crear el usuario admin inicial durante `migrate --seed`, define variables en `.env` del backend:
  - `ADMIN_EMAIL` y `ADMIN_PASSWORD` (obligatorias para crear el usuario)
  - `ADMIN_NAME` (opcional, por defecto "Administrador")
  - `ADMIN_ROLE` (opcional, por defecto "admin")
- Si no defines `ADMIN_EMAIL`/`ADMIN_PASSWORD`, el seeder no crea ningún usuario; tendrás que crearlo manualmente luego.
- Comandos sugeridos desde `personal/back`:

```bash
cp .env.example .env   # ajusta DB_*, APP_KEY, ADMIN_*
php artisan migrate --seed
```
# newpersonal
