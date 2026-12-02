<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public const STATUSES = [
        'pending_whatsapp' => 'Nuevo (WhatsApp)',
        'Nuevo' => 'Nuevo',
        'En preparación' => 'En preparación',
        'Listo' => 'Listo',
        'Entregado' => 'Entregado',
        'Cancelado' => 'Cancelado',
    ];

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Order::class);

        $status = (string) $request->query('status', '');
        $orders = Order::with('items')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => self::STATUSES,
            'currentStatus' => $status,
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('update', $order);

        $validated = $request->validate([
            'status' => ['required', 'in:pending_whatsapp,Nuevo,En preparación,Listo,Entregado,Cancelado'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $order->update([
            'status' => $validated['status'],
            'internal_notes' => $validated['internal_notes'] ?? null,
        ]);

        return back()->with('status', "Pedido {$order->order_number} actualizado.");
    }

    public function receipt(Order $order): View
    {
        Gate::authorize('view', $order);
        $order->load('items');

        return view('admin.orders.receipt', compact('order'));
    }
}
