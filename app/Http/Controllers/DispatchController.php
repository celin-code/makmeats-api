<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Dispatch;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreDispatchRequest;
use App\Http\Requests\UpdateDispatchStatusRequest;

class DispatchController extends Controller
{
    public function index()
    {
        $dispatches = Dispatch::with('orders.customer')->get();

        return response()->json($dispatches);
    }

    public function store(StoreDispatchRequest $request)
    {
        DB::beginTransaction();

        try {

            $dispatch = Dispatch::create([
                'code' => $request->code,
                'dispatch_date' => $request->dispatch_date,
                'vehicle' => $request->vehicle,
                'driver' => $request->driver,
                'status' => 'programado',
            ]);

            foreach ($request->orders as $orderId) {

                $order = Order::findOrFail($orderId);

                // VALIDAR ESTADO DEL PEDIDO
                if (!in_array($order->status, [
                    'pendiente',
                    'preparado'
                ])) {

                    return response()->json([
                        'message' => 'EL PEDIDO #' . $order->id . ' NO PUEDE AGREGARSE AL DESPACHO'
                    ], 422);
                }

                // AGREGAR PEDIDO AL DESPACHO
                $dispatch->orders()->attach($order->id);

                // ACTUALIZAR ESTADO DEL PEDIDO
                $order->update([
                    'status' => 'asignado_a_despacho'
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'DESPACHO CREADO CORRECTAMENTE',
                'data' => $dispatch->load('orders')
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'ERROR AL CREAR DESPACHO',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Dispatch $dispatch)
    {
        return response()->json(
            $dispatch->load('orders')
        );
    }

    public function updateStatus(
        UpdateDispatchStatusRequest $request,
        Dispatch $dispatch
    ) {

        $dispatch->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'ESTADO ACTUALIZADO CORRECTAMENTE',
            'data' => $dispatch
        ]);
    }
}