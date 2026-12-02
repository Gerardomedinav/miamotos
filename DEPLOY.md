# Guía de Despliegue — Mia Motorepuestos (Coolify / VPS Docker)

## 1. Requisitos Previos
- Servidor VPS con **Docker** y **Docker Compose** (o instancia de **Coolify** conectada a `https://github.com/Gerardomedinav/miamotos`).
- Dominio con HTTPS apuntando al servidor (Coolify gestiona Let's Encrypt automáticamente).

---

## 2. Variables de Entorno Obligatorias (`.env`)
Configurá estas variables en Coolify o en el `.env` del servidor antes de levantar los contenedores:

```env
APP_NAME="Mia Motorepuestos"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tu-dominio.com
APP_KEY=base64:GENERA_CON_php_artisan_key_generate

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=miamotos
DB_USERNAME=miamotos
DB_PASSWORD=CAMBIA_ESTA_CLAVE_SEGURA

STORE_TAX_ENABLED=true
STORE_TAX_RATE=0.21
STORE_TAX_LABEL="IVA (21%)"

# Seguridad API v1 & WhatsApp (n8n + YCloud)
MIA_API_KEY=GENERA_TOKEN_SEGURO_DE_64_CHARS
YCLOUD_API_KEY=TU_API_KEY_DE_YCLOUD
YCLOUD_WEBHOOK_SECRET=TU_SECRETO_WEBHOOK_YCLOUD
```

---

## 3. Despliegue Rápido en VPS con Docker Compose
```bash
git clone https://github.com/Gerardomedinav/miamotos.git
cd miamotos
cp .env.example .env
# Edita .env con tus credenciales reales
docker compose up -d --build
```
El script `docker/entrypoint.sh` ejecuta automáticamente `storage:link`, `migrate --force` y las cachés de configuración/rutas/vistas.

### Cargar catálogo inicial y crear usuario Administrador
```bash
docker compose exec app php artisan db:seed --class=CatalogSeeder --force
docker compose exec app php artisan tinker --execute="App\Models\User::create(['name'=>'Admin Mia','email'=>'admin@miamotos.com','password'=>'CAMBIA_CONTRASEÑA','role'=>'admin']);"
```

---

## 4. Despliegue en Coolify
1. En Coolify: **New Resource → Public/Private Repository** → `https://github.com/Gerardomedinav/miamotos` (rama `main`).
2. **Build Pack:** `Docker Compose` (o `Dockerfile` si usás base de datos gestionada en Coolify).
3. Cargá las variables de entorno de la sección 2 en **Environment Variables**.
4. Configurá el dominio con HTTPS y ejecutá **Deploy**.

---

## 5. Conexión con n8n + YCloud
1. Importá [n8n_workflow_blueprint.json](./n8n_workflow_blueprint.json) en tu instancia de **n8n**.
2. Configurá en n8n las variables: `MIA_BASE_URL=https://tu-dominio.com`, `MIA_API_KEY`, `YCLOUD_API_KEY`, `YCLOUD_WHATSAPP_NUMBER`.
3. En el panel de **YCloud**, apuntá el webhook entrante a tu URL de n8n (y opcionalmente a `https://tu-dominio.com/api/v1/webhooks/ycloud` con el header `X-Webhook-Token`).

---

## 6. Checklist Post-Despliegue
- [ ] `GET /up` responde `200 OK`.
- [ ] `GET /` carga estilos Tailwind/Vite, video `.webm` y destellos sin errores en consola.
- [ ] `GET /sitemap.xml` devuelve XML válido con los productos activos.
- [ ] `GET /admin/login` permite ingresar solo al usuario `role=admin`.
- [ ] `GET /api/v1/products/search?q=Wave` sin header devuelve `401`, y con `Authorization: Bearer <MIA_API_KEY>` devuelve `200`.
- [ ] Probar un pedido de prueba desde el carrito y verificar su folio único en `/admin/orders`.
