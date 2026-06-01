<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Venta;

class VentaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'producto_id'=>'required',
            'cantidad'=>'required|integer|min:1'
        ]);

        $producto = Producto::findOrFail(
            $request->producto_id
        );

        if($producto->stock < $request->cantidad)
        {
            return response()->json([
                'mensaje'=>'Stock insuficiente'
            ],400);
        }

        $total =
            $producto->precio *
            $request->cantidad;

        $venta = Venta::create([
            'producto_id'=>$producto->id,
            'cantidad'=>$request->cantidad,
            'total'=>$total
        ]);

        $producto->stock -=
            $request->cantidad;

        $producto->save();

        return response()->json([
            'mensaje'=>'Venta registrada',
            'venta'=>$venta
        ]);
    }

    public function index()
    {
        return Venta::with('producto')->get();
    }
}
