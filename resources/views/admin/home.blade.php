@extends('layouts.admin')

@section('content')
<div class="container-fluid p-0">
    <!-- Hero / Encabezado -->
    <div class="bg-primary text-light text-center py-5 shadow-sm">
        <h1 class="fw-bold">Plataforma Electoral 2025</h1>
        <p class="lead mb-0">Transparencia, Confianza y Democracia: Tu voto, tu voz.</p>
    </div>

    <!-- Introducción -->
    <section class="text-center mt-5 mb-4 px-3">
        <h2 class="fw-bold mb-3 text-primary">Promoviendo un Voto Justo y Sin Fraude</h2>
        <p class="text-muted mx-auto" style="max-width: 700px;">
            Esta plataforma tiene como propósito garantizar la transparencia del proceso electoral,
            permitiendo a los ciudadanos informarse sobre los candidatos, sus propuestas y los resultados
            en tiempo real. Porque la democracia se construye con participación y confianza.
        </p>
    </section>

    <!-- Candidatos -->
    <section class="container mb-5">
        <h2 class="fw-bold text-center mb-4">Candidatos Presidenciales</h2>
        <div class="row justify-content-center">
            <!-- Tuto Quiroga -->
            <div class="col-md-5 mb-4">
                <div class="card shadow-lg border-0 rounded-4 h-100">
                    <img src="{{ asset('admin_assets/images/candidatos/tuto_quiroga.jpg') }}"
                         class="card-img-top rounded-top"
                         alt="Tuto Quiroga">
                    <div class="card-body text-center">
                        <h4 class="fw-bold text-primary">Tuto Quiroga</h4>
                        <p class="text-muted mb-2">Partido: Democracia Avanzada</p>
                        <p class="small">
                            Ex presidente comprometido con el fortalecimiento institucional y la lucha contra la corrupción.
                        </p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ver Perfil</a>
                    </div>
                </div>
            </div>

            <!-- Rodrigo Paz -->
            <div class="col-md-5 mb-4">
                <div class="card shadow-lg border-0 rounded-4 h-100">
                    <img src="{{ asset('admin_assets/images/candidatos/rodrigo_paz.jpg') }}"
                         class="card-img-top rounded-top"
                         alt="Rodrigo Paz">
                    <div class="card-body text-center">
                        <h4 class="fw-bold text-success">Rodrigo Paz</h4>
                        <p class="text-muted mb-2">Partido: Renovación Ciudadana</p>
                        <p class="small">
                            Propuesta enfocada en la juventud, la innovación y el desarrollo sostenible del país.
                        </p>
                        <a href="#" class="btn btn-outline-success btn-sm">Ver Perfil</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Valores -->
    <section class="bg-light py-5">
        <div class="container text-center">
            <h2 class="fw-bold text-dark mb-4">Nuestros Principios</h2>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <i data-feather="check-circle" class="icon-lg text-primary mb-3"></i>
                    <h5 class="fw-bold">Transparencia</h5>
                    <p>Acceso libre a la información y resultados verificables en tiempo real.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <i data-feather="users" class="icon-lg text-success mb-3"></i>
                    <h5 class="fw-bold">Participación</h5>
                    <p>Todos los ciudadanos tienen derecho a votar y ser informados.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <i data-feather="shield" class="icon-lg text-danger mb-3"></i>
                    <h5 class="fw-bold">Seguridad Electoral</h5>
                    <p>Prevención del fraude mediante sistemas digitales y monitoreo constante.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Llamado a la acción -->
    <section class="text-center py-5 bg-primary text-light">
        <h2 class="fw-bold mb-3">¡Participa en las Elecciones 2025!</h2>
        <p class="mb-4">Infórmate, elige con conciencia y contribuye a fortalecer nuestra democracia.</p>
        <a href="#" class="btn btn-light btn-lg fw-bold">Conoce Más</a>
    </section>
</div>
@endsection
