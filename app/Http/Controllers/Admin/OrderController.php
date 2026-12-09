<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public const STATUSES = [
        'pendiente_pago' => ['Pendiente de pago', 1],
        'en_prensa' => ['En Prensa Térmica', 3],
        'revision_cmyk' => ['Revisión CMYK', 2],
        'control_calidad' => ['Control de Calidad', 4],
        'en_ruta' => ['En Ruta de Envío', 5],
        'entregado' => ['Entregado', 5],
    ];

    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');

        $query = Order::query()->with(['user', 'items'])->latest();
        if ($status !== 'all' && array_key_exists($status, self::STATUSES)) {
            $query->where('status', $status);
        }

        return view('admin.orders.index', [
            'orders' => $query->get(),
            'status' => $status,
            'statuses' => self::STATUSES,
            'totalSales' => Order::sum('total'),
            'totalOrders' => Order::count(),
            'totalPieces' => \App\Models\OrderItem::sum('quantity'),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(self::STATUSES))],
        ]);

        [, $step] = self::STATUSES[$data['status']];
        $order->update([
            'status' => $data['status'],
            'step' => $step,
        ]);

        return back()->with('admin_status', "Pedido #{$order->folio} actualizado.");
    }
}
