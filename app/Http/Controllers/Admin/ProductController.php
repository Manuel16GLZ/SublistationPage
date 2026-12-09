<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public const ARTS = [
        'mug' => 'Taza',
        'tumbler' => 'Termo / Cilindro',
        'tee' => 'Playera',
        'hoodie' => 'Sudadera',
        'stickers' => 'Stickers',
        'beer' => 'Tarro Cervecero',
        'cap' => 'Gorra',
        'phone' => 'Funda Celular',
        'tote' => 'Tote Bag',
        'pad' => 'Mousepad',
    ];

    public const TONES = [
        'blue' => 'Azul Marca',
        'pink' => 'Magenta / Rosa',
        'amber' => 'Ámbar / Dorado',
        'dark' => 'Oscuro / Neutro',
    ];

    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $q = trim((string) $request->query('q', ''));

        $query = Product::query()->with('category')->latest('id');

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if ($q !== '') {
            $like = '%'.addcslashes($q, '%_\\').'%';
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('sku', 'like', $like);
            });
        }

        return view('admin.products.index', [
            'products' => $query->get(),
            'status' => $status,
            'q' => $q,
            'counts' => [
                'all' => Product::count(),
                'active' => Product::where('is_active', true)->count(),
                'inactive' => Product::where('is_active', false)->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product([
                'is_active' => true,
                'is_immediate' => true,
                'is_batch' => true,
                'price_unit' => 'pieza',
                'technique' => 'sublimacion',
                'base_color' => 'blanco',
                'art' => 'mug',
                'tone' => 'blue',
                'badge_style' => 'primary',
            ]),
            'categories' => Category::orderBy('sort_order')->get(),
            'arts' => self::ARTS,
            'tones' => self::TONES,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->assertImageUploadIsValid($request);
        $data = $this->validateProduct($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['rating'] = 0;
        $data['reviews_count'] = 0;
        $data['popularity'] = 1000;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request->file('image'));
        }

        $product = Product::create($data);
        $this->bumpCatalogVersion();

        return redirect()
            ->route('admin.products.index')
            ->with('admin_status', "Producto \"{$product->name}\" agregado correctamente.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('sort_order')->get(),
            'arts' => self::ARTS,
            'tones' => self::TONES,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->assertImageUploadIsValid($request);
        $data = $this->validateProduct($request, $product);

        if ($product->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }

        if ($request->boolean('remove_image') && $product->image_path) {
            File::delete(public_path($product->image_path));
            $data['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                File::delete(public_path($product->image_path));
            }
            $data['image_path'] = $this->storeImage($request->file('image'));
        }

        $product->update($data);
        $this->bumpCatalogVersion();

        return redirect()
            ->route('admin.products.index')
            ->with('admin_status', "Producto \"{$product->name}\" actualizado correctamente.");
    }

    /**
     * Desactiva o reactiva el producto sin borrarlo de la base de datos.
     */
    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);
        $this->bumpCatalogVersion();

        $msg = $product->is_active
            ? "Producto \"{$product->name}\" reactivado en la tienda."
            : "Producto \"{$product->name}\" desactivado de la vista del cliente.";

        return back()->with('admin_status', $msg);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:40', Rule::unique('products', 'sku')->ignore($product?->id)],
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'subtitle' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'min:5'],
            'technique' => ['required', Rule::in(array_keys(Product::TECHNIQUES))],
            'base_color' => ['required', Rule::in(array_keys(Product::COLORS))],
            'price' => ['required', 'numeric', 'min:1', 'max:99999'],
            'price_unit' => ['required', 'string', 'max:20'],
            'stock' => ['required', 'integer', 'min:0', 'max:999999'],
            'badge' => ['nullable', 'string', 'max:30'],
            'badge_style' => ['required', 'in:primary,secondary,tertiary'],
            'art' => ['required', Rule::in(array_keys(self::ARTS))],
            'tone' => ['required', Rule::in(array_keys(self::TONES))],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:4096'],
        ], [
            'image.image' => 'El archivo debe ser una imagen válida.',
            'image.mimes' => 'Solo se permiten imágenes .png o .jpg.',
            'image.max' => 'La imagen no puede pesar más de 4 MB.',
            'sku.unique' => 'El SKU ya está registrado. Usa otro SKU.',
        ]);

        $validated['sku'] = strtoupper(trim($validated['sku']));
        $validated['is_immediate'] = $request->boolean('is_immediate');
        $validated['is_batch'] = $request->boolean('is_batch');
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    private function bumpCatalogVersion(): void
    {
        Cache::forever('catalog_version', (string) microtime(true));
    }

    private function assertImageUploadIsValid(Request $request): void
    {
        if ($request->hasFile('image') && ! $request->file('image')->isValid()) {
            throw ValidationException::withMessages(['image' => ['La imagen no puede pesar más de 4 MB.']]);
        }
    }

    private function storeImage(\Illuminate\Http\UploadedFile $file): string
    {
        $dir = public_path('uploads/products');
        File::ensureDirectoryExists($dir);
        $name = Str::uuid().'.'.$file->extension();
        $file->move($dir, $name);

        return 'uploads/products/'.$name;
    }
}
