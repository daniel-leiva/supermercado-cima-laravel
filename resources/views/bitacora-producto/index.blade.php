@extends('layouts.app')

@section('template_title')
    Bitacora Producto
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Bitacora Producto') }}
                            </span>
                              <!--
                              <div class="float-right">
                                <a href="{{ route('bitacora-productos.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
                                  {{ __('Agregar Bitacora') }}
                                </a>
                              </div>
                              -->

                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                    <tr>
                                        <th>No</th>
                                        
										<th>Nombre</th>
										<th>Descripcion</th>
										<th>Cantidad</th>
										<th>Marca</th>
										<th>Precio</th>
										<th>Descuento</th>
										<th>Categoria Id</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bitacoraProductos as $bitacoraProducto)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $bitacoraProducto->nombre }}</td>
											<td>{{ $bitacoraProducto->descripcion }}</td>
											<td>{{ $bitacoraProducto->cantidad }}</td>
											<td>{{ $bitacoraProducto->marca }}</td>
											<td>{{ $bitacoraProducto->precio }}</td>
											<td>{{ $bitacoraProducto->descuento }}</td>
											<td>{{ $bitacoraProducto->categoria_id }}</td>

                                            <td>
                                                <form action="{{ route('bitacora-productos.destroy',$bitacoraProducto->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('bitacora-productos.show',$bitacoraProducto->id) }}"><i class="fa fa-fw fa-eye"></i> Mostrar</a>
                                                    <!--
                                                    <a class="btn btn-sm btn-success" href="{{ route('bitacora-productos.edit',$bitacoraProducto->id) }}"><i class="fa fa-fw fa-edit"></i> Editar</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-fw fa-trash"></i> Eliminar</button>
                                                    -->
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $bitacoraProductos->links() !!}
            </div>
        </div>
    </div>
@endsection
