@extends('layouts.app')

@section('title', 'Ventas - Sistema de Gestión')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Gestión de Ventas</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Ventas</a></li>
                        <li class="breadcrumb-item active">Lista de Ventas</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Lista de Ventas Registradas</h4>
                        <a href="{{ route('ventas.create') }}" class="btn btn-primary">
                            <i class="ri-add-line align-middle me-1"></i> Nueva Venta
                        </a>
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

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th># Recibo</th>
                                    <th>Cliente</th>
                                    <th>Fecha</th>
                                    <th>Total</th>
                                    <th>Tipo Pago</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pagos as $pago)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $pago->recibo }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <h6 class="mb-0">{{ $pago->cliente->nombres }} {{ $pago->cliente->apellido_paterno }}</h6>
                                            <small class="text-muted">CI: {{ $pago->cliente->ci }}</small>
                                        </div>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($pago->fecha)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="fw-bold text-success">Bs. {{ number_format($pago->total_pagado, 2) }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = [
                                                'efectivo' => 'bg-success',
                                                'tarjeta' => 'bg-primary',
                                                'qr' => 'bg-info',
                                                'mixto' => 'bg-warning'
                                            ][$pago->tipo_pago] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ ucfirst($pago->tipo_pago) }}</span>
                                    </td>
                                    <td>
                                        <div class="hstack gap-2">
                                            <a href="{{ route('ventas.show', $pago->ID) }}" 
                                               class="btn btn-sm btn-soft-info" 
                                               data-bs-toggle="tooltip" 
                                               title="Ver Detalle">
                                                <i class="ri-eye-line"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="ri-shopping-cart-2-line display-4"></i>
                                            <h5 class="mt-2">No hay ventas registradas</h5>
                                            <p>Comienza registrando una nueva venta.</p>
                                            <a href="{{ route('ventas.create') }}" class="btn btn-primary">Crear Primera Venta</a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    @if($pagos->hasPages())
                    <div class="row mt-3">
                        <div class="col-sm-12">
                            {{ $pagos->links('vendor.pagination.bootstrap-5') }}
                        </div>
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
    // Inicializar tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
@endsection