<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Pago;
use App\Models\Carrito;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Articulo;
use App\Models\ProveedoresProducto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index()
    {
        $pagos = Pago::with(['cliente', 'ventas.producto'])
            ->orderBy('fecha', 'desc')
            ->orderBy('ID', 'desc')
            ->paginate(10);
            
        return view('ventas.index', compact('pagos'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        $productos = Producto::where('stock', '>', 0)->get();
        $carrito = Carrito::with('producto')->get();
        
        return view('ventas.create', compact('clientes', 'productos', 'carrito'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        
        try {
            $validated = $request->validate([
                'cliente_ci' => 'required|exists:clientes,ci',
                'tipo_pago' => 'required|in:efectivo,qr,mixto,tarjeta',
                'items' => 'required|array|min:1',
                'items.*.producto_id' => 'required|exists:productos,id',
                'items.*.cantidad' => 'required|integer|min:1',
                'pagos_mixtos' => 'sometimes|required_if:tipo_pago,mixto|array'
            ]);

            // Generar número de recibo
            $recibo = 'REC' . date('Ymd') . str_pad(Pago::count() + 1, 3, '0', STR_PAD_LEFT);

            // Calcular total de la venta
            $totalVenta = 0;
            $ventasData = [];

            foreach ($validated['items'] as $item) {
                $producto = Producto::find($item['producto_id']);
                
                // Verificar stock
                if ($producto->stock < $item['cantidad']) {
                    throw new \Exception("Stock insuficiente para: {$producto->nombre}. Stock disponible: {$producto->stock}");
                }

                // Buscar artículos disponibles
                $articulosDisponibles = Articulo::whereIn('proveedores_producto_id', 
                    \App\Models\ProveedorProducto::where('producto_id', $item['producto_id'])
                        ->pluck('id')
                )->whereNotIn('codigo', function($query) {
                    $query->select('articulo_codigo')->from('ventas');
                })->limit($item['cantidad'])->get();

                if ($articulosDisponibles->count() < $item['cantidad']) {
                    throw new \Exception("No hay suficientes artículos disponibles para: {$producto->nombre}. Disponibles: {$articulosDisponibles->count()}, Solicitados: {$item['cantidad']}");
                }

                $subtotal = $producto->precio * $item['cantidad'];
                $totalVenta += $subtotal;

                // Preparar datos de venta para cada artículo
                foreach ($articulosDisponibles as $articulo) {
                    $ventasData[] = [
                        'producto_id' => $item['producto_id'],
                        'articulo_codigo' => $articulo->codigo,
                        'cliente_ci' => $validated['cliente_ci'],
                        'pago_id' => 0,
                        'precio' => $producto->precio,
                        'cantidad' => 1,
                    ];
                }

                // Actualizar stock del producto
                $producto->decrement('stock', $item['cantidad']);
            }

            // Crear pago
            $pago = Pago::create([
                'recibo' => $recibo,
                'fecha' => now()->toDateString(),
                'tipo_pago' => $validated['tipo_pago'],
                'total_pagado' => $totalVenta,
                'cliente_ci' => $validated['cliente_ci']
            ]);

            // Crear ventas
            foreach ($ventasData as $ventaData) {
                $ventaData['pago_id'] = $pago->ID;
                Venta::create($ventaData);
            }

            // Procesar pagos mixtos si aplica
            if ($validated['tipo_pago'] === 'mixto' && isset($validated['pagos_mixtos'])) {
                $totalMixto = 0;
                foreach ($validated['pagos_mixtos'] as $pagoMixto) {
                    DB::table('pagos_mixtos')->insert([
                        'tipo_pago' => $pagoMixto['tipo'],
                        'monto' => $pagoMixto['monto'],
                        'pago_id' => $pago->ID
                    ]);
                    $totalMixto += $pagoMixto['monto'];
                }

                if (abs($totalMixto - $totalVenta) > 0.01) {
                    throw new \Exception("El total de pagos mixtos no coincide con el total de la venta");
                }
            }

            // Limpiar carrito
            Carrito::truncate();

            DB::commit();

            return redirect()->route('ventas.show', $pago->ID)
                ->with('success', 'Venta registrada exitosamente. Recibo: ' . $recibo);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al registrar la venta: ' . $e->getMessage())
            ->withInput();
        }
    }

    public function show($id)
    {
        $pago = Pago::with(['ventas.producto', 'cliente', 'pagosMixtos'])->findOrFail($id);
        return view('ventas.show', compact('pago'));
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1'
        ]);

        $producto = Producto::find($validated['producto_id']);

        if ($producto->stock < $validated['cantidad']) {
            return back()->with('error', 'Stock insuficiente. Disponible: ' . $producto->stock);
        }

        // Buscar un artículo disponible para este producto
        $articuloDisponible = Articulo::whereIn('proveedores_producto_id', 
            \App\Models\ProveedorProducto::where('producto_id', $validated['producto_id'])
                ->pluck('id')
        )->whereNotIn('codigo', function($query) {
            $query->select('articulo_codigo')->from('ventas');
        })->first();

        if (!$articuloDisponible) {
            return back()->with('error', 'No hay artículos disponibles para: ' . $producto->nombre);
        }

        // Verificar si el producto ya está en el carrito
        $carritoExistente = Carrito::where('producto_id', $validated['producto_id'])->first();
        
        if ($carritoExistente) {
            // Verificar si hay más artículos disponibles para la cantidad adicional
            $articulosAdicionales = Articulo::whereIn('proveedores_producto_id', 
                \App\Models\ProveedorProducto::where('producto_id', $validated['producto_id'])
                    ->pluck('id')
            )->whereNotIn('codigo', function($query) {
                $query->select('articulo_codigo')->from('ventas');
            })->whereNotIn('codigo', function($query) use ($carritoExistente) {
                $query->select('articulo_codigo')->from('carritos')
                    ->where('id', '!=', $carritoExistente->id);
            })->limit($validated['cantidad'])->get();

            if ($articulosAdicionales->count() < $validated['cantidad']) {
                return back()->with('error', 'No hay suficientes artículos disponibles para la cantidad solicitada');
            }

            // Actualizar cantidad existente
            $carritoExistente->update([
                'cantidad' => $carritoExistente->cantidad + $validated['cantidad'],
                'precio' => $producto->precio
            ]);
        } else {
            // Verificar si hay artículos disponibles para la cantidad solicitada
            $articulosDisponibles = Articulo::whereIn('proveedores_producto_id', 
                \App\Models\ProveedorProducto::where('producto_id', $validated['producto_id'])
                    ->pluck('id')
            )->whereNotIn('codigo', function($query) {
                $query->select('articulo_codigo')->from('ventas');
            })->limit($validated['cantidad'])->get();

            if ($articulosDisponibles->count() < $validated['cantidad']) {
                return back()->with('error', 'No hay suficientes artículos disponibles. Disponibles: ' . $articulosDisponibles->count());
            }

            // Usar el primer artículo disponible para el carrito
            $primerArticulo = $articulosDisponibles->first();

            // Crear nuevo item en el carrito
            Carrito::create([
                'producto_id' => $validated['producto_id'],
                'articulo_codigo' => $primerArticulo->codigo,
                'cliente_ci' => '1122334', // Cliente temporal
                'precio' => $producto->precio,
                'cantidad' => $validated['cantidad']
            ]);
        }

        return back()->with('success', 'Producto agregado al carrito');
    }




    public function removeFromCart($id)
    {
        $carrito = Carrito::findOrFail($id);
        $carrito->delete();
        
        return back()->with('success', 'Producto removido del carrito');
    }

    public function clearCart()
    {
        Carrito::truncate();
        return back()->with('success', 'Carrito vaciado');
    }
}