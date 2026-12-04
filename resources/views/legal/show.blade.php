<x-auth-layout :title="$title">
<x-cart-drawer />
<x-catalog-header active="" />

<main class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-primary-700">Documentación Legal · Sublistation México</p>
            <h1 class="mt-1 font-display text-3xl font-extrabold text-ink">{{ $title }}</h1>
            <p class="mt-1 text-xs text-ink-400">Última actualización: {{ date('Y') }} · Torreón, Coahuila, México</p>
        </div>
        <a href="{{ route('home') }}" class="btn-outlined !rounded-xl !py-2 !text-xs">← Volver al Inicio</a>
    </div>

    <div class="mb-6 flex flex-wrap gap-2 text-xs font-bold">
        <a href="{{ route('legal.terms') }}" class="rounded-xl px-4 py-2 {{ $slug === 'terms' ? 'bg-primary-700 text-white shadow-soft' : 'bg-white border border-primary-100 text-ink-600 hover:border-primary-300' }}">Términos y Condiciones</a>
        <a href="{{ route('legal.privacy') }}" class="rounded-xl px-4 py-2 {{ $slug === 'privacy' ? 'bg-primary-700 text-white shadow-soft' : 'bg-white border border-primary-100 text-ink-600 hover:border-primary-300' }}">Aviso de Privacidad</a>
        <a href="{{ route('legal.reprint') }}" class="rounded-xl px-4 py-2 {{ $slug === 'reprint' ? 'bg-primary-700 text-white shadow-soft' : 'bg-white border border-primary-100 text-ink-600 hover:border-primary-300' }}">Políticas de Reimpresión</a>
    </div>

    <article class="space-y-6 rounded-3xl border border-primary-100 bg-white p-6 text-sm leading-relaxed text-ink-600 shadow-soft sm:p-10">
        @if ($slug === 'terms')
            <section>
                <h2 class="font-display text-lg font-bold text-ink">1. Aceptación de los Términos de Servicio</h2>
                <p class="mt-2">Al registrarte, cotizar o realizar pedidos en <strong>Sublistation</strong> (con sede operativa en Torreón, Coahuila), aceptas estos Términos y Condiciones de Servicio. El uso de la plataforma para compras requiere contar con una cuenta registrada y verificada.</p>
            </section>
            <section>
                <h2 class="font-display text-lg font-bold text-ink">2. Pedidos, Producción y Precios de Mayoreo</h2>
                <p class="mt-2">Todos los precios mostrados están expresados en Pesos Mexicanos (MXN) e incluyen IVA desglosado. Los descuentos escalonados por volumen (12–49, 50–99 y +100 piezas) se aplican automáticamente según la cantidad seleccionada por SKU.</p>
            </section>
            <section>
                <h2 class="font-display text-lg font-bold text-ink">3. Archivos de Diseño y Derechos de Autor</h2>
                <p class="mt-2">El cliente garantiza contar con los derechos de uso sobre las imágenes, logotipos o vectores que sube para personalización. Sublistation se reserva el derecho de rechazar material que infrinja propiedad intelectual de terceros.</p>
            </section>
            <section>
                <h2 class="font-display text-lg font-bold text-ink">4. Tiempos de Entrega y Recolección</h2>
                <p class="mt-2">La producción estándar se realiza en 24 a 48 horas hábiles a partir de la acreditación del pago y aprobación técnica del archivo. Las recolecciones locales se atienden en nuestro taller de Torreón, Coahuila, y los envíos nacionales viajan con guía asegurada.</p>
            </section>
        @elseif ($slug === 'privacy')
            <section>
                <h2 class="font-display text-lg font-bold text-ink">1. Responsable del Tratamiento de Datos</h2>
                <p class="mt-2"><strong>Sublistation México</strong>, con domicilio en Torreón, Coahuila, es responsable del resguardo y tratamiento de tus datos personales conforme a la Ley Federal de Protección de Datos Personales en Posesión de los Particulares.</p>
            </section>
            <section>
                <h2 class="font-display text-lg font-bold text-ink">2. Datos que Recabamos</h2>
                <p class="mt-2">Recabamos tu nombre completo, correo electrónico, teléfono/WhatsApp, estado y domicilio de entrega, así como tus datos fiscales (RFC, Razón Social, Régimen Fiscal y Uso de CFDI) únicamente cuando solicitas facturación electrónica.</p>
            </section>
            <section>
                <h2 class="font-display text-lg font-bold text-ink">3. Finalidad del Uso</h2>
                <p class="mt-2">Tus datos se utilizan para procesar pedidos de sublimación, enviarte actualizaciones de producción y guías de envío, emitir facturas CFDI 4.0 y brindar soporte técnico directo. No vendemos ni compartimos tu información con terceros ajenos a la paquetería o timbrado fiscal.</p>
            </section>
            <section>
                <h2 class="font-display text-lg font-bold text-ink">4. Derechos ARCO y Contacto</h2>
                <p class="mt-2">Puedes acceder, rectificar o cancelar tus datos en cualquier momento desde tu perfil o escribiendo a <a href="mailto:sublistation@gmail.com" class="font-bold text-primary-700 hover:underline">sublistation@gmail.com</a> o al teléfono <strong>+52 871 50 200 87</strong>.</p>
            </section>
        @else
            <section>
                <h2 class="font-display text-lg font-bold text-ink">1. Garantía de Calidad y Colorimetría CMYK</h2>
                <p class="mt-2">Todas nuestras piezas pasan por inspección de transferencia térmica antes de su empaque. Si un lote presenta defectos de sublimación, manchas de prensa o errores imputables al taller, realizamos la reimpresión total sin costo.</p>
            </section>
            <section>
                <h2 class="font-display text-lg font-bold text-ink">2. Daños Durante el Envío (Cero Roturas)</h2>
                <p class="mt-2">Si recibes tazas, tarros o sustratos frágiles con daños ocasionados por la paquetería, repón tu pedido enviando evidencia fotográfica del empaque y la pieza dañada dentro de las primeras <strong>48 horas</strong> posteriores a la entrega.</p>
            </section>
            <section>
                <h2 class="font-display text-lg font-bold text-ink">3. Casos en los que No Aplica Reimpresión Gratuita</h2>
                <p class="mt-2">No aplica reposición sin costo cuando el archivo enviado por el cliente tiene baja resolución (menor a 150 DPI), errores ortográficos aprobados por el cliente o variaciones mínimas propias de la conversión de pantalla RGB a tinta CMYK.</p>
            </section>
            <section>
                <h2 class="font-display text-lg font-bold text-ink">4. Cómo Solicitar una Reimpresión</h2>
                <p class="mt-2">Comparte tu número de folio (<code>#SUB-...</code>) y fotos claras del producto al correo <a href="mailto:sublistation@gmail.com" class="font-bold text-primary-700 hover:underline">sublistation@gmail.com</a> o por WhatsApp al <strong>+52 871 50 200 87</strong>. Resolvemos en menos de 24 horas hábiles.</p>
            </section>
        @endif
    </article>
</main>
</x-auth-layout>
