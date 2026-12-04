# Sublistation

Punto de venta en línea de productos personalizados por sublimación, DTF y vinil: playeras, sudaderas, stickers, termos, tazas y gorras.

Proyecto individual de Manuel Gonzalez Ramos, Universidad Tecnológica de Torreón, Ingeniería en Tecnologías de la Información e Innovación Digital, grupo 7B TN, materia Formulación de Proyectos de Tecnología, cuatrimestre Sep–Dic 2026. Revisión: 4 de diciembre de 2026.

Repositorio: https://github.com/Manuel16GLZ/SublistationPage

## Qué hace

- Catálogo con 35 productos en 6 categorías, filtros, búsqueda tolerante a errores de dedo y acentos, y detalle con precios por volumen: 1–11 piezas precio base, 12–49 con 14% de descuento, 50–99 con 20% y 100+ con 25%.
- Carrito en el navegador, checkout con folio, recolección en taller en Torreón, Coahuila, o envío con costo plano.
- Reseñas guardadas en base de datos, con aprobación y moderación desde el panel de administración.
- Registro e inicio de sesión, Mi Cuenta con pedidos, datos fiscales, avatar y bóveda de diseños.
- Panel de administración para productos, pedidos, reseñas y usuarios, con cambio de rol y eliminación de cuentas.
- Páginas legales: Términos y Condiciones, Aviso de Privacidad y Políticas de Reimpresión.

## Tecnologías

- PHP 8.2, Laravel 12, Laravel Breeze
- MySQL, base de datos `sublistationpage`
- Blade, Tailwind CSS, Alpine.js, Vite
- Pest para pruebas

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Abre http://127.0.0.1:8000

Para desarrollo, en lugar de `npm run build`, usa `npm run dev` en otra terminal.

## Cuentas de prueba

Las cuentas de prueba se crean con los seeders. Consulta los seeders en `database/seeders/` para las credenciales de prueba en local. No uses esas cuentas ni esas credenciales en producción.

## Lo que no incluye

El pago es solo el registro del método elegido, sin pasarela real. El envío es solo recolección o costo plano, sin integración con paquetería. El proyecto corre en local; no hay despliegue en producción.
