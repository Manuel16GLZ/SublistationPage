<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('cart.index', [
            'user' => $user,
            'catalogProducts' => Product::active()
                ->get(['id', 'sku', 'name', 'art', 'base_color', 'price', 'price_unit', 'technique'])
                ->keyBy('sku'),
        ]);
    }

    /**
     * Procesa el pedido del carrito y lo guarda en la base de datos.
     */
    public function checkout(Request $request): JsonResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.sku' => ['required', 'string', 'max:40'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:9999'],
            'shipping_method' => ['required', 'in:recoleccion,envio'],
            'recipient_name' => ['required', 'string', 'min:2', 'max:120'],
            'recipient_phone' => ['required', 'string', 'min:8', 'max:25'],
            'shipping_address' => ['nullable', 'string', 'max:255'],
            'requires_invoice' => ['boolean'],
            'rfc' => ['nullable', 'string', 'max:20'],
            'razon_social' => ['nullable', 'string', 'max:160'],
            'regimen_fiscal' => ['nullable', 'string', 'max:100'],
            'uso_cfdi' => ['nullable', 'string', 'max:80'],
            'payment_method' => ['required', 'in:tarjeta,mercadopago,spei,oxxo'],
            'coupon_code' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'items.required' => 'Agrega al menos un artículo a tu carrito.',
            'recipient_name.required' => 'Escribe el nombre de quien recibe.',
            'recipient_phone.required' => 'Escribe un teléfono o WhatsApp de contacto.',
        ]);

        if ($data['shipping_method'] === 'envio' && empty(trim((string) ($data['shipping_address'] ?? '')))) {
            return response()->json([
                'message' => 'Escribe la dirección de entrega para envío a domicilio.',
                'errors' => ['shipping_address' => ['La dirección es obligatoria para envío a domicilio.']],
            ], 422);
        }

        $skus = collect($data['items'])->pluck('sku')->unique()->all();

        $order = DB::transaction(function () use ($data, $skus, $request) {
            $products = Product::whereIn('sku', $skus)->lockForUpdate()->get()->keyBy('sku');

            if ($products->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => ['No se encontraron los productos seleccionados.'],
                ]);
            }

            $missing = collect($skus)->diff($products->keys());
            if ($missing->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'items' => ['Uno o más productos no existen: '.$missing->implode(', ').'.'],
                ]);
            }

            $subtotal = 0;
            $totalPieces = 0;
            $preparedItems = [];

            foreach ($data['items'] as $row) {
                $product = $products->get($row['sku']);
                if (! $product) {
                    continue;
                }

                if (! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => ["El producto \"{$product->name}\" ya no está disponible en la tienda."],
                    ]);
                }

                $qty = (int) $row['qty'];

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => ["Stock insuficiente para \"{$product->name}\" (disponibles: {$product->stock})."],
                    ]);
                }

                $product->decrement('stock', $qty);
                $base = (float) $product->price;

                // Descuento automático por volumen igual que en el detalle
                $unit = $qty >= 100
                    ? round($base * 0.75, 2)
                    : ($qty >= 50
                        ? round($base * 0.80, 2)
                        : ($qty >= 12 ? round($base * 0.86, 2) : $base));

                $lineTotal = round($unit * $qty, 2);
                $subtotal += $lineTotal;
                $totalPieces += $qty;

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'sku' => $product->sku,
                    'name' => $product->name,
                    'technique_label' => $product->technique_label.' • '.$product->subtitle,
                    'art' => $product->art,
                    'base_color' => $product->base_color,
                    'quantity' => $qty,
                    'unit_price' => $unit,
                    'line_total' => $lineTotal,
                    'stage_label' => 'En Cola de Prensa',
                ];
            }

            $discount = 0;
            $coupon = strtoupper(trim((string) ($data['coupon_code'] ?? '')));
            if ($coupon !== '' && $coupon !== 'MAYO2026' && $coupon !== 'SUBLI10') {
                throw ValidationException::withMessages([
                    'coupon_code' => ['El cupón no es válido. Revisa el código e inténtalo de nuevo.'],
                ]);
            }
            if ($coupon === 'MAYO2026' || $coupon === 'SUBLI10') {
                $discount = round($subtotal * 0.10, 2);
            } elseif ($totalPieces >= 12) {
                // Descuento adicional por volumen en carrito (>12 pzas)
                $discount = round($subtotal * 0.05, 2);
            }

            $afterDiscount = max(0, $subtotal - $discount);
            if ($data['payment_method'] === 'spei') {
                // 3% de descuento adicional por SPEI como en el diseño
                $discount += round($afterDiscount * 0.03, 2);
                $afterDiscount = max(0, $subtotal - $discount);
            }

            $shipping = ($data['shipping_method'] === 'envio' && $afterDiscount < 1800) ? 180.00 : 0.00;
            $total = round($afterDiscount + $shipping, 2);
            $tax = round($total * 0.16 / 1.16, 2);

            $folio = 'SUB-'.random_int(1000, 9999).'-'.Str::upper(Str::random(2));

            $order = Order::create([
                'user_id' => $request->user()?->id,
                'folio' => $folio,
                'status' => 'en_prensa',
                'step' => 2,
                'shipping_method' => $data['shipping_method'],
                'shipping_cost' => $shipping,
                'recipient_name' => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'shipping_address' => ($data['shipping_address'] ?? null) ?: 'Recolección Taller Centro, Torreón, Coahuila',
                'requires_invoice' => (bool) ($data['requires_invoice'] ?? false),
                'rfc' => $data['rfc'] ?? null,
                'razon_social' => $data['razon_social'] ?? null,
                'regimen_fiscal' => $data['regimen_fiscal'] ?? null,
                'uso_cfdi' => $data['uso_cfdi'] ?? null,
                'payment_method' => $data['payment_method'],
                'coupon_code' => $coupon ?: null,
                'discount_amount' => $discount,
                'subtotal' => $subtotal,
                'tax_amount' => $tax,
                'total' => $total,
                'notes' => $data['notes'] ?? null,
                'tracking_code' => 'SUB-TRK-'.random_int(10000, 99999),
                'estimated_delivery' => $data['shipping_method'] === 'recoleccion'
                    ? 'Mañana 11:30 AM en taller'
                    : '24 a 48 hrs hábiles',
            ]);

            foreach ($preparedItems as $item) {
                $order->items()->create($item);
            }

            return $order;
        });

        Cache::forever('catalog_version', (string) microtime(true));

        // Pago real con Stripe: solo para tarjeta y Mercado Pago.
        // SPEI y OXXO se quedan como antes (pago manual, sin pasarela).
        // El pedido queda en pendiente_pago hasta que Stripe
        // confirme el pago por webhook; ahi pasa a en_prensa.
        if (in_array($data['payment_method'], ['tarjeta', 'mercadopago'], true)) {
            $order->forceFill(['status' => 'pendiente_pago', 'step' => 1])->save();

            try {
                $paymentUrl = StripeController::createCheckoutUrl($order->fresh('items'));
            } catch (\Throwable $e) {
                return response()->json([
                    'message' => 'No se pudo abrir el pago con Stripe. Tu pedido quedo guardado como ' . $order->folio . ', intenta de nuevo.',
                ], 422);
            }

            return response()->json([
                'ok' => true,
                'folio' => $order->folio,
                'total' => (float) $order->total,
                'redirect' => $paymentUrl,
            ]);
        }

        return response()->json([
            'ok' => true,
            'folio' => $order->folio,
            'total' => (float) $order->total,
            'redirect' => $request->user() ? route('account') : route('catalog'),
        ]);
    }
}
