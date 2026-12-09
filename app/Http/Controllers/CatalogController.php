<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public const PRICE_MIN = 50;
    public const PRICE_MAX = 850;   // 850 = "850+" (sin tope superior)
    public const PAGE_STEP = 9;

    public function index(Request $request): View
    {
        $limit = min(max((int) $request->query('limit', self::PAGE_STEP), self::PAGE_STEP), 90);

        $filters = $this->filters($request);

        $query = $this->applyFilters(Product::query()->active()->with('category'), $filters);
        $total = (clone $query)->count();

        $products = $this->applySort($query, $filters['sort'])->take($limit)->get();

        // Respaldo por similitud (por si hay errores de dedo como "goorra", "tasa", "termoo")
        if ($total === 0 && $filters['q'] !== '') {
            $similarIds = $this->fuzzyProductIds($filters['q']);
            if ($similarIds) {
                $fuzzyFilters = array_merge($filters, ['q' => '']);
                $fuzzyQuery = $this->applyFilters(
                    Product::query()->active()->with('category')->whereIn('id', $similarIds),
                    $fuzzyFilters
                );
                $total = (clone $fuzzyQuery)->count();
                $products = $this->applySort($fuzzyQuery, $filters['sort'])->take($limit)->get();
            }
        }

        $categories = Category::query()
            ->withCount(['products as products_count' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        $techniqueCounts = Product::active()
            ->selectRaw('technique, count(*) as total')
            ->groupBy('technique')
            ->pluck('total', 'technique');

        return view('catalog.index', [
            'products' => $products,
            'total' => $total,
            'limit' => $limit,
            'hasMore' => $total > $products->count(),
            'nextLimit' => $limit + self::PAGE_STEP,
            'allCount' => Product::active()->count(),
            'categories' => $categories,
            'techniqueCounts' => $techniqueCounts,
            'filters' => $filters,
            'activeFilters' => $this->countActiveFilters($filters),
            'priceMin' => self::PRICE_MIN,
            'priceMax' => self::PRICE_MAX,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);
        $product->load('category');

        $basePrice = (float) $product->price;
        $tiers = [
            ['min' => 1,   'max' => 11,   'range' => '1 a 11 pzs',   'price' => $basePrice,                  'tag' => '1x '.$product->price_unit],
            ['min' => 12,  'max' => 49,   'range' => '12 a 49 pzs',  'price' => round($basePrice * 0.86, 2), 'tag' => '14% Descuento'],
            ['min' => 50,  'max' => 99,   'range' => '50 a 99 pzs',  'price' => round($basePrice * 0.80, 2), 'tag' => '20% Descuento'],
            ['min' => 100, 'max' => null, 'range' => '+100 pzs',     'price' => round($basePrice * 0.75, 2), 'tag' => '25% Descuento'],
        ];

        $related = Product::active()
            ->with('category')
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->orderByDesc('popularity')
            ->take(4)
            ->get();

        if ($related->count() < 4) {
            $extra = Product::active()
                ->with('category')
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->orderByDesc('popularity')
                ->take(4 - $related->count())
                ->get();
            $related = $related->concat($extra);
        }

        $reviews = $product->reviews()->with('user')->where('is_approved', true)->latest()->get();
        $totalReviews = $reviews->count();
        $starPercents = [];
        foreach ([5, 4, 3, 2, 1] as $star) {
            $starPercents[$star] = $totalReviews > 0
                ? (int) round($reviews->where('rating', $star)->count() / $totalReviews * 100)
                : 0;
        }

        return view('catalog.show', [
            'product' => $product,
            'tiers' => $tiers,
            'related' => $related,
            'specs' => $this->specsFor($product),
            'reviews' => $reviews,
            'starPercents' => $starPercents,
        ]);
    }

    public function storeReview(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'comment.required' => 'Escribe tu comentario antes de publicar.',
            'comment.min' => 'El comentario debe tener al menos 3 caracteres.',
        ]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
            'author_name' => $request->user()->name,
            'rating' => $data['rating'],
            'comment' => $data['comment'],
            'is_approved' => true,
        ]);

        Review::syncProductStats($product);

        return redirect()->to(route('catalog.show', $product).'#opiniones')
            ->with('review_status', '¡Gracias! Tu reseña ha sido publicada.');
    }

    /**
     * Especificaciones técnicas y parámetros de planchado por tipo de producto.
     *
     * @return array<string, mixed>
     */
    private function specsFor(Product $product): array
    {
        $byArt = [
            'mug' => ['180 °C (356 °F)', '180 a 190 seg', 'Media - Firme', 'Al aire ambiente', '200 × 95 mm a 300 DPI', 'Cerámica Vitrificada Grado A', 'Recubrimiento Brillo Cristal'],
            'beer' => ['180 °C (356 °F)', '180 seg', 'Media', 'Al aire ambiente', '210 × 110 mm a 300 DPI', 'Vidrio Satinado Alta Resistencia', 'Polímero Frost Translúcido'],
            'tumbler' => ['185 °C (365 °F)', '60 a 75 seg', 'Media - Firme', 'Al aire ambiente', '235 × 205 mm a 300 DPI', 'Acero Inoxidable 304 Grado Alimenticio', 'Polímero Sublimable 360°'],
            'tee' => ['190 °C (374 °F)', '45 a 55 seg', 'Media', 'En frío / plano', 'A3 / Full Print 300 DPI', 'Fibra Textil Alta Densidad', 'Transferencia Sin Tacto / HD'],
            'hoodie' => ['165 °C (329 °F)', '15 a 20 seg', 'Firme', 'Pelado en frío', '32 × 40 cm a 300 DPI', 'Felpa Peinada Premium 300g+', 'Adhesión DTF / Vinil Elástico'],
            'stickers' => ['Corte CNC / UV', 'Listo en 24 h', 'Laminado UV', 'Curado instantáneo', 'Vector AI / PDF con corte', 'Vinil Calandrado Impermeable', 'Laminado Protector Anti-Rayas'],
            'cap' => ['185 °C (365 °F)', '40 a 50 seg', 'Media - Firme', 'En horma', '12 × 6.5 cm a 300 DPI', 'Frente Acolchado + Malla', 'Poliéster Frontal Alta Definición'],
        ];

        [$temp, $time, $pressure, $cool, $tplSize, $material, $coating] = $byArt[$product->art]
            ?? ['185 °C (365 °F)', '50 a 60 seg', 'Media', 'Al aire ambiente', '200 × 200 mm a 300 DPI', 'Sustrato Certificado SubliHD', 'Recubrimiento Polímero HD'];

        return [
            'temp' => $temp,
            'time' => $time,
            'pressure' => $pressure,
            'cooling' => $cool,
            'template_size' => $tplSize,
            'material' => $material,
            'coating' => $coating,
        ];
    }

    /**
     * Normaliza y valida los parámetros de la URL.
     *
     * @return array<string, mixed>
     */
    private function filters(Request $request): array
    {
        $validSlugs = Category::pluck('slug')->all();

        $categories = collect(explode(',', (string) $request->query('category', '')))
            ->map(fn ($s) => trim($s))
            ->filter(fn ($s) => in_array($s, $validSlugs, true))
            ->values()
            ->all();

        $priceMin = is_numeric($request->query('price_min')) ? (int) $request->query('price_min') : self::PRICE_MIN;
        $priceMax = is_numeric($request->query('price_max')) ? (int) $request->query('price_max') : self::PRICE_MAX;
        $priceMin = max(self::PRICE_MIN, min($priceMin, self::PRICE_MAX));
        $priceMax = max(self::PRICE_MIN, min($priceMax, self::PRICE_MAX));
        if ($priceMin > $priceMax) {
            [$priceMin, $priceMax] = [$priceMax, $priceMin];
        }

        $technique = $request->query('technique');
        $sort = $request->query('sort');

        return [
            'q' => trim((string) $request->query('q', '')),
            'category' => $categories,
            'price_min' => $priceMin,
            'price_max' => $priceMax,
            'colors' => array_values(array_intersect(
                (array) $request->query('colors', []),
                array_keys(Product::COLORS)
            )),
            'technique' => array_key_exists($technique, Product::TECHNIQUES) ? $technique : null,
            'modality' => array_values(array_intersect((array) $request->query('modality', []), ['inmediata', 'lote'])),
            'sort' => array_key_exists($sort, Product::SORTS) ? $sort : 'popularidad',
        ];
    }

    private function applyFilters(Builder $query, array $f): Builder
    {
        if ($f['q'] !== '') {
            $tokens = collect(preg_split('/\s+/', Str::lower(Str::ascii($f['q']))))
                ->map(fn ($t) => trim($t))
                ->filter()
                ->values();

            foreach ($tokens as $token) {
                $variants = $this->wordVariants($token);
                $query->where(function (Builder $w) use ($variants) {
                    foreach ($variants as $v) {
                        $like = '%'.addcslashes($v, '%_\\').'%';
                        $w->orWhere('name', 'like', $like)
                            ->orWhere('sku', 'like', $like)
                            ->orWhere('subtitle', 'like', $like)
                            ->orWhere('description', 'like', $like)
                            ->orWhereHas('category', fn (Builder $c) => $c->where('name', 'like', $like));
                    }
                });
            }
        }

        if ($f['category']) {
            $query->whereHas('category', fn (Builder $c) => $c->whereIn('slug', $f['category']));
        }

        // El extremo del slider significa "sin límite" ($50 = "o menos", $850 = "850+")
        if ($f['price_min'] > self::PRICE_MIN) {
            $query->where('price', '>=', $f['price_min']);
        }
        if ($f['price_max'] < self::PRICE_MAX) {
            $query->where('price', '<=', $f['price_max']);
        }

        if ($f['colors']) {
            $query->whereIn('base_color', $f['colors']);
        }

        if ($f['technique']) {
            $query->where('technique', $f['technique']);
        }

        if ($f['modality']) {
            $query->where(function (Builder $w) use ($f) {
                if (in_array('inmediata', $f['modality'], true)) {
                    $w->orWhere('is_immediate', true);
                }
                if (in_array('lote', $f['modality'], true)) {
                    $w->orWhere('is_batch', true);
                }
            });
        }

        return $query;
    }

    private function applySort(Builder $query, string $sort): Builder
    {
        return match ($sort) {
            'precio_asc' => $query->orderBy('price')->orderBy('id'),
            'precio_desc' => $query->orderByDesc('price')->orderBy('id'),
            'rating' => $query->orderByDesc('rating')->orderByDesc('reviews_count'),
            'nuevos' => $query->orderByDesc('id'),
            default => $query->orderByDesc('popularity')->orderBy('id'),
        };
    }

    private function countActiveFilters(array $f): int
    {
        return (int) ($f['q'] !== '')
            + (int) ! empty($f['category'])
            + (int) ($f['price_min'] > self::PRICE_MIN || $f['price_max'] < self::PRICE_MAX)
            + count($f['colors'])
            + (int) ($f['technique'] !== null)
            + count($f['modality']);
    }

    /**
     * Genera variantes singular/plural en español para tolerar mayúsculas, acentos y plurales.
     *
     * @return list<string>
     */
    private function wordVariants(string $word): array
    {
        $list = [$word];
        if (strlen($word) > 4 && str_ends_with($word, 'es')) {
            $list[] = substr($word, 0, -2);
        }
        if (strlen($word) > 3 && str_ends_with($word, 's')) {
            $list[] = substr($word, 0, -1);
        }

        return array_values(array_unique($list));
    }

    /**
     * Busca IDs por similitud aproximada (levenshtein / similar_text) cuando LIKE no encuentra nada.
     *
     * @return list<int>
     */
    private function fuzzyProductIds(string $rawQuery): array
    {
        $needle = Str::lower(Str::ascii(trim($rawQuery)));
        if (strlen($needle) < 2) {
            return [];
        }

        return Product::active()->with('category')->get(['id', 'category_id', 'name', 'sku'])
            ->filter(function (Product $p) use ($needle) {
                $haystack = Str::lower(Str::ascii($p->name.' '.$p->sku.' '.($p->category?->name ?? '')));
                foreach (preg_split('/[\s\-]+/', $haystack) as $part) {
                    if ($part === '' || strlen($part) < 2) {
                        continue;
                    }
                    if (str_contains($part, $needle) || str_contains($needle, $part)) {
                        return true;
                    }
                    similar_text($needle, $part, $pct);
                    $maxDist = strlen($needle) <= 4 ? 1 : 2;
                    if ($pct >= 70 || levenshtein($needle, $part) <= $maxDist) {
                        return true;
                    }
                }

                return false;
            })
            ->pluck('id')
            ->all();
    }
}
