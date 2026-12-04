<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            'tazas' => 'Tazas y Tarros Cerámicos',
            'termos' => 'Termos y Cilindros Metálicos',
            'camisetas' => 'Camisetas y Playeras Dry Fit',
            'sudaderas' => 'Sudaderas con Capucha',
            'stickers' => 'Stickers y Vinil',
            'gorras' => 'Gorras y Accesorios',
        ])->map(fn ($name, $slug) => Category::updateOrCreate(
            ['slug' => $slug],
            ['name' => $name, 'sort_order' => array_search($slug, ['tazas', 'termos', 'camisetas', 'sudaderas', 'stickers', 'gorras'])]
        ));

        // sku, nombre, subtítulo, descripción, categoría, técnica, color, precio, unidad,
        // stock, rating, reseñas, distintivo, estilo distintivo, arte, tono, inmediata, lote, popularidad
        $rows = [
            // ── Tazas y tarros ──
            ['TAZ-11OZ-MAG', 'Taza Mágica 11oz Térmica Reveladora', 'Sublimación Directa • 11oz', 'Revelación de diseño al contacto con líquido caliente. Cerámica AAA con recubrimiento especial.', 'tazas', 'sublimacion', 'negro', 95, 'pieza', 168, 4.8, 248, 'Exclusivo', 'secondary', 'mug', 'dark', true, true, 980],
            ['TAZ-BLA-CORE', 'Taza Blanca Clásica Grado A', 'Cerámica Grado A • 11oz', 'La base perfecta para tus diseños: blanco brillante, alta resistencia al lavavajillas y microondas.', 'tazas', 'sublimacion', 'blanco', 45, 'pieza', 500, 4.6, 612, null, 'primary', 'mug', 'blue', true, true, 910],
            ['TAR-SAT-15OZ', 'Tarro Cervecero Satinado 15oz', 'Vidrio Satinado • 15oz', 'Acabado frost resistente a lavavajillas. Impresión envolvente de alto contraste.', 'tazas', 'sublimacion', 'blanco', 115, 'pieza', 96, 4.8, 134, null, 'primary', 'beer', 'amber', true, false, 760],
            ['TAZ-CAF-ESP', 'Taza Espresso 6oz Colores Mix', 'Cerámica Color Mix • 6oz', 'Interior y asa de color para cafeterías y regalos corporativos. Pedido mínimo flexible.', 'tazas', 'sublimacion', 'mix', 62, 'pieza', 240, 4.5, 88, null, 'primary', 'mug', 'pink', true, true, 540],
            ['TAZ-JUM-20OZ', 'Tarro Jumbo 20oz Doble Asa', 'Cerámica • 20oz', 'Capacidad extra para mesas de café y regalos de temporada. Estampado full wrap.', 'tazas', 'sublimacion', 'blanco', 135, 'pieza', 72, 4.4, 41, 'Nuevo', 'tertiary', 'beer', 'blue', true, false, 430],
            ['TAZ-TERR-FRZ', 'Taza Terracota Frozen 12oz', 'Cerámica Mate • 12oz', 'Acabado terracota artesanal que contrasta con diseños en tonos cálidos y dorados.', 'tazas', 'sublimacion', 'terracota', 98, 'pieza', 54, 4.7, 63, 'Exclusivo', 'secondary', 'mug', 'amber', true, false, 470],

            // ── Termos ──
            ['TER-SKIN-500', 'Termo Acero Inoxidable 500ml Skinny con Popote', 'Acero Inoxidable • 500ml', 'Sublimación 360° en toda la superficie. Mantiene frío 12h y caliente 6h con popote reutilizable.', 'termos', 'sublimacion', 'blanco', 185, 'pieza', 87, 4.9, 321, 'Llega en 3 hrs', 'primary', 'tumbler', 'pink', true, true, 995],
            ['TER-CIL-750', 'Cilindro Deportivo 750ml Tapa Rosca', 'Aluminio Recubierto • 750ml', 'Ligero, resistente a golpes y listo para estampar con tu logo. Ideal para gimnasios y equipos.', 'termos', 'sublimacion', 'blanco', 158, 'pieza', 140, 4.6, 112, null, 'primary', 'tumbler', 'blue', true, true, 720],
            ['TER-NEG-MAT', 'Termo Negro Mate 600ml Doble Pared', 'Acero Mate • 600ml', 'Acabado negro premium con zona de impresión plateada para contraste metálico.', 'termos', 'sublimacion', 'negro', 205, 'pieza', 66, 4.8, 77, 'Exclusivo', 'secondary', 'tumbler', 'dark', true, false, 650],
            ['TER-KID-350', 'Termo Infantil 350ml con Popote Silicón', 'Acero Color Mix • 350ml', 'Tapa antiderrames y colores vivos para diseños infantiles y regalos escolares.', 'termos', 'sublimacion', 'mix', 142, 'pieza', 118, 4.5, 59, null, 'primary', 'tumbler', 'amber', true, true, 410],
            ['TER-COF-450', 'Vaso Térmico Café 450ml Tapa Sorbo', 'Acero Inoxidable • 450ml', 'Vaso de viaje con tapa a prueba de derrames para eventos corporativos y cafeterías.', 'termos', 'sublimacion', 'blanco', 128, 'pieza', 205, 4.4, 94, null, 'primary', 'tumbler', 'pink', true, true, 520],
            ['TER-TERR-500', 'Termo Terracota Frozen 500ml', 'Acero Pintura Mate • 500ml', 'Edición limitada terracota. Estampado resistente a lavado y raspones.', 'termos', 'sublimacion', 'terracota', 198, 'pieza', 38, 4.7, 36, 'Oferta Lote', 'tertiary', 'tumbler', 'amber', false, true, 380],

            // ── Camisetas ──
            ['PLY-TAC-ALG', 'Playera Tacto Algodón Sublimación Completa', 'Poliéster Tacto Algodón • Unisex', 'Impresión all-over sin textura, colores vibrantes y tacto suave. Tallas CH a XXL.', 'camisetas', 'sublimacion', 'blanco', 140, 'pieza', 330, 4.7, 187, 'Oferta Lote', 'tertiary', 'tee', 'pink', true, true, 880],
            ['PLY-DRY-FIT', 'Playera Dry Fit Deportiva Full Print', 'Dry Fit UV • Unisex', 'Secado rápido y protección UV. Ideal para equipos, carreras y uniformes.', 'camisetas', 'sublimacion', 'blanco', 125, 'pieza', 420, 4.6, 205, null, 'primary', 'tee', 'blue', true, true, 860],
            ['PLY-DTF-NEG', 'Playera Algodón Negro DTF Alta Definición', 'Algodón 100% • DTF', 'Transferencia DTF sobre algodón negro: colores sólidos y detalle fotográfico lavable.', 'camisetas', 'dtf', 'negro', 165, 'pieza', 260, 4.8, 143, 'Nuevo', 'tertiary', 'tee', 'dark', true, true, 790],
            ['PLY-DTF-BLA', 'Playera Algodón Blanca DTF Premium', 'Algodón Peinado • DTF', 'Suave, resistente y con estampado que soporta más de 50 lavados.', 'camisetas', 'dtf', 'blanco', 150, 'pieza', 310, 4.7, 98, null, 'primary', 'tee', 'pink', true, true, 620],
            ['PLY-REF-SEG', 'Playera Seguridad Vinil Reflectivo', 'Poliéster • Vinil Reflectivo', 'Logotipo reflectivo de alta visibilidad para brigadas, ciclistas y personal operativo.', 'camisetas', 'vinil', 'mix', 172, 'pieza', 90, 4.5, 52, null, 'primary', 'tee', 'amber', true, true, 350],
            ['PLY-MIX-VNL', 'Playera Color Mix Vinil Textil Bicolor', 'Algodón/Poliéster • Vinil', 'Combina nombres y números en vinil textil. Perfecta para jerseys y equipos amateur.', 'camisetas', 'vinil', 'mix', 135, 'pieza', 175, 4.3, 67, null, 'primary', 'tee', 'blue', true, false, 330],
            ['PLY-TERR-DTF', 'Playera Terracota DTF Boutique', 'Algodón Lavado • DTF', 'Tono terracota lavado ideal para marcas de moda y colecciones cápsula.', 'camisetas', 'dtf', 'terracota', 178, 'pieza', 48, 4.6, 29, 'Exclusivo', 'secondary', 'tee', 'amber', false, true, 300],

            // ── Sudaderas ──
            ['SUD-HOOD-OVE', 'Sudadera Hoodie Premium Oversize', 'DTF Textil HD • Felpa 320g', 'Corte oversize, felpa gruesa con bolsillo canguro. Estampado DTF de alta duración.', 'sudaderas', 'dtf', 'negro', 420, 'pieza', 94, 4.8, 62, null, 'primary', 'hoodie', 'dark', true, true, 840],
            ['SUD-HOOD-CLA', 'Sudadera Hoodie Clásica Capucha Doble', 'Algodón Felpa • 280g', 'Capucha doble forro con cordón plano. Estampa tu marca al frente o en la espalda.', 'sudaderas', 'dtf', 'blanco', 360, 'pieza', 120, 4.6, 74, null, 'primary', 'hoodie', 'blue', true, true, 700],
            ['SUD-HOOD-VNL', 'Sudadera Capucha Vinil Textil Equipos', 'Felpa • Vinil Textil', 'Nombres y números en vinil para equipos escolares y deportivos. Pedido por lote.', 'sudaderas', 'vinil', 'mix', 340, 'pieza', 80, 4.4, 38, 'Oferta Lote', 'tertiary', 'hoodie', 'pink', false, true, 410],
            ['SUD-HOOD-TER', 'Sudadera Terracota Frozen Boxy Fit', 'DTF Textil HD • Felpa 300g', 'Corte boxy y color terracota de temporada. Colección limitada para marcas de moda.', 'sudaderas', 'dtf', 'terracota', 445, 'pieza', 32, 4.9, 25, 'Exclusivo', 'secondary', 'hoodie', 'amber', true, false, 460],
            ['SUD-HOOD-REF', 'Sudadera Reflectiva Alta Visibilidad', 'Felpa • Vinil Reflectivo', 'Detalles reflectivos para ciclistas, runners y personal de seguridad.', 'sudaderas', 'vinil', 'negro', 395, 'pieza', 45, 4.5, 21, null, 'primary', 'hoodie', 'dark', false, true, 240],

            // ── Stickers ──
            ['STK-VIN-PAK', 'Pack 50 Stickers Vinil Troquelados', 'Vinil Impermeable • Corte Digital', 'Resistentes al agua y rayos UV. Troquelado a la forma exacta de tu diseño.', 'stickers', 'vinil', 'mix', 120, 'paquete', 80, 4.7, 78, 'Llega en 3 hrs', 'primary', 'stickers', 'pink', true, true, 930],
            ['STK-HOL-HOJ', 'Hojas Stickers Holográficos A4', 'Vinil Holográfico • A4', 'Acabado arcoíris metalizado para papelería, empaques y marcas creativas.', 'stickers', 'vinil', 'mix', 95, 'hoja', 150, 4.8, 102, 'Nuevo', 'tertiary', 'stickers', 'blue', true, true, 710],
            ['STK-MAT-ETQ', 'Etiquetas Mate para Empaque x100', 'Vinil Mate • Rollo', 'Etiquetas redondas o cuadradas para cajas, frascos y bolsas de tu emprendimiento.', 'stickers', 'vinil', 'blanco', 85, 'rollo', 300, 4.5, 88, null, 'primary', 'stickers', 'amber', true, true, 600],
            ['STK-REF-PLC', 'Calcomanías Reflectivas para Casco', 'Vinil Reflectivo • Exterior', 'Alta visibilidad nocturna para cascos, vehículos y señalización personal.', 'stickers', 'vinil', 'negro', 78, 'paquete', 210, 4.4, 47, null, 'primary', 'stickers', 'dark', true, true, 360],
            ['STK-TER-KIS', 'Kiss-Cut Stickers Terracota Boutique', 'Vinil Kiss-Cut • 10 pzas', 'Hoja con 10 diseños kiss-cut en tonos terracota para colecciones de artistas.', 'stickers', 'vinil', 'terracota', 99, 'hoja', 120, 4.6, 33, 'Exclusivo', 'secondary', 'stickers', 'amber', true, false, 280],

            // ── Gorras y accesorios ──
            ['GOR-TRK-MAL', 'Gorra Trucker Frente Acolchado', 'Frente Sublimable • Malla', 'Frente acolchado para sublimación o parche y malla transpirable ajustable.', 'gorras', 'sublimacion', 'blanco', 85, 'pieza', 175, 4.7, 156, null, 'primary', 'cap', 'blue', true, true, 890],
            ['GOR-5PN-DTF', 'Gorra 5 Paneles Algodón DTF', 'Algodón • DTF', 'Perfil bajo con ajuste metálico. Bordado visual con transferencia DTF.', 'gorras', 'dtf', 'negro', 110, 'pieza', 130, 4.6, 71, 'Nuevo', 'tertiary', 'cap', 'dark', true, true, 540],
            ['ACC-PAD-XL', 'Mousepad Gamer XL 90×40 Sublimado', 'Neopreno • Antideslizante', 'Superficie suave de precisión y base de hule con bordes cosidos antidesgaste.', 'gorras', 'sublimacion', 'negro', 189, 'pieza', 88, 4.8, 109, 'Más vendido', 'secondary', 'pad', 'pink', true, true, 750],
            ['ACC-FUN-RIG', 'Funda de Celular Rígida Sublimada', 'Policarbonato • Sublimación', 'Impresión full color en bordes y cámara. Modelos iPhone y Samsung populares.', 'gorras', 'sublimacion', 'mix', 130, 'pieza', 190, 4.5, 126, null, 'primary', 'phone', 'blue', true, true, 680],
            ['GOR-VNL-LOGO', 'Gorra Curva Vinil Textil con Logo', 'Gabardina • Vinil Textil', 'Logo en vinil de relieve suave para uniformes de negocio y promocionales.', 'gorras', 'vinil', 'terracota', 98, 'pieza', 60, 4.3, 24, 'Oferta Lote', 'tertiary', 'cap', 'amber', false, true, 260],
            ['ACC-TOT-LIE', 'Tote Bag Lienzo Sublimado Doble Cara', 'Lienzo Poliéster • 38×42cm', 'Asa reforzada y estampado en ambas caras. Ideal para ferias y regalos de marca.', 'gorras', 'sublimacion', 'blanco', 72, 'pieza', 260, 4.4, 83, null, 'primary', 'tote', 'amber', true, true, 490],
        ];

        foreach ($rows as $i => $r) {
            [$sku, $name, $subtitle, $desc, $cat, $tech, $color, $price, $unit, $stock, $rating, $reviews, $badge, $badgeStyle, $art, $tone, $immediate, $batch, $popularity] = $r;

            Product::updateOrCreate(['sku' => $sku], [
                'category_id' => $categories[$cat]->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'subtitle' => $subtitle,
                'description' => $desc,
                'technique' => $tech,
                'base_color' => $color,
                'is_immediate' => $immediate,
                'is_batch' => $batch,
                'price' => $price,
                'price_unit' => $unit,
                'stock' => $stock,
                'rating' => 0,
                'reviews_count' => 0,
                'popularity' => $popularity,
                'badge' => $badge === 'Más vendido' ? 'Destacado' : $badge,
                'badge_style' => $badgeStyle,
                'art' => $art,
                'tone' => $tone,
                'is_active' => true,
            ]);
        }
    }
}
