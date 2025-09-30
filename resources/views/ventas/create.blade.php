@extends('layouts.app')

@section('title', 'Nueva Venta - Sistema de Gestión')

@section('styles')
<style>
    .product-card {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
    }
    .product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .cart-item {
        border-left: 3px solid #405189;
    }
    .stock-badge {
        position: absolute;
        top: 10px;
        right: 10px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Nueva Venta</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Ventas</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('ventas.index') }}">Lista de Ventas</a></li>
                        <li class="breadcrumb-item active">Nueva Venta</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <!-- Productos Disponibles -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Productos Disponibles</h4>
                        <div class="flex-shrink-0">
                            <span class="text-muted">Total: {{ $productos->count() }} productos</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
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
                        @forelse($productos as $producto)
                        <div class="col-xl-4 col-md-6">
                            <div class="card product-card mb-3">
                                <div class="card-body">
                                    <span class="badge stock-badge bg-{{ $producto->stock > 10 ? 'success' : ($producto->stock > 0 ? 'warning' : 'danger') }}">
                                        Stock: {{ $producto->stock }}
                                    </span>
                                    
                                    <h6 class="card-title mb-1">{{ Str::limit($producto->nombre, 40) }}</h6>
                                    <p class="text-muted mb-2 fs-12">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</p>
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="text-primary mb-0">Bs. {{ number_format($producto->precio, 2) }}</h5>
                                    </div>

                                    @if($producto->stock > 0)
                                    <form action="{{ route('ventas.addToCart') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                        <div class="row g-2">
                                            <div class="col-7">
                                                <input type="number" name="cantidad" class="form-control form-control-sm" 
                                                       value="1" min="1" max="{{ $producto->stock }}" 
                                                       placeholder="Cantidad">
                                            </div>
                                            <div class="col-5">
                                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                                    <i class="ri-shopping-cart-2-line align-middle"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    @else
                                    <button class="btn btn-secondary btn-sm w-100" disabled>
                                        <i class="ri-close-line align-middle"></i> Sin Stock
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="text-center py-4">
                                <i class="ri-shopping-bag-line display-4 text-muted"></i>
                                <h5 class="mt-2 text-muted">No hay productos disponibles</h5>
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Carrito de Compras -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Carrito de Compras</h4>
                        @if($carrito->count() > 0)
                        <form action="{{ route('ventas.clearCart') }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('¿Está seguro de vaciar el carrito?')">
                                <i class="ri-delete-bin-line align-middle"></i> Vaciar
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if($carrito->count() > 0)
                    <form action="{{ route('ventas.store') }}" method="POST" id="ventaForm">
                        @csrf
                        
                        <!-- Selección de Cliente -->
                        <div class="mb-3">
                            <label for="cliente_ci" class="form-label">Cliente <span class="text-danger">*</span></label>
                            <select name="cliente_ci" id="cliente_ci" class="form-select" required>
                                <option value="">Seleccionar Cliente</option>
                                @foreach($clientes as $cliente)
                                <option value="{{ $cliente->ci }}">
                                    {{ $cliente->nombres }} {{ $cliente->apellido_paterno }} - {{ $cliente->ci }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Items del Carrito -->
                        <div class="mb-3">
                            <label class="form-label">Productos en Carrito</label>
                            <div class="table-responsive">
                                <table class="table table-sm table-borderless">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th class="text-center">Cant</th>
                                            <th class="text-end">Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $total = 0; @endphp
                                        @foreach($carrito as $item)
                                        @php 
                                            $subtotal = $item->precio * $item->cantidad;
                                            $total += $subtotal;
                                        @endphp
                                        <tr class="cart-item">
                                            <td>
                                                <h6 class="mb-0 fs-13">{{ $item->producto->nombre }}</h6>
                                                <small class="text-muted">Bs. {{ number_format($item->precio, 2) }} c/u</small>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary rounded-pill">{{ $item->cantidad }}</span>
                                            </td>
                                            <td class="text-end">
                                                <span class="fw-semibold">Bs. {{ number_format($subtotal, 2) }}</span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('ventas.removeFromCart', $item->id) }}" 
                                                   class="btn btn-sm btn-soft-danger"
                                                   onclick="return confirm('¿Remover producto del carrito?')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <input type="hidden" name="items[{{ $loop->index }}][producto_id]" value="{{ $item->producto_id }}">
                                        <input type="hidden" name="items[{{ $loop->index }}][cantidad]" value="{{ $item->cantidad }}">
                                        @endforeach
                                    </tbody>
                                    <tfoot class="border-top">
                                        <tr>
                                            <td colspan="2" class="text-end"><strong>Total:</strong></td>
                                            <td colspan="2" class="text-end">
                                                <h5 class="text-success mb-0">Bs. {{ number_format($total, 2) }}</h5>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- Tipo de Pago -->
                        <div class="mb-3">
                            <label for="tipo_pago" class="form-label">Tipo de Pago <span class="text-danger">*</span></label>
                            <select name="tipo_pago" id="tipo_pago" class="form-select" required>
                                <option value="efectivo">Efectivo</option>
                                <option value="tarjeta">Tarjeta</option>
                                <option value="qr">QR</option>
                                <option value="mixto">Mixto</option>
                            </select>
                        </div>

                        <!-- Pagos Mixtos -->
                        <div id="pagosMixtos" style="display: none;">
                            <label class="form-label">Pagos Mixtos</label>
                            <div id="pagosMixtosContainer" class="mb-2"></div>
                            <button type="button" class="btn btn-sm btn-soft-secondary w-100" onclick="agregarPagoMixto()">
                                <i class="ri-add-line align-middle"></i> Agregar Pago
                            </button>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="ri-check-double-line align-middle me-1"></i> Finalizar Venta
                            </button>
                            <a href="{{ route('ventas.index') }}" class="btn btn-light">
                                <i class="ri-arrow-left-line align-middle me-1"></i> Volver
                            </a>
                        </div>
                    </form>
                    @else
                    <div class="text-center py-5">
                        <i class="ri-shopping-cart-2-line display-4 text-muted"></i>
                        <h5 class="mt-3 text-muted">Carrito Vacío</h5>
                        <p class="text-muted">Agrega productos desde el catálogo</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Control de pagos mixtos
    document.getElementById('tipo_pago').addEventListener('change', function() {
        const divMixtos = document.getElementById('pagosMixtos');
        const container = document.getElementById('pagosMixtosContainer');
        
        if (this.value === 'mixto') {
            divMixtos.style.display = 'block';
            if (container.children.length === 0) {
                agregarPagoMixto();
            }
        } else {
            divMixtos.style.display = 'none';
            container.innerHTML = '';
        }
    });

    let pagoMixtoCount = 0;

    function agregarPagoMixto() {
        const container = document.getElementById('pagosMixtosContainer');
        const div = document.createElement('div');
        div.className = 'row g-2 mb-2';
        div.innerHTML = `
            <div class="col-5">
                <select name="pagos_mixtos[${pagoMixtoCount}][tipo]" class="form-select form-select-sm" required>
                    <option value="efectivo">Efectivo</option>
                    <option value="tarjeta">Tarjeta</option>
                    <option value="qr">QR</option>
                </select>
            </div>
            <div class="col-5">
                <input type="number" name="pagos_mixtos[${pagoMixtoCount}][monto]" 
                       class="form-control form-control-sm" placeholder="Monto" 
                       step="0.01" min="0.01" required>
            </div>
            <div class="col-2">
                <button type="button" class="btn btn-sm btn-danger w-100" 
                        onclick="this.parentElement.parentElement.remove()">
                    <i class="ri-close-line"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
        pagoMixtoCount++;
    }

    // Validación del formulario
    document.getElementById('ventaForm')?.addEventListener('submit', function(e) {
        const cliente = document.getElementById('cliente_ci').value;
        if (!cliente) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Cliente Requerido',
                text: 'Por favor seleccione un cliente para continuar',
                confirmButtonColor: '#405189'
            });
        }
    });
</script>
@endsection