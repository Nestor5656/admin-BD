@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
                    <h4 class="mb-sm-0">Editar Producto</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('productos.listar') }}">Productos</a></li>
                            <li class="breadcrumb-item active">Editar</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Editar Información del Producto</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('productos.actualizar', $producto->id) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nombre del Producto <span class="text-danger">*</span></label>
                                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $producto->nombre) }}" placeholder="Ingrese el nombre del producto" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Precio <span class="text-danger">*</span></label>
                                        <input type="number" name="precio" class="form-control" step="0.01" min="0" value="{{ old('precio', $producto->precio) }}" placeholder="0.00" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Stock <span class="text-danger">*</span></label>
                                        <input type="number" name="stock" class="form-control" min="0" value="{{ old('stock', $producto->stock) }}" placeholder="0" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Categoría <span class="text-danger">*</span></label>
                                        <select name="categoria_id" class="form-select" required>
                                            <option value="">Seleccione categoría</option>
                                            @foreach($categorias as $categoria)
                                                <option value="{{ $categoria->id }}" {{ $producto->categoria_id == $categoria->id ? 'selected' : '' }}>
                                                    {{ $categoria->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Proveedor <span class="text-danger">*</span></label>
                                        <select name="proveedore_id" class="form-select" required>
                                            <option value="">Seleccione proveedor</option>
                                            @foreach($proveedores as $proveedor)
                                                <option value="{{ $proveedor->id }}" {{ $proveedorProducto && $proveedorProducto->proveedore_id == $proveedor->id ? 'selected' : '' }}>
                                                    {{ $proveedor->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Marca <span class="text-danger">*</span></label>
                                        <select name="marca_id" class="form-select" required>
                                            <option value="">Seleccione marca</option>
                                            @foreach($marcas as $marca)
                                                <option value="{{ $marca->id }}" {{ $proveedorProducto && $proveedorProducto->marca_id == $marca->id ? 'selected' : '' }}>
                                                    {{ $marca->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Capacidad <span class="text-danger">*</span></label>
                                        <select name="capacidade_id" class="form-select" required>
                                            <option value="">Seleccione capacidad</option>
                                            @foreach($capacidades as $capacidad)
                                                <option value="{{ $capacidad->id }}" {{ $producto->capacidade_id == $capacidad->id ? 'selected' : '' }}>
                                                    {{ $capacidad->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Fecha de Compra <span class="text-danger">*</span></label>
                                        <input type="date" name="fecha_compra" class="form-control" value="{{ old('fecha_compra', $proveedorProducto ? $proveedorProducto->fecha_compra : '') }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="hstack gap-2 justify-content-end">
                                        <a href="{{ route('productos.listar') }}" class="btn btn-light">Cancelar</a>
                                        <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection