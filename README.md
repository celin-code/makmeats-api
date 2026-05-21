# MAKMEATS - SISTEMA DE CONTROL DE PEDIDOS Y DESPACHOS

## DESCRIPCIÓN

MAKMEATS ES UNA APLICACIÓN INTERNA DESARROLLADA PARA ADMINISTRAR OPERACIONES LOGÍSTICAS DE DISTRIBUCIÓN DE PRODUCTOS COMO CARNES, MARISCOS Y OTROS PRODUCTOS.

EL SISTEMA PERMITE CONTROLAR EL FLUJO COMPLETO DESDE LA CREACIÓN DE PRODUCTOS HASTA LA FINALIZACIÓN DE UN DESPACHO.

FUNCIONALIDADES PRINCIPALES:

- GESTIÓN DE PRODUCTOS
- GESTIÓN DE CLIENTES
- GESTIÓN DE PEDIDOS
- GESTIÓN DE DESPACHOS
- PROGRAMACIÓN DE RUTAS
- CONTROL DE ENTREGAS
- DASHBOARD OPERATIVO

---

# STACK TECNOLÓGICO

## BACKEND

- Laravel 13
- PHP 8+
- MySQL
- REST API
- Eloquent ORM
- Form Requests

## FRONTEND

- React 19
- Vite
- TailwindCSS
- Axios
- React Router DOM
- React Hot Toast

---

# FUNCIONALIDADES IMPLEMENTADAS

## PRODUCTOS

- Crear productos
- Editar productos
- Activar / desactivar productos
- Listar productos
- Manejo de stock
- Manejo de bodegas
- Manejo de categorías
- Código de producto

### CAMPOS

- Código
- Nombre
- Categoría
- Precio
- Unidad
- Stock
- Estado
- Bodega

### CATEGORÍAS

- RES CA
- MARISCOS
- RES USA
- POLLO USA
- CERDO
- PAPAS
- AVES
- EMBUTIDOS
- SALSAS Y ADEREZOS
- PANADERÍA
- OTROS

### UNIDADES

- LB
- KG
- UNIDAD
- CAJA

---

## CLIENTES

- Crear clientes
- Editar clientes
- Listar clientes

### CAMPOS

- Nombre o razón social
- Identificación fiscal
- Teléfono
- Email
- Dirección
- Ciudad
- Latitud
- Longitud

---

## PEDIDOS

- Crear pedidos
- Ver detalle de pedido
- Cambiar estado del pedido
- Filtrar pedidos por estado
- Filtrar pedidos por fechas
- Validar stock disponible
- Calcular total automáticamente

### ESTADOS DE PEDIDO

- pendiente
- preparado
- asignado_a_despacho
- en_ruta
- entregado
- cancelado

---

## DESPACHOS

- Crear despachos
- Asignar pedidos
- Ver detalle de despacho
- Cambiar estado del despacho

### CAMPOS

- Código despacho
- Fecha
- Vehículo
- Conductor
- Pedidos
- Estado

### ESTADOS DE DESPACHO

- programado
- en_preparacion
- en_ruta
- finalizado
- cancelado

---

## RUTAS DE ENTREGA

- Crear rutas
- Orden manual de entregas
- Cambiar estado de entregas
- Ver estado general de la ruta
- Imprimir hoja de ruta para conductor

### ESTADOS DE ENTREGA

- pendiente
- entregado
- no_entregado

### IMPRESIÓN DE RUTA

LA HOJA DE RUTA INCLUYE:

- Despacho
- Fecha
- Vehículo
- Conductor
- Cliente
- Dirección
- Teléfono
- Orden de entrega
- Espacios para firmas

---

## DASHBOARD

MÉTRICAS IMPLEMENTADAS:

- Pedidos pendientes
- Despachos programados
- Despachos en ruta
- Pedidos entregados

---

# FLUJO PRINCIPAL DEL SISTEMA

```txt
PRODUCTO
→ CLIENTE
→ PEDIDO
→ DESPACHO
→ RUTA
→ ENTREGA
→ FINALIZADO
```

---

# DECISIONES TÉCNICAS

## CONTROL DE STOCK

SE DECIDIÓ DESCONTAR EL STOCK AL MOMENTO DE CREAR EL PEDIDO.

ESTA DECISIÓN SE TOMÓ PARA:

- EVITAR SOBREVENTA
- SIMPLIFICAR LA LÓGICA
- GARANTIZAR CONSISTENCIA

---

## AUTENTICACIÓN Y ROLES

