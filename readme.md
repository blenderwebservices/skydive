# Skydive Cuautla - Sistema de Gestión de Reservaciones

## 📋 Descripción

Sistema web desarrollado en Laravel 6 LTS para la administración integral de saltos en paracaídas de la empresa **Skydive Cuautla**. La aplicación permite gestionar reservaciones, pagos, clientes, zonas de salto, horarios y todo el flujo operativo de un centro de paracaidismo.

## 🚀 Características Principales

### Gestión de Reservaciones (Bookings)
- **Reservaciones en línea**: Sistema completo de reservación web con múltiples pasos
- **Calendario de disponibilidad**: Visualización de horarios disponibles por zona de salto
- **Códigos de reservación**: Generación automática de códigos únicos
- **Estados de reservación**: Confirmadas, pendientes, completadas
- **Gestión de grupos**: Soporte para reservaciones individuales y grupales
- **Web Check-in**: Sistema de confirmación en línea para clientes

### Sistema de Pagos
- **Múltiples métodos de pago**:
  - PayPal (Checkout SDK)
  - Mercado Pago (DX-PHP SDK)
  - OpenPay (tarjetas y OXXO)
- **Depósitos y pagos completos**: Gestión de anticipos y saldos
- **Conciliación de pagos**: Panel administrativo para verificar transacciones
- **Webhooks**: Integración automática con pasarelas de pago
- **Recibos digitales**: Generación de comprobantes en PDF
- **Meses sin intereses (MSI)**: Soporte para pagos a plazos

### Gestión de Clientes
- **Base de datos de clientes**: Registro completo con datos de contacto
- **Historial de saltos**: Seguimiento de todos los saltos realizados
- **Clientes frecuentes**: Sistema especial para paracaidistas experimentados
- **Segundo salto**: Gestión de clientes que regresan

### Zonas de Salto (Dropzones)
- **Múltiples ubicaciones**: Soporte para diferentes zonas de salto
- **Horarios personalizados**: Configuración de disponibilidad por día y hora
- **Capacidad por horario**: Control de cupos disponibles
- **Excepciones**: Gestión de días/horarios no disponibles

### Tipos de Salto (Jumps)
- **Salto Tándem**: Para principiantes con instructor
- **Diferentes altitudes**: Configuración de altura de salto
- **Precios personalizados**: Por tipo de salto y zona
- **Multimedia**: Opciones de foto y video

### Sistema de Referidos
- **Programa de invitaciones**: Los clientes pueden referir amigos
- **Descuentos por referido**: Sistema de incentivos
- **Tracking de referidos**: Seguimiento de conversiones

### Promociones y Ofertas
- **Códigos promocionales**: Descuentos especiales
- **Ofertas por temporada**: Activación/desactivación de promociones
- **Presupuestos especiales**: Para grupos corporativos

### Panel Administrativo
- **Dashboard principal**: Métricas y estadísticas en tiempo real
- **Vista por semana/mes**: Calendario de reservaciones
- **Vista por día/hora**: Detalle de ocupación
- **Búsqueda avanzada**: Por código, nombre, fecha
- **Reportes**: Generación de PDFs y CSVs
- **Envío de recordatorios**: Email y SMS automáticos
- **Sistema de roles**: Administradores, vendedores, agencias, partners

### API REST
- **Endpoints públicos**: Consulta de disponibilidad
- **Integración móvil**: API para aplicaciones móviles
- **Notificaciones push**: Integración con OneSignal
- **Consulta de reservaciones**: Por código de reserva

## 🛠️ Stack Tecnológico

### Backend
- **Framework**: Laravel 6 LTS
- **PHP**: 7.2.5+ (recomendado 7.4)
- **Base de datos**: MySQL 5.7+
- **Autenticación**: Cartalyst Sentinel 2.0

### Paquetes Principales
- **mcamara/laravel-localization**: Soporte multiidioma
- **laravelcollective/html**: Helpers para formularios
- **intervention/image**: Procesamiento de imágenes
- **barryvdh/laravel-dompdf**: Generación de PDFs
- **fruitcake/laravel-cors**: Soporte CORS nativo
- **lcobucci/jwt**: Tokens JWT para API
- **giggsey/libphonenumber-for-php**: Validación de teléfonos

