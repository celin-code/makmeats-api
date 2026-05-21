<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with([
            'customer',
            'products'
        ])->get();

        return response()->json($orders);
    }

    public function store(StoreOrderRequest $request)
    {
        DB::beginTransaction();

        try {

            $total = 0;

            $order = Order::create([
                'customer_id' => $request->customer_id,
                'order_date' => $request->order_date,
                'estimated_delivery_date' => $request->estimated_delivery_date,
                'status' => 'pendiente',
                'total' => 0,
            ]);

            foreach ($request->products as $item) {

                $product = Product::findOrFail($item['product_id']);

                // VALIDAR STOCK
                if ($item['quantity'] > $product->stock) {

                    return response()->json([
                        'message' => 'Stock insuficiente para el producto: ' . $product->name
                    ], 422);
                }

                $subtotal = $product->price * $item['quantity'];

                $total += $subtotal;

                // GUARDAR EN TABLA PIVOTE
                $order->products()->attach($product->id, [
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                // DESCONTAR STOCK
                $product->decrement('stock', $item['quantity']);
            }

            // ACTUALIZAR TOTAL
            $order->update([
                'total' => $total
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Pedido creado correctamente',
                'data' => $order->load([
                    'customer',
                    'products'
                ])
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Error al crear pedido',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Order $order)
    {
        return response()->json(
            $order->load([
                'customer',
                'products'
            ])
        );
    }

    public function updateStatus(
        UpdateOrderStatusRequest $request,
        Order $order
    ) {

        $order->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'Estado actualizado correctamente',
            'data' => $order
        ]);
    }
}