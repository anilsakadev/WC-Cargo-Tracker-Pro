# WC Cargo Tracker Pro

Integración avanzada de seguimiento de envíos para WooCommerce con notificaciones SMS, soporte multilingüe y seguridad de nivel empresarial.

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue.svg)](https://wordpress.org/)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-8.0%2B-purple.svg)](https://woocommerce.com/)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4.svg)](https://php.net/)
[![Licencia](https://img.shields.io/badge/Licencia-GPLv2-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

**[English](README.md)** | **[Türkçe](README_TR.md)** | **[Deutsch](README_DE.md)** | **[Polski](README_PL.md)** | **[Русский](README_RU.md)**

---

## Características

### Seguimiento de Envíos
- **14+ Transportistas Preconfigurados** - Yurtiçi, Aras, MNG, PTT, Sürat, UPS, DHL, FedEx y más
- **Soporte para Transportistas Personalizados** - Añade transportistas personalizados ilimitados
- **Seguimiento con Un Clic** - Los clientes pueden rastrear sus paquetes directamente desde los correos de pedido
- **Meta Box de Pedido** - Entrada fácil del número de seguimiento en la pantalla de edición de pedidos
- **Cambio de Estado Automático** - Los pedidos cambian automáticamente a "Enviado" cuando se añade información de seguimiento

### Notificaciones SMS
- **3 Proveedores de SMS Soportados**
  - **NetGSM** - Pasarela SMS líder en Turquía
  - **Twilio** - Plataforma SMS global
  - **Verimor** - Proveedor SMS turco
- **Integración API Real** - Listo para producción, no implementaciones simuladas
- **Plantillas SMS Multilingües** - Plantillas separadas para cada idioma soportado
- **Modo de Prueba** - Registra SMS sin enviar (no se gastan créditos)
- **Detección Inteligente de Idioma** - Usa el idioma del pedido WPML/Polylang o la configuración del plugin

### Integración de Email
- **Hook de Email WooCommerce** - La información de seguimiento se añade automáticamente a los correos de pedido
- **Plantilla HTML Elegante** - Caja de seguimiento estilizada con información del transportista y botón de seguimiento
- **Soporte de Texto Plano** - Compatibilidad total con correos de texto plano
- **Vista Previa de Email** - Previsualiza la plantilla de email desde el panel de administración
- **Personalizable vía Filtros** - `wc_cargo_tracker_email_title` y `wc_cargo_tracker_email_button_text`

### Carga Masiva
- **Importación CSV** - Sube números de seguimiento para múltiples pedidos a la vez
- **Plantilla de Ejemplo** - Plantilla CSV descargable para formato correcto
- **Validación** - Validación estricta para IDs de pedido, claves de proveedor y números de seguimiento
- **Protección contra Inyección de Fórmulas** - Sanitización CSV contra ataques de fórmulas de hojas de cálculo
- **Reporte de Errores** - Mensajes de error detallados para cada fila fallida

### Soporte Multilingüe
- **6 Idiomas Incluidos**
  - English (en_US)
  - Türkçe (tr_TR)
  - Deutsch (de_DE)
  - Español (es_ES)
  - Polski (pl_PL)
  - Русский (ru_RU)
- **Compatible con WPML** - Detecta el idioma del pedido desde los metadatos de WPML
- **Compatible con Polylang** - Funciona con el locale de pedido de Polylang
- **Plantillas SMS por Idioma** - Diferentes plantillas de mensaje para cada idioma

### Características de Seguridad
- **Credenciales Encriptadas** - Credenciales API SMS almacenadas con encriptación AES-256-CBC
- **Limitación de Velocidad** - Previene spam de SMS
  - Máx. 3 SMS por teléfono por hora
  - Máx. 5 SMS por pedido por día
  - Máx. 100 SMS globalmente por hora
  - Mínimo 60 segundos entre SMS al mismo número
- **Protección SSRF** - Validación de URL para URLs de seguimiento de transportistas personalizados
- **Prevención XSS** - Manejo de nonce vía `wp_localize_script`
- **Protección CSRF** - Verificación de nonce de WordPress en todos los formularios
- **Sanitización de Entrada** - Todas las entradas de usuario correctamente sanitizadas y escapadas

### Panel de Administración
- **Widget de Estadísticas** - Estadísticas rápidas en el dashboard de WordPress
- **Registros del Sistema** - Ver todos los intentos de SMS con estado (éxito/fallido/limitado)
- **Estadísticas de Registros** - Tarjetas visuales mostrando tasas de éxito
- **Limpieza Automática de Registros** - Los registros mayores a 30 días se eliminan automáticamente
- **Interfaz con Pestañas** - Navegación limpia entre secciones de configuración

### Características Técnicas
- **Compatible con HPOS** - Soporte completo para WooCommerce High-Performance Order Storage
- **PHP 8.1+ Strict Types** - PHP moderno con declaraciones de tipo estrictas
- **Autoloading PSR-4** - Estructura de namespace limpia
- **Estándares de Codificación WordPress** - Sigue las mejores prácticas de desarrollo de WordPress
- **Arquitectura Extensible** - Patrón factory de proveedores para fácil extensión

---

## Requisitos

- WordPress 6.0 o superior
- WooCommerce 8.0 o superior
- PHP 8.1 o superior
- Extensión OpenSSL (para encriptación de credenciales)

---

## Instalación

1. Descarga el archivo zip del plugin
2. Ve a **WordPress Admin → Plugins → Añadir Nuevo → Subir Plugin**
3. Sube el archivo zip y haz clic en **Instalar Ahora**
4. Activa el plugin
5. Navega a **Cargo Tracker Pro** en el menú de administración

---

## Configuración

### Configuración SMS

1. Ve a **Cargo Tracker Pro → Configuración SMS**
2. Selecciona tu idioma de notificación
3. Habilita el Servicio SMS
4. Elige tu proveedor SMS (NetGSM, Twilio o Verimor)
5. Ingresa tus credenciales API:
   - **NetGSM**: Usuario, Contraseña, ID de Remitente
   - **Twilio**: Account SID, Auth Token, Número de Origen
   - **Verimor**: Usuario, Contraseña, ID de Remitente (máx. 11 caracteres)
6. Personaliza las plantillas SMS para cada idioma
7. Guarda la configuración

### Añadir Transportistas Personalizados

1. Ve a **Cargo Tracker Pro → Transportistas**
2. Ingresa el nombre del proveedor
3. Ingresa la URL de seguimiento con el marcador `{tracking_number}`
   - Ejemplo: `https://transportista.com/rastrear?id={tracking_number}`
4. Haz clic en **Añadir**

### Carga Masiva

1. Ve a **Cargo Tracker Pro → Carga Masiva**
2. Descarga la plantilla CSV de ejemplo
3. Completa: `order_id, tracking_number, provider_key`
4. Sube y procesa

---

## Variables de Plantilla SMS

Usa estos marcadores en tus plantillas SMS:

| Variable | Descripción |
|----------|-------------|
| `{customer_name}` | Nombre completo del cliente |
| `{order_id}` | ID de pedido WooCommerce |
| `{tracking_number}` | Número de seguimiento del envío |
| `{tracking_url}` | URL de seguimiento completa |

---

## Registro de Cambios

### 1.0.0
- Lanzamiento inicial
- 14+ transportistas
- Integración SMS (NetGSM, Twilio, Verimor)
- Soporte multilingüe (EN, TR, DE, ES, PL, RU)
- Carga CSV masiva
- Integración de email
- Características de seguridad (encriptación, limitación de velocidad, protección SSRF/XSS)
- Compatibilidad HPOS

---

## Licencia

Este plugin está licenciado bajo GPLv2 o posterior.

---

## Autor

**Anıl Çağlar SAKA**

- Sitio web: [anilsaka.dev](https://anilsaka.dev)

---

## Soporte

Para reportes de errores y solicitudes de características, por favor usa la página de issues de GitHub.
