<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Checkout\Session as CheckoutSession;
use Stripe\Stripe;
use Stripe\Webhook;

class StripeController extends Controller
{
    /**
     * Crea la sesion de pago en Stripe Checkout para un pedido
     * y devuelve la URL a la que hay que redirigir al cliente.
     * Stripe cobra en centavos, por eso el total se multiplica por 100.
     */
    public static function createCheckoutUrl(Order $order): string
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $lineItems = $order->items->map(fn ($item) => [
            'price_data' => [
                'currency' => 'mxn',
                'unit_amount' => (int) round((float) $item->unit_price * 100),
                'product_data' => ['name' => $item->name],
            ],
            'quantity' => (int) $item->quantity,
        ])->all();

        if ((float) $order->shipping_cost > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'mxn',
                    'unit_amount' => (int) round((float) $order->shipping_cost * 100),
                    'product_data' => ['name' => 'Envío a domicilio'],
                ],
                'quantity' => 1,
            ];
        }

        $session = CheckoutSession::create([
            'mode' => 'payment',
            'line_items' => $lineItems,
            'customer_email' => $order->user?->email,
            'client_reference_id' => $order->folio,
            'success_url' => route('stripe.success', ['folio' => $order->folio]) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe.cancel', ['folio' => $order->folio]),
        ]);

        $order->forceFill(['stripe_session_id' => $session->id])->save();

        return $session->url;
    }

    /**
     * Stripe regresa aqui cuando el pago fue aprobado.
     * Se verifica la sesion en Stripe antes de marcar el pedido,
     * por si el webhook no llego todavia.
     */
    public function success(Request $request)
    {
        $order = Order::where('folio', $request->query('folio'))->first();

        if ($order && $request->query('session_id')) {
            Stripe::setApiKey(config('services.stripe.secret'));

            $session = CheckoutSession::retrieve($request->query('session_id'));

            if ($session->payment_status === 'paid') {
                $this->markPaid($order);
            }
        }

        return redirect()->route('account')
            ->with('status', 'Pago recibido para el pedido ' . $request->query('folio') . '. Ya puedes verlo en tu cuenta.');
    }

    public function cancel(Request $request)
    {
        return redirect()->route('account')
            ->with('status', 'El pago del pedido ' . $request->query('folio') . ' se cancelo. Tu pedido sigue en pendiente, puedes intentarlo de nuevo desde el carrito.');
    }

    /**
     * Webhook de Stripe: cuando el pago se completa, Stripe avisa
     * aqui y se marca el pedido como pagado.
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook');

        try {
            $event = $secret
                ? Webhook::constructEvent($payload, $signature, $secret)
                : json_decode($payload);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false], 400);
        }

        if (($event->type ?? null) === 'checkout.session.completed') {
            $session = $event->data->object;
            $order = Order::where('folio', $session->client_reference_id ?? null)->first();

            if ($order && ($session->payment_status ?? null) === 'paid') {
                $this->markPaid($order);
            }
        }

        return response()->json(['ok' => true]);
    }

    protected function markPaid(Order $order): void
    {
        $order->forceFill([
            'status' => 'en_prensa',
            'step' => 2,
            'payment_status' => 'approved',
            'paid_at' => now(),
        ])->save();
    }
}