### Pasarelas de Pago
- **paypal/paypal-checkout-sdk**: PayPal Checkout SDK
- **mercadopago/dx-php**: Mercado Pago DX
- **openpay/sdk**: OpenPay

### Frontend
- **Laravel Blade**: Motor de plantillas

## 📦 Instalación

### Requisitos Previos
- PHP >= 7.2.5 (recomendado 7.4)
- MySQL 5.7+ o MariaDB 10.2+
- Composer 2.x
- Node.js y NPM (para assets)
- Extensiones PHP requeridas:
  - OpenSSL
  - PDO
  - Mbstring
  - Tokenizer
  - XML
  - Ctype
  - JSON
  - BCMath
  - GD o Imagick

### Pasos de Instalación

1. **Clonar el repositorio**
```bash
git clone <repository-url>
cd skydive
```

2. **Instalar dependencias de PHP**
```bash
composer install
```

3. **Configurar variables de entorno**
```bash
cp .env.example .env
```

Editar `.env` con tus configuraciones:
```env
APP_NAME="Skydive Cuautla"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=skydive
DB_USERNAME=root
DB_PASSWORD=

# Configuración de correo
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=
MAIL_PASSWORD=
```

4. **Generar clave de aplicación**
```bash
php artisan key:generate
```

5. **Ejecutar migraciones**
```bash
php artisan migrate
```

6. **Ejecutar seeders (opcional)**
```bash
php artisan db:seed
```

7. **Compilar assets**
```bash
npm install
npm run dev
```

8. **Iniciar servidor de desarrollo**
```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`

## 📁 Estructura del Proyecto

```
skydive/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Controladores del panel admin
│   │   │   │   ├── Bookings.php
│   │   │   │   ├── OnlineBooking.php
│   │   │   │   ├── Payments.php
│   │   │   │   ├── ReferralsController.php
│   │   │   │   └── ...
│   │   │   └── Admin.php
│   │   └── routes.php          # Definición de rutas
│   ├── Models/
│   │   ├── Booking.php         # Modelo de reservaciones
│   │   ├── Customer.php        # Modelo de clientes
│   │   ├── Dropzone.php        # Modelo de zonas de salto
│   │   ├── Jump.php            # Modelo de tipos de salto
│   │   ├── Payment.php         # Modelo de pagos
│   │   ├── Promotion.php       # Modelo de promociones
│   │   └── ...
├── database/
│   ├── migrations/             # Migraciones de base de datos
│   └── seeds/                  # Datos iniciales
├── resources/
│   ├── views/
│   │   ├── pages/              # Vistas públicas
│   │   ├── layouts/            # Plantillas base
│   │   ├── mail/               # Templates de correo
│   │   └── pdf/                # Templates para PDFs
│   └── lang/                   # Archivos de traducción
├── public/                     # Assets públicos
└── config/                     # Archivos de configuración
```

## 🗄️ Modelos Principales

### Booking (Reservación)
- Gestiona las reservaciones de saltos
- Relaciones: Dropzone, Customer, Payment, Jump, Promotion
- Métodos clave: cálculo de totales, depósitos, pagos

### Customer (Cliente)
- Información de clientes
- Relación many-to-many con Booking
- Datos: nombre, email, teléfono, identificación

### Dropzone (Zona de Salto)
- Ubicaciones donde se realizan saltos
- Relaciones: Schedule, Jump, Booking, Offer
- Métodos: disponibilidad, capacidad, excepciones

### Jump (Tipo de Salto)
- Diferentes tipos de saltos ofrecidos
- Configuración de precios y depósitos
- Altitudes y características

### Payment (Pago)
- Registro de transacciones
- Múltiples métodos de pago
- Estados: verificado, conciliado

## 🔐 Sistema de Autenticación

El sistema utiliza **Cartalyst Sentinel** para autenticación y autorización:

