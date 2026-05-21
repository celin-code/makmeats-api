<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\RouteStop;
use App\Models\Dispatch;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreRouteRequest;
use App\Http\Requests\UpdateRouteStopRequest;

class RouteController extends Controller
{
    public function showByDispatch(Dispatch $dispatch)
    {
        return response()->json(
            $dispatch->load([
                'orders.customer',
                'route.stops.order.customer'
            ])
        );
    }

    public function store(StoreRouteRequest $request, Dispatch $dispatch)
    {
        DB::beginTransaction();

        try {

            if ($dispatch->route) {
                return response()->json([
                    'message' => 'EL DESPACHO YA TIENE UNA RUTA CREADA'
                ], 422);
            }

            $route = Route::create([
                'dispatch_id' => $dispatch->id,
            ]);

            foreach ($request->stops as $stop) {

                $belongsToDispatch = $dispatch->orders()
                    ->where('orders.id', $stop['order_id'])
                    ->exists();

                if (!$belongsToDispatch) {
                    return response()->json([
                        'message' => 'EL PEDIDO #' . $stop['order_id'] . ' NO PERTENECE A ESTE DESPACHO'
                    ], 422);
                }

                RouteStop::create([
                    'route_id' => $route->id,
                    'order_id' => $stop['order_id'],
                    'delivery_order' => $stop['delivery_order'],
                    'status' => 'pendiente',
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'RUTA CREADA CORRECTAMENTE',
                'data' => $route->load('stops.order.customer')
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'ERROR AL CREAR RUTA',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateStop(
        UpdateRouteStopRequest $request,
        Route $route,
        RouteStop $stop
    ) {
        if ($stop->route_id !== $route->id) {
            return response()->json([
                'message' => 'LA PARADA NO PERTENECE A ESTA RUTA'
            ], 422);
        }

        $stop->update($request->validated());

        $route->load('stops');

        $allDelivered = $route->stops()
            ->where('status', '!=', 'entregado')
            ->count() === 0;

        if ($allDelivered) {
            $route->dispatch->update([
                'status' => 'finalizado'
            ]);
        }

        return response()->json([
            'message' => 'PARADA ACTUALIZADA CORRECTAMENTE',
            'data' => $stop->load('order.customer')
        ]);

        if ($request->status === 'entregado') {

             $stop->order->update([
            'status' => 'entregado',
        ]);
        }

        if ($request->status === 'no_entregado') {

            $stop->order->update([
           'status' => 'en_ruta',
        ]);
        }
    }
}