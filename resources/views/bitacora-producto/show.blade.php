@extends('layouts.app')

@section('template_title')
    {{ $bitacoraProducto->name ?? 'Show Bitacora Producto' }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">Show Bitacora Producto</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('bitacora-productos.index') }}"> Back</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Nombre:</strong>
                            {{ $bitacoraProducto->nombre }}
                        </div>
                        <div class="form-group">
                            <strong>Descripcion:</strong>
                            {{ $bitacoraProducto->descripcion }}
                        </div>
                        <div class="form-group">
                            <strong>Cantidad:</strong>
                            {{ $bitacoraProducto->cantidad }}
                        </div>
                        <div class="form-group">
                            <strong>Marca:</strong>
                            {{ $bitacoraProducto->marca }}
                        </div>
                        <div class="form-group">
                            <strong>Precio:</strong>
                            {{ $bitacoraProducto->precio }}
                        </div>
                        <div class="form-group">
                            <strong>Descuento:</strong>
                            {{ $bitacoraProducto->descuento }}
                        </div>
                        <div class="form-group">
                            <strong>Categoria Id:</strong>
                            {{ $bitacoraProducto->categoria_id }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
