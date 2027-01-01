<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = $data['from'] ?? now()->startOfMonth()->toDateString();
        $to = $data['to'] ?? now()->toDateString();

        $orders = Order::where('status', 'paid')
            ->whereDate('ordered_on', '>=', $from)
            ->whereDate('ordered_on', '<=', $to);

        $daily = (clone $orders)
            ->selectRaw('ordered_on, SUM(total) AS income')
            ->groupBy('ordered_on')
            ->orderBy('ordered_on')
            ->get();

        $topProducts = OrderItem::query()
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereIn('order_id', (clone $orders)->select('id'))
            ->groupBy('products.id', 'products.name')
            ->select('products.name')
            ->selectRaw('SUM(order_items.quantity) AS sold')
            ->orderByDesc('sold')
            ->limit(5)
            ->get();

        return view('reports.sales', [
            'from' => $from,
            'to' => $to,
            'orderCount' => (clone $orders)->count(),
            'income' => (clone $orders)->sum('total'),
            'labels' => $daily->map(fn ($row) => $row->ordered_on->format('d-m')),
            'values' => $daily->map(fn ($row) => (int) $row->income),
            'topProducts' => $topProducts,
        ]);
    }
}
