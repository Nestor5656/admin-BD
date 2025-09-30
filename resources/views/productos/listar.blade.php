@extends('layouts.app')

@section('title', 'Lista de Productos')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
                    <h4 class="mb-sm-0">Productos</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Ecommerce</a></li>
                            <li class="breadcrumb-item active">Productos</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Mostrar mensajes de éxito/error -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ri-check-line me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="ri-error-warning-line me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-xl-12">
                <div>
                    <div class="card">
                        <div class="card-header border-0">
                            <div class="row g-4">
                                <div class="col-sm-auto">
                                    <div>
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#registrarProductoModal">
                                            <i class="ri-add-line align-bottom me-1"></i>
                                            Registrar producto
                                        </button>
                                    </div>
                                </div>
                                <div class="col-sm">
                                    <div class="d-flex justify-content-sm-end">
                                        <div class="search-box ms-2">
                                            <input type="text" class="form-control" id="searchProductList" placeholder="Buscar productos...">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            @if($productos->count() > 0)
                                <table class="table table-striped table-nowrap align-middle mb-0">
                                    <thead>
                                        <tr class="text-center">
                                            <th>ID</th>
                                            <th>Producto</th>
                                            <th>Categoría</th>
                                            <th>Proveedor</th>
                                            <th>Marca</th>
                                            <th>Capacidad</th>
                                            <th>Stock</th>
                                            <th>Precio</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($productos as $producto)
                                        <tr class="text-center">
                                            <td>{{ $producto->id }}</td>
                                            <td>{{ $producto->nombre }}</td>
                                            <td>{{ $producto->categoria->nombre ?? 'N/A' }}</td>
                                            <td>
                                                @if($producto->proveedores_productos->count() > 0)
                                                    @foreach($producto->proveedores_productos as $pp)
                                                        {{ $pp->proveedor->nombre ?? 'N/A' }}<br>
                                                    @endforeach
                                                @else
                                                    Sin proveedor
                                                @endif
                                            </td>
                                            <td>
                                                @if($producto->proveedores_productos->count() > 0)
                                                    @foreach($producto->proveedores_productos as $pp)
                                                        {{ $pp->marca->nombre ?? 'N/A' }}<br>
                                                    @endforeach
                                                @else
                                                    Sin marca
                                                @endif
                                            </td>
                                            <td>
                                                {{ $producto->capacidade->nombre ?? 'N/A' }}
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $producto->stock > 10 ? 'success' : ($producto->stock > 0 ? 'warning' : 'danger') }}">
                                                    {{ $producto->stock }}
                                                </span>
                                            </td>
                                            <td>${{ number_format($producto->precio, 2) }}</td>
                                            <td>
                                                <a href="{{ route('productos.editar', $producto->id) }}" class="btn btn-soft-warning waves-effect waves-light material-shadow-none btn-sm">
                                                    <i class="ri-edit-line"></i> Editar
                                                </a>
                                                <button type="button" class="btn btn-soft-danger waves-effect waves-light material-shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#eliminarProductoModal{{ $producto->id }}">
                                                    <i class="ri-delete-bin-line"></i> Eliminar
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Modal de Eliminación para cada producto -->
                                        <div class="modal fade" id="eliminarProductoModal{{ $producto->id }}" tabindex="-1" aria-labelledby="eliminarProductoModalLabel{{ $producto->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="eliminarProductoModalLabel{{ $producto->id }}">Confirmar Eliminación</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="text-center">
                                                            <i class="ri-alert-line text-danger display-4"></i>
                                                            <h5 class="mt-3">¿Estás seguro de eliminar este producto?</h5>
                                                            <p class="text-muted">Producto: <strong>{{ $producto->nombre }}</strong></p>
                                                            <p class="text-muted">Esta acción no se puede deshacer.</p>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                                                        <form action="{{ route('productos.eliminar', $producto->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Sí, Eliminar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="text-center py-4">
                                    <i class="ri-inbox-line display-4 text-muted"></i>
                                    <h5 class="mt-2">No hay productos registrados</h5>
                                    <p class="text-muted">Comienza registrando tu primer producto.</p>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registrarProductoModal">
                                        Registrar Producto
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Registrar Producto (se mantiene igual) -->
<div class="modal fade" id="registrarProductoModal" tabindex="-1" aria-labelledby="registrarProductoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="registrarProductoModalLabel">Registrar Nuevo Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('productos.guardar') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nombre del Producto <span class="text-danger">*</span></label>
                                <input type="text" name="nombre" class="form-control" placeholder="Ingrese el nombre del producto" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Precio <span class="text-danger">*</span></label>
                                <input type="number" name="precio" class="form-control" step="0.01" min="0" placeholder="0.00" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Stock <span class="text-danger">*</span></label>
                                <input type="number" name="stock" class="form-control" min="0" placeholder="0" required>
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
                                        <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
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
                                        <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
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
                                        <option value="{{ $marca->id }}">{{ $marca->nombre }}</option>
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
                                        <option value="{{ $capacidad->id }}">{{ $capacidad->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Fecha de Compra <span class="text-danger">*</span></label>
                                <input type="date" name="fecha_compra" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Registrar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Búsqueda en tiempo real
        const searchInput = document.getElementById('searchProductList');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }

        // Limpiar formulario cuando se cierra el modal
        const modal = document.getElementById('registrarProductoModal');
        if (modal) {
            modal.addEventListener('hidden.bs.modal', function () {
                const form = this.querySelector('form');
                if (form) {
                    form.reset();
                }
            });
        }

        // Mostrar mensajes de validación en el modal
        @if($errors->any())
            const modalInstance = new bootstrap.Modal(document.getElementById('registrarProductoModal'));
            modalInstance.show();
        @endif
    });
</script>
@endsection