@extends('layouts.app')

@section('title', 'Detalle de Venta - Sistema de Gestión')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Detalle de Venta</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Ventas</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('ventas.index') }}">Lista de Ventas</a></li>
                        <li class="breadcrumb-item active">Detalle</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Recibo: {{ $pago->recibo }}</h4>
                        <div class="flex-shrink-0">
                            <button onclick="window.print()" class="btn btn-primary">
                                <i class="ri-printer-line align-middle me-1"></i> Imprimir
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Información del Cliente y Venta -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <h6 class="mb-3 text-uppercase border-bottom pb-2">Información del Cliente</h6>
                                <div class="mb-2">
                                    <strong>Nombre:</strong> 
                                    {{ $pago->cliente->nombres }} {{ $pago->cliente->apellido_paterno }} {{ $pago->cliente->apellido_materno }}
                                </div>
                                <div class="mb-2">
                                    <strong>CI:</strong> {{ $pago->cliente->ci }}
                                </div>
                                <div class="mb-2">
                                    <strong>NIT:</strong> {{ $pago->cliente->NIT ?? 'N/A' }}
                                </div>
                                <div class="mb-2">
                                    <strong>Teléfono:</strong> {{ $pago->cliente->telefono ?? 'N/A' }}
                                </div>
                                <div>
                                    <strong>Celular:</strong> {{ $pago->cliente->celular }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <h6 class="mb-3 text-uppercase border-bottom pb-2">Información de la Venta</h6>
                                <div class="mb-2">
                                    <strong>Fecha:</strong> {{ \Carbon\Carbon::parse($pago->fecha)->format('d/m/Y') }}
                                </div>
                                <div class="mb-2">
                                    <strong>Recibo:</strong> {{ $pago->recibo }}
                                </div>
                                <div class="mb-2">
                                    <strong>Tipo Pago:</strong>
                                    <span class="badge bg-{{ $pago->tipo_pago == 'efectivo' ? 'success' : ($pago->tipo_pago == 'tarjeta' ? 'primary' : ($pago->tipo_pago == 'qr' ? 'info' : 'warning')) }}">
                                        {{ ucfirst($pago->tipo_pago) }}
                                    </span>
                                </div>
                                <div>
                                    <strong>Total:</strong>
                                    <h4 class="text-success mb-0">Bs. {{ number_format($pago->total_pagado, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detalle de Productos -->
                    <h6 class="mb-3 text-uppercase">Detalle de Productos</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-end">Precio Unit.</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-center">Artículo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pago->ventas as $venta)
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-0">{{ $venta->producto->nombre }}</h6>
                                            <small class="text-muted">{{ $venta->producto->categoria->nombre ?? '' }}</small>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary rounded-pill">{{ $venta->cantidad }}</span>
                                    </td>
                                    <td class="text-end">Bs. {{ number_format($venta->precio, 2) }}</td>
                                    <td class="text-end">Bs. {{ number_format($venta->precio * $venta->cantidad, 2) }}</td>
                                    <td class="text-center">
                                        <code>{{ $venta->articulo_codigo }}</code>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td colspan="2" class="text-end">
                                        <h5 class="text-success mb-0">Bs. {{ number_format($pago->total_pagado, 2) }}</h5>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Pagos Mixtos -->
                    @if($pago->tipo_pago === 'mixto' && $pago->pagosMixtos->count() > 0)
                    <div class="mt-4">
                        <h6 class="mb-3 text-uppercase">Desglose de Pagos Mixtos</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tipo de Pago</th>
                                        <th class="text-end">Monto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pago->pagosMixtos as $pagoMixto)
                                    <tr>
                                        <td>
                                            <span class="badge bg-{{ $pagoMixto->tipo_pago == 'efectivo' ? 'success' : ($pagoMixto->tipo_pago == 'tarjeta' ? 'primary' : 'info') }}">
                                                {{ ucfirst($pagoMixto->tipo_pago) }}
                                            </span>
                                        </td>
                                        <td class="text-end">Bs. {{ number_format($pagoMixto->monto, 2) }}</td>
                                    </tr>
                                    @endforeach
                                    <tr class="table-light">
                                        <td class="text-end"><strong>Total:</strong></td>
                                        <td class="text-end">
                                            <strong>Bs. {{ number_format($pago->total_pagado, 2) }}</strong>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('ventas.index') }}" class="btn btn-light">
                            <i class="ri-arrow-left-line align-middle me-1"></i> Volver a Ventas
                        </a>
                        <div>
                            <button onclick="window.print()" class="btn btn-primary me-2">
                                <i class="ri-printer-line align-middle me-1"></i> Imprimir
                            </button>
                            <a href="{{ route('ventas.create') }}" class="btn btn-success">
                                <i class="ri-add-line align-middle me-1"></i> Nueva Venta
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Inicializar tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
@endsection