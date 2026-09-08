@extends('layouts.admin')

@section('content')
<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row align-items-center mb-4">
            <div class="col">
                <h4 class="mb-1 font-weight-bold">Inicio</h4>
                <p class="text-muted small mb-0">Panel principal de control y accesos rápidos del sistema.</p>
            </div>
        </div>

        <!-- Welcome Hero Section (Material Design 3 banner) -->
        <div class="card mb-4" style="background: linear-gradient(135deg, #00875a 0%, #006644 100%) !important; color: #ffffff !important; border: none !important;">
            <div class="card-body p-4 p-md-5">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2 class="font-weight-bold mb-3">¡Bienvenido de vuelta, {{ Auth::user()->name }}! 👋</h2>
                        <p class="lead mb-4" style="opacity: 0.9; font-size: 1.1rem; line-height: 1.6;">
                            @if(strtoupper(trim(Auth::user()->rol)) == 'CSV')
                                Estás en el centro de control de **ASOINCI a.c.**. Tu cuenta dispone de acceso asignado para la extracción, filtrado y descarga de la base de datos de taquilla en formato CSV o Excel.
                            @else
                                Estás en el centro de control de **ASOINCI a.c.** (Asociación de la Industria del Cine). Esta plataforma centraliza la taquilla bruta (**GBO**) y admisiones de todos los cines del país, simplificando la consolidación y auditoría de datos.
                            @endif
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            @if(strtoupper(trim(Auth::user()->rol)) == 'CSV')
                                <button type="button" class="btn btn-light text-success font-weight-bold shadow-sm mr-2 mb-2" style="border-radius: 100px !important;" data-toggle="modal" data-target="#exportCsvModal">
                                    <i class="fa fa-download mr-1"></i> Abrir Exportador CSV / Excel
                                </button>
                            @else
                                <a href="{{ route('daily') }}" class="btn btn-light text-success font-weight-bold shadow-sm mr-2 mb-2" style="border-radius: 100px !important;">
                                    <i class="fa fa-dashboard mr-1"></i> Ver Diario x Semana
                                </a>
                                @if(strtoupper(trim(Auth::user()->rol)) != 'DIARIO')
                                    <a href="{{ route('dayxday') }}" class="btn btn-outline-light font-weight-bold mb-2" style="border-radius: 100px !important; border: 2px solid rgba(255,255,255,0.6) !important;">
                                        <i class="fa fa-table mr-1"></i> Película Día x Día
                                    </a>
                                @endif
                                @if(strtoupper(trim(Auth::user()->rol)) == 'ADMIN')
                                    <button type="button" class="btn btn-outline-light font-weight-bold mb-2" style="border-radius: 100px !important; border: 2px solid rgba(255,255,255,0.6) !important;" data-toggle="modal" data-target="#exportCsvModal">
                                        <i class="fa fa-download mr-1"></i> Exportar CSV/Excel
                                    </button>
                                @endif
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-4 text-center d-none d-lg-block">
                        <i class="fa {{ strtoupper(trim(Auth::user()->rol)) == 'CSV' ? 'fa-file-excel-o' : 'fa-film' }}" style="font-size: 120px; opacity: 0.15;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overview & Features Grid -->
        <div class="row">
            @if(strtoupper(trim(Auth::user()->rol)) != 'CSV')
            <!-- Feature 1: GBO & Analytics -->
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="mr-3 text-success" style="font-size: 2rem;">
                                <i class="fa fa-line-chart"></i>
                            </div>
                            <h5 class="font-weight-bold mb-0">Consolidado GBO</h5>
                        </div>
                        <p class="text-muted small">
                            Visualiza reportes completos semanales organizados por cines y circuitos en Bolívares y Dólares, listos para auditoría y toma de decisiones.
                        </p>
                        <a href="{{ route('daily') }}" class="small font-weight-bold text-success">Ir al módulo &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- Feature 2: Day-by-Day Search -->
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="mr-3 text-success" style="font-size: 2rem;">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <h5 class="font-weight-bold mb-0">Análisis Día x Día</h5>
                        </div>
                        <p class="text-muted small">
                            Busca cualquier película en cartelera para obtener la información diaria de taquilla por distribuidor y cine con filtros rápidos y dinámicos.
                        </p>
                        <a href="{{ route('dayxday') }}" class="small font-weight-bold text-success">Ir al módulo &rarr;</a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Feature: Data Export -->
            <div class="{{ strtoupper(trim(Auth::user()->rol)) == 'CSV' ? 'col-md-12' : 'col-md-4' }}">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="mr-3 text-success" style="font-size: 2rem;">
                                <i class="fa fa-file-excel-o"></i>
                            </div>
                            <h5 class="font-weight-bold mb-0">Exportación de Datos CSV/Excel</h5>
                        </div>
                        <p class="text-muted small">
                            Genera y descarga hojas de datos de toda la taquilla nacional en formato CSV o Excel (.xlsx) con filtros por fechas, circuitos, ciudades y distribuidores.
                        </p>
                        @if(strtoupper(trim(Auth::user()->rol)) == 'CSV' || strtoupper(trim(Auth::user()->rol)) == 'ADMIN')
                            <button type="button" class="btn btn-sm btn-outline-success font-weight-bold" data-toggle="modal" data-target="#exportCsvModal">
                                <i class="fa fa-download mr-1"></i> Abrir Exportador &rarr;
                            </button>
                        @else
                            <span class="small text-muted"><i class="fa fa-check mr-1 text-success"></i> Soporte nativo Excel</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- About Platform Card -->
        <div class="card mt-4">
            <div class="card-header bg-white font-weight-bold">
                <i class="fa fa-info-circle mr-2 text-success"></i> Acerca del Sistema de Captura ASOINCI
            </div>
            <div class="card-body">
                <p class="mb-0 text-muted" style="line-height: 1.7;">
                    Este software ha sido diseñado con el propósito de optimizar los procesos de recolección de taquilla de cine en el territorio nacional. Al actuar como una base de datos centralizada, permite el registro detallado de salas de exhibición, distribuidores oficiales, circuitos y tipos de pantalla (2D/3D). La sincronización directa de datos de entrada permite mantener reportes de rentabilidad actualizados y listos para la exportación administrativa en segundos.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