NO SE IMPLEMENTÓ AUTENTICACIÓN NI ROLES PARA PRIORIZAR:

- ESTABILIDAD DEL SISTEMA
- FINALIZACIÓN DEL FLUJO OPERATIVO
- ENTREGA FUNCIONAL COMPLETA

ESTAS FUNCIONALIDADES FUERON DOCUMENTADAS COMO MEJORAS FUTURAS.

---

# VALIDACIONES IMPLEMENTADAS

- NOMBRE OBLIGATORIO
- PRECIO MAYOR A 0
- STOCK NO NEGATIVO
- EMAIL VÁLIDO
- DIRECCIÓN OBLIGATORIA
- IDENTIFICACIÓN FISCAL ÚNICA
- VALIDACIÓN DE STOCK DISPONIBLE
- VALIDACIÓN DE ESTADOS
- VALIDACIÓN DE IDS EXISTENTES
- VALIDACIÓN DE PEDIDOS DUPLICADOS EN DESPACHOS

---

# INSTALACIÓN BACKEND

## 1. CLONAR REPOSITORIO

```bash
git clone URL_DEL_BACKEND
```

---

## 2. ENTRAR AL PROYECTO

```bash
cd makmeats-api
```

---

## 3. INSTALAR DEPENDENCIAS

```bash
composer install
```

---

## 4. CONFIGURAR VARIABLES DE ENTORNO

COPIAR:

```bash
cp .env.example .env
```

EL PROYECTO INCLUYE UN ARCHIVO:

```txt
.env.example
```

UTILIZARLO COMO BASE PARA CREAR:

```txt
.env
```

---

## 5. CONFIGURAR BASE DE DATOS

CREAR UNA BASE DE DATOS MYSQL LLAMADA:

```txt
makmeats
```

CONFIGURAR LAS CREDENCIALES EN EL ARCHIVO:

```txt
.env
```

---

## 6. GENERAR APP KEY

```bash
php artisan key:generate
```

---

## 7. EJECUTAR MIGRACIONES Y SEEDERS

```bash
php artisan migrate:fresh --seed
```

---

## 8. LEVANTAR BACKEND

```bash
php artisan serve
```

BACKEND DISPONIBLE EN:

```txt
http://127.0.0.1:8000
```

---

# INSTALACIÓN FRONTEND

## 1. CLONAR REPOSITORIO

```bash
git clone URL_DEL_FRONTEND
```

---

## 2. ENTRAR AL PROYECTO

```bash
cd makmeats-frontend
```

---

## 3. INSTALAR DEPENDENCIAS

```bash
npm install
```

---

## 4. EJECUTAR FRONTEND

```bash
npm run dev
```

FRONTEND DISPONIBLE EN:

```txt
http://localhost:5173
```

---

# RUTAS API PRINCIPALES

## PRODUCTS

```txt
GET /api/products
POST /api/products
GET /api/products/{id}
PUT /api/products/{id}
DELETE /api/products/{id}
```

---

## CUSTOMERS

```txt
GET /api/customers
POST /api/customers
GET /api/customers/{id}
PUT /api/customers/{id}
DELETE /api/customers/{id}
```

---

## ORDERS

```txt
GET /api/orders
POST /api/orders
GET /api/orders/{id}
PUT /api/orders/{id}/status
```

---

## DISPATCHES

```txt
GET /api/dispatches
POST /api/dispatches
GET /api/dispatches/{id}
POST /api/dispatches/{id}/orders
PUT /api/dispatches/{id}/status
```

---

## ROUTES

```txt
GET /api/dispatches/{id}/route
POST /api/dispatches/{id}/route
PUT /api/routes/{routeId}/stops/{stopId}
```

---

# ESTRUCTURA DEL PROYECTO

## BACKEND

```txt
app/
├── Http/
├── Models/
├── Requests/
├── Controllers/
```

---

## FRONTEND

```txt
src/
├── api/
├── layouts/
├── pages/
├── components/
```

---

# MEJORAS FUTURAS

- AUTENTICACIÓN
- LARAVEL SANCTUM
- ROLES
- EXPORTAR PDF/CSV
- MAPAS
- REPORTES
- PAGINACIÓN
- DASHBOARD AVANZADO
- DRAG AND DROP PARA RUTAS
- FIRMA DIGITAL
- VISTA MÓVIL PARA CONDUCTORES

---

# DESARROLLADOR

DESARROLLADO COMO PRUEBA TÉCNICA FULL STACK PARA MAKMEATS POR CELIN.