- **Roles**: Admin, Vendedor, Agencia, Partner
- **Permisos**: Granulares por funcionalidad
- **Sesiones**: Gestión segura de sesiones de usuario

## 🌐 Rutas Principales

### Rutas Públicas
- `/` - Selección de zona de salto
- `/{dropzone}/salto` - Selección de tipo de salto
- `/{dropzone}/fecha` - Selección de fecha
- `/{dropzone}/pago` - Proceso de pago
- `/mi-reserva` - Consulta de reservación

### Rutas Administrativas (requieren autenticación)
- `/admin` - Dashboard principal
- `/admin/bookings` - Gestión de reservaciones
- `/admin/customers` - Gestión de clientes
- `/admin/dropzones` - Gestión de zonas
- `/admin/payments` - Panel de pagos
- `/admin/users` - Gestión de usuarios

### API REST
- `/api/v1/booking/{code}` - Consultar reservación
- `/api/v1/bookings/availability/{dropzone}/{date}` - Disponibilidad
- `/api/v1/metrics` - Métricas generales

## 📧 Sistema de Notificaciones

- **Emails automáticos**: Confirmación, recordatorios, cambios
- **SMS**: Recordatorios de salto
- **Push notifications**: Integración con OneSignal
- **Templates personalizados**: Por tipo de salto

## 💳 Integración de Pagos

### PayPal
- Pagos directos
- Procesamiento de depósitos y saldos

### Mercado Pago
- Tarjetas de crédito/débito
- OXXO
- Webhooks para confirmación automática

### OpenPay
- Tarjetas con MSI
- OXXO
- Generación de recibos

## 📊 Reportes y Estadísticas

- **Dashboard de métricas**: Ventas, ocupación, conversión
- **Reportes por vendedor**: Comisiones y desempeño
- **Reportes por fecha**: Ocupación diaria/semanal/mensual
- **Exportación**: PDF y CSV
- **Consolidación de saltos**: Vista general de operaciones

## 🔧 Comandos Artisan Útiles

```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Optimizar aplicación
php artisan optimize

# Ver rutas
php artisan route:list

# Ver logs
php artisan log-viewer::publish
```

## 🧪 Testing

```bash
# Ejecutar tests
vendor/bin/phpunit

# Linting de código
composer lint

# Corrección automática de estilo
composer lint-fix
```

## 🌍 Multiidioma

La aplicación soporta múltiples idiomas usando `mcamara/laravel-localization`:
- Español (por defecto)
- Inglés

## 📝 Logs

Los logs se almacenan en `storage/logs/` y pueden visualizarse en:
```
/admin/logs
```

## 🔒 Seguridad

- **CSRF Protection**: Habilitado en todos los formularios
- **SQL Injection**: Protección mediante Eloquent ORM
- **XSS Protection**: Escapado automático en Blade
- **CORS**: Configurado para API
- **HTTPS**: Recomendado en producción

## 🚀 Despliegue en Producción

1. **Configurar `.env` para producción**
```env
APP_ENV=production
APP_DEBUG=false
```

2. **Optimizar aplicación**
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. **Configurar permisos**
```bash
chmod -R 775 storage bootstrap/cache
```

4. **Configurar servidor web** (Apache/Nginx)
- Document root: `/public`
- Habilitar mod_rewrite (Apache)

## 👥 Roles de Usuario

### Administrador
- Acceso completo al sistema
- Gestión de usuarios y permisos
- Configuración global

### Vendedor
- Crear y gestionar reservaciones
- Ver sus propias ventas
- Acceso limitado a reportes

### Agencia
- Crear reservaciones para clientes
- Dashboard personalizado
- Comisiones especiales

### Partner
- Similar a agencia
- Acceso a zonas específicas

## 📞 Soporte y Contacto

Para soporte técnico o consultas sobre el sistema, contactar al equipo de desarrollo.

## 📄 Licencia

Este proyecto es propiedad de Skydive Cuautla. Todos los derechos reservados.

---

**Versión**: Laravel 5.5  
**Última actualización**: 2026  
**Desarrollado para**: Skydive Cuautla
