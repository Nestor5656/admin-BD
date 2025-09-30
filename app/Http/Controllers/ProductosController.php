<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Proveedor;
use App\Models\Capacidad;
use App\Models\ProveedorProducto;
use App\Models\Marca;

class ProductosController extends Controller
{
    /**
     * Mostrar lista de productos
     */
    public function index()
    {
        // Cargar productos con relaciones existentes
        $productos = Producto::with([
            'categoria',
            'capacidade',
            'proveedores_productos.proveedor',
            'proveedores_productos.marca'
        ])->get();

        $categorias = Categoria::all();
        $proveedores = Proveedor::all();
        $capacidades = Capacidad::all();
        $marcas = Marca::all();

        return view('productos.listar', compact(
            'productos',
            'categorias',
            'proveedores',
            'capacidades',
            'marcas'
        ));
    }

    /**
     * Guardar nuevo producto (desde modal)
     */
    public function store(Request $request)
    {
        // Validar datos
        $request->validate([
            'nombre' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'precio' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'capacidade_id' => 'required|exists:capacidades,id',
            'proveedore_id' => 'required|exists:proveedores,id',
            'marca_id' => 'required|exists:marcas,id',
            'fecha_compra' => 'required|date'
        ]);

        try {
            // Crear el producto incluyendo capacidade_id
            $producto = Producto::create([
                'nombre' => $request->nombre,
                'stock' => $request->stock,
                'precio' => $request->precio,
                'categoria_id' => $request->categoria_id,
                'capacidade_id' => $request->capacidade_id,
            ]);

            // Crear la relación con el proveedor en la tabla intermedia
            ProveedorProducto::create([
                'proveedore_id' => $request->proveedore_id,
                'producto_id' => $producto->id,
                'cantidad' => $request->stock,
                'precio' => $request->precio,
                'fecha_compra' => $request->fecha_compra,
                'capacidade_id' => $request->capacidade_id,
                'marca_id' => $request->marca_id
            ]);

            return redirect()->route('productos.listar')->with('success', 'Producto registrado correctamente');

        } catch (\Exception $e) {
            return redirect()->route('productos.listar')
                ->with('error', 'Error al registrar el producto: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        $producto = Producto::with(['proveedores_productos'])->findOrFail($id);
        $categorias = Categoria::all();
        $proveedores = Proveedor::all();
        $capacidades = Capacidad::all();
        $marcas = Marca::all();

        // Obtener el primer proveedor_producto relacionado
        $proveedorProducto = $producto->proveedores_productos->first();

        return view('productos.editar', compact(
            'producto',
            'categorias',
            'proveedores',
            'capacidades',
            'marcas',
            'proveedorProducto'
        ));
    }

    /**
     * Actualizar producto
     */
    public function update(Request $request, $id)
    {
        // Validar datos
        $request->validate([
            'nombre' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'precio' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'capacidade_id' => 'required|exists:capacidades,id',
            'proveedore_id' => 'required|exists:proveedores,id',
            'marca_id' => 'required|exists:marcas,id',
            'fecha_compra' => 'required|date'
        ]);

        try {
            // Actualizar el producto
            $producto = Producto::findOrFail($id);
            $producto->update([
                'nombre' => $request->nombre,
                'stock' => $request->stock,
                'precio' => $request->precio,
                'categoria_id' => $request->categoria_id,
                'capacidade_id' => $request->capacidade_id,
            ]);

            // Actualizar la relación con el proveedor
            $proveedorProducto = ProveedorProducto::where('producto_id', $id)->first();
            if ($proveedorProducto) {
                $proveedorProducto->update([
                    'proveedore_id' => $request->proveedore_id,
                    'cantidad' => $request->stock,
                    'precio' => $request->precio,
                    'fecha_compra' => $request->fecha_compra,
                    'capacidade_id' => $request->capacidade_id,
                    'marca_id' => $request->marca_id
                ]);
            }

            return redirect()->route('productos.listar')->with('success', 'Producto actualizado correctamente');

        } catch (\Exception $e) {
            return redirect()->route('productos.listar')
                ->with('error', 'Error al actualizar el producto: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar producto
     */
    public function destroy($id)
    {
        try {
            // Eliminar primero las relaciones en proveedores_productos
            ProveedorProducto::where('producto_id', $id)->delete();
            
            // Eliminar el producto
            $producto = Producto::findOrFail($id);
            $producto->delete();

            return redirect()->route('productos.listar')->with('success', 'Producto eliminado correctamente');

        } catch (\Exception $e) {
            return redirect()->route('productos.listar')
                ->with('error', 'Error al eliminar el producto: ' . $e->getMessage());
        }
    }
}