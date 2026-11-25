@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('Iniciaste sesión correctamente, bienvenido!') }}
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="text-center">
                <hr class="border border-dark border-1 opacity-50">
                <div class="container fs-5">
                    <div class="container">
                        Somos una empresa que busca complacer a nuestros clientes con un servicio eficiente, siempre con transparencia, 
                        comprometidos con el desarrollo de nuestro entorno de manera honesta y responsable. Estamos comprometidos a 
                        proporcionar la mejor calidad de producto. Estamos rodeados de excelentes funcionarios con experiencia en sus campos 
                        creando así un ambiente de trabajo confiable y completo.
                    </div>
                    
                    <div class="container mt-4 mb-4 fw-bold">
                        <u>
                            Estos son algunos de nuestros productos estrella:
                        </u>
                    </div>
                </div>

                <div class="row justify-content-center mt-6 fs-5">
                    <div class="row row-cols-1 row-cols-md-3 g-4">
                        <div class="col">
                          <div class="card border-primary">
                            <img src="imagenes/desodorante-antitranspirante.jpg" class="card-img-top img-thumbnail" alt="...">
                            <div class="card-body">
                              <h5 class="card-title fw-bold tw-bold"> Desodorante Anti-transpirante </h5>
                              <p class="card-text">Desodorante con protección de hasta 48h, protección duradera y aroma agradable</p>
                            </div>
                          </div>
                        </div>

                        <div class="col">
                          <div class="card border-primary">
                            <img src="imagenes/detergente-mas.jpg" class="card-img-top" alt="...">
                            <div class="card-body ">
                              <h5 class="card-title fw-bold tw-bold">Detergente MAS</h5>
                              <p class="card-text">Botella 1L de detergente líquido para ropa de color, con aroma floral duradero</p>
                            </div>
                          </div>
                        </div>

                        <div class="col">
                          <div class="card border-primary">
                            <img src="imagenes/poporopos-mantequilla.jpg" class="card-img-top" alt="...">
                            <div class="card-body">
                              <h5 class="card-title fw-bold tw-bold"> Poporopos con mantequilla </h5>
                              <p class="card-text">	Bolsa 200gr de poporopos sabor mantequilla para microondas, lista en 3m</p>
                            </div>
                          </div>
                        </div>

                </div>

                <hr class="border border-dark border-1 opacity-50">
            </div>
        </div>
    </div>
</div>
@endsection
