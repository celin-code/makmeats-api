<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Dispatch;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'pending_orders' => Order::where('status', 'pendiente')->count(),

            'scheduled_dispatches' => Dispatch::where('status', 'programado')->count(),

            'dispatches_on_route' => Dispatch::where('status', 'en_ruta')->count(),

            'delivered_orders' => Order::where('status', 'entregado')->count(),
        ]);
    }
}