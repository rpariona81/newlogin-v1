<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Curso | New Login v1</title>
    <meta name="description" content="Página de curso inspirada en el tema Lumo" />
    <link rel="shortcut icon" href="{{ asset('v22/media/logos/favicon.ico') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />

    <link href="{{ asset('v22/css/style.orange.css') }}" rel="stylesheet" type="text/css" />
    <style>
        :root {
            --lumo-dark: #203045;
            --lumo-primary: #2d5d9e;
            --lumo-primary-hover: #27518a;
            --lumo-secondary: #4d8ec3;
            --lumo-info: #4a90e2;
            --lumo-success: #5fcf98;
            --lumo-warning: #d9771f;
            --lumo-muted: #6b7c93;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--lumo-dark);
            background: #f5f7fa;
        }

        .section-title {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--lumo-dark);
            margin-bottom: 1rem;
        }

        .section-intro {
            max-width: 720px;
            margin-left: auto;
            margin-right: auto;
            color: var(--lumo-muted);
        }

        .section {
            padding: 3rem 0;
        }

        .alert-lumo {
            background: var(--lumo-success);
            color: #103d29;
            border: 0;
            border-radius: 0;
        }

        .alert-lumo a {
            color: #103d29;
            font-weight: 600;
            text-decoration: underline;
        }

        .utility-bar {
            background: #10233e;  /*edf2f8;*/
            font-size: .85rem;
        }

        .utility-bar .nav-link {
            padding: .5rem .75rem;
            /*color: var(--lumo-muted);*/
            color: #eee;
            font-weight: 500;
        }

        .utility-bar .nav-link.active {
            /*color: var(--lumo-primary);*/
            color: #e8ea69;
        }

        .site-navbar {
            background: #fff;
            box-shadow: 0 2px 10px rgba(32, 48, 69, .08);
        }

        .site-navbar .navbar-brand img {
            max-height: 40px;
        }

        .site-navbar .nav-link {
            font-weight: 500;
            color: var(--lumo-dark);
            padding-inline: .9rem;
        }

        .site-navbar .nav-link:hover,
        .site-navbar .nav-link.active {
            color: var(--lumo-primary);
        }

        .btn-lumo-primary,
        .btn-lumo-secondary {
            border-radius: 6px;
            font-weight: 600;
            padding: .65rem 1.4rem;
            border: 2px solid transparent;
        }

        .btn-lumo-primary {
            background: var(--lumo-primary);
            border-color: var(--lumo-primary);
            color: #fff;
        }

        .btn-lumo-primary:hover {
            background: var(--lumo-primary-hover);
            border-color: var(--lumo-primary-hover);
            color: #fff;
        }

        .btn-lumo-secondary {
            background: var(--lumo-secondary);
            border-color: var(--lumo-secondary);
            color: #fff;
        }

        .btn-lumo-secondary:hover {
            background: #3e81b8;
            border-color: #3e81b8;
            color: #fff;
        }

        .course-hero-section {
            background: #fff;
            border-radius: 16px;
            padding: 3.5rem;
            margin: 2rem 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .1);
        }

        .course-hero-section.theme-dark-bg {
            background: var(--lumo-dark);
            color: #fff;
        }

        .course-hero-section.theme-dark-bg .section-title,
        .course-hero-section.theme-dark-bg .course-summary {
            color: #fff;
        }

        .course-badge {
            background: var(--lumo-success);
            color: #103d29;
            font-weight: 600;
            border-radius: 4px;
        }

        .meta-list .badge {
            background: rgba(0, 0, 0, .22);
            color: #fff;
            font-weight: 500;
            padding: .5rem .75rem;
            border-radius: 4px;
        }

        .content-card {
            background: #fff;
            border-radius: 16px;
            padding: 3rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .07);
        }

        .theme-column-list {
            columns: 2;
            list-style: none;
            padding: 0;
            margin: 0 auto;
            max-width: 900px;
            text-align: left;
        }

        .theme-column-list li {
            break-inside: avoid;
            padding: .5rem 0;
            color: #41536b;
        }

        .theme-column-list i,
        .plan-content-list i {
            color: var(--lumo-success);
            margin-right: .5rem;
        }

        .module-item {
            border: 1px solid #e3e9f0;
            border-radius: 10px !important;
            overflow: hidden;
            margin-bottom: .75rem;
        }

        .module-header {
            background: #f8fafc;
            padding: 0;
        }

        .module-toggle {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: 1rem 1.25rem;
            color: var(--lumo-dark);
            font-weight: 600;
            text-decoration: none;
        }

        .module-toggle:hover {
            text-decoration: none;
            color: var(--lumo-primary);
        }

        .module-toggle .bi-dash-lg {
            display: none;
        }

        .module-toggle[aria-expanded="true"] .bi-plus-lg {
            display: none;
        }

        .module-toggle[aria-expanded="true"] .bi-dash-lg {
            display: inline-block;
        }

        .module-sub-item + .module-sub-item {
            border-top: 1px solid #eef2f7;
        }

        .extra-info {
            color: var(--lumo-muted);
            font-size: .9rem;
        }

        .review-item {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
            height: 100%;
        }

        .review-item .profile-image {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
        }

        .review-item .name {
            font-weight: 600;
        }

        .rating {
            color: #f5a623;
            font-size: .9rem;
        }

        .plan-item {
            background: #fff;
            border: 1px solid #e3e9f0;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .07);
        }

        .plan-heading {
            background: var(--lumo-primary);
            color: #fff;
            font-weight: 600;
            margin: 0;
            padding: 1rem;
            text-align: center;
        }

        .plan-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--lumo-dark);
            line-height: 1.1;
        }

        .plan-price-desc {
            color: var(--lumo-muted);
        }

        .plan-content-intro {
            font-weight: 600;
            margin-bottom: .5rem;
        }

        .plan-content-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .plan-content-list li {
            padding: .35rem 0;
            color: #41536b;
        }

        .faq-q {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--lumo-dark);
        }

        .faq-q i {
            color: var(--lumo-primary);
            margin-right: .5rem;
        }

        .faq-item + .faq-item {
            margin-top: 1.5rem;
        }

        .section-list {
            list-style: none;
            padding: 0;
            max-width: 860px;
            margin: 0 auto;
        }

        .section-list li {
            padding: .6rem 0;
            color: #41536b;
        }

        .tutor-profile {
            width: 220px;
            max-width: 100%;
            border-radius: 50% !important;
        }

        .social-list {
            list-style: none;
            padding: 0;
            display: flex;
            gap: 1rem;
        }

        .social-list a {
            color: var(--lumo-primary);
            font-size: 1.25rem;
        }

        .site-footer {
            background: var(--lumo-dark);
            color: rgba(255, 255, 255, .75);
            padding: 2rem 0;
            margin-top: 2rem;
        }

        .site-footer a {
            color: rgba(255, 255, 255, .85);
            text-decoration: none;
        }

        @media (max-width: 991.98px) {
            .course-hero-section,
            .content-card {
                padding: 2rem;
            }

            .theme-column-list {
                columns: 1;
            }

            .section-title {
                font-size: 1.85rem;
            }
        }
    </style>
</head>
<body>
    <!--<div class="alert alert-lumo mb-0" role="alert">
        <div class="container-fluid py-2 d-flex align-items-center justify-content-between">
            <div>
                <strong>Bienvenido a New Login v1</strong> &ndash; una página de curso inspirada en el tema Lumo.
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    </div>-->
<div class="fixed-top">
    <div class="utility-bar ">
        <div class="container">
            <ul class="nav justify-content-left">
                <li class="nav-item"><a class="nav-link active" href="#">Para todos</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Para empresas</a></li>
            </ul>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg site-navbar" aria-label="Navegación principal">
        
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('custom-user/banner_horizontal.png') }}" alt="New Login v1" />
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Alternar navegación">
                <span class="navbar-toggler-icon"></span>
            </button>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <div class="collapse navbar-collapse" id="siteNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#course-content">Contenido</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pricing">Planes</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tutor">Tutor</a></li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <a class="btn btn-lumo-primary btn-sm" href="{{ route('login') }}">Iniciar sesión</a>
                </div>
            </div>
        </div>
    </nav>
</div>
    <main class="flex-grow-1 mt-5 pt-5">
        <div class="container">
            {{-- Hero --}}
            <section class="course-hero-section theme-dark-bg">
                <div class="row align-items-center g-5">
                    <div class="col-12 col-lg-6">
                        <div class="course-badge badge mb-3">Curso popular</div>
                        <h1 class="section-title">Nombre del curso Lorem Ipsum Dolor Sit Amet</h1>
                        <p class="course-summary fs-5">
                            ¿Listo para llevar tus habilidades al siguiente nivel? Únete a nuestro curso transformador y embarcate en un viaje de crecimiento personal y profesional como nunca antes.
                        </p>
                        <div class="mb-4">
                            <a class="btn btn-lumo-secondary" href="#pricing">Empezar a aprender ahora</a>
                        </div>
                        <ul class="meta-list list-unstyled d-flex flex-wrap gap-2 mb-0">
                            <li><span class="badge">Intermedio</span></li>
                            <li><span class="badge">8+ horas</span></li>
                            <li><span class="badge">50+ vídeos</span></li>
                            <li><span class="badge">2000+ estudiantes</span></li>
                        </ul>
                    </div>
                    <div class="col-12 col-lg-6">
                        <img class="img-fluid rounded" src="https://3rdwavemedia.com/demo-images/courses/course-1.jpg" alt="Imagen del curso" />
                    </div>
                </div>
            </section>

            {{-- Qué aprenderás --}}
            <section class="content-card" id="overview">
                <h2 class="section-title text-center">Qué aprenderás</h2>
                <ul class="theme-column-list">
                    <li><i class="bi bi-check-lg"></i> Lorem ipsum dolor sit amet</li>
                    <li><i class="bi bi-check-lg"></i> Etiam nec ligula bibendum faucibus elit sed</li>
                    <li><i class="bi bi-check-lg"></i> Donec id nunc ac felis convallis vestibulum</li>
                    <li><i class="bi bi-check-lg"></i> Suspendisse rutrum est arcu vitae semper libero</li>
                    <li><i class="bi bi-check-lg"></i> Curabitur feugiat scelerisque quam</li>
                    <li><i class="bi bi-check-lg"></i> Cras pulvinar velit id lectus semper</li>
                    <li><i class="bi bi-check-lg"></i> Etiam convallis vulputate arcu sollicitudin</li>
                    <li><i class="bi bi-check-lg"></i> Praesent ultricies tortor nisi eu convallis ex</li>
                </ul>
                <div class="text-center my-4">
                    <a class="btn btn-lumo-primary" href="#pricing">Unirme ahora</a>
                </div>
                <div class="ratio ratio-16x9 mx-auto mt-4" style="max-width: 800px;">
                    <iframe src="https://www.youtube.com/embed/XH3QQAV-04g" title="Vídeo del curso" allowfullscreen></iframe>
                </div>
            </section>

            {{-- Contenido del curso --}}
            <section class="content-card" id="course-content">
                <h2 class="section-title text-center">Contenido del curso</h2>
                <p class="section-intro text-center mb-4">
                    Una vista previa de los módulos incluidos en el curso.
                </p>
                <div class="accordion" id="moduleAccordion">
                    <div class="module-item card">
                        <div class="module-header card-header" id="module-heading-1">
                            <h3 class="h6 mb-0">
                                <a class="module-toggle" href="#module-1" data-bs-toggle="collapse" data-bs-target="#module-1" aria-expanded="false" aria-controls="module-1">
                                    <i class="bi bi-plus-lg"></i><i class="bi bi-dash-lg"></i>
                                    Módulo 1 &ndash; Introducción al curso
                                </a>
                            </h3>
                        </div>
                        <div id="module-1" class="collapse" aria-labelledby="module-heading-1" data-bs-parent="#moduleAccordion">
                            <div class="card-body p-0">
                                <div class="module-sub-item p-3 row justify-content-between"><div class="col-9">1.1 Introducción</div><div class="col-3 text-end extra-info">18 min</div></div>
                                <div class="module-sub-item p-3 row justify-content-between"><div class="col-9">1.2 Lorem ipsum</div><div class="col-3 text-end extra-info">5 vídeos</div></div>
                                <div class="module-sub-item p-3 row justify-content-between"><div class="col-9">1.3 Recursos relacionados</div><div class="col-3 text-end extra-info">Recursos</div></div>
                            </div>
                        </div>
                    </div>
                    <div class="module-item card">
                        <div class="module-header card-header" id="module-heading-2">
                            <h3 class="h6 mb-0">
                                <a class="module-toggle" href="#module-2" data-bs-toggle="collapse" data-bs-target="#module-2" aria-expanded="false" aria-controls="module-2">
                                    <i class="bi bi-plus-lg"></i><i class="bi bi-dash-lg"></i>
                                    Módulo 2 &ndash; Fundamentos
                                </a>
                            </h3>
                        </div>
                        <div id="module-2" class="collapse" aria-labelledby="module-heading-2" data-bs-parent="#moduleAccordion">
                            <div class="card-body p-0">
                                <div class="module-sub-item p-3 row justify-content-between"><div class="col-9">2.1 Vídeo de introducción</div><div class="col-3 text-end extra-info">12 min</div></div>
                                <div class="module-sub-item p-3 row justify-content-between"><div class="col-9">2.2 Ejercicios prácticos</div><div class="col-3 text-end extra-info">3 ejercicios</div></div>
                                <div class="module-sub-item p-3 row justify-content-between"><div class="col-9">2.3 Descargas</div><div class="col-3 text-end extra-info">7 descargas</div></div>
                            </div>
                        </div>
                    </div>
                    <div class="module-item card">
                        <div class="module-header card-header" id="module-heading-3">
                            <h3 class="h6 mb-0">
                                <a class="module-toggle" href="#module-3" data-bs-toggle="collapse" data-bs-target="#module-3" aria-expanded="false" aria-controls="module-3">
                                    <i class="bi bi-plus-lg"></i><i class="bi bi-dash-lg"></i>
                                    Módulo 3 &ndash; Técnicas avanzadas
                                </a>
                            </h3>
                        </div>
                        <div id="module-3" class="collapse" aria-labelledby="module-heading-3" data-bs-parent="#moduleAccordion">
                            <div class="card-body p-0">
                                <div class="module-sub-item p-3 row justify-content-between"><div class="col-9">3.1 Vídeo de introducción</div><div class="col-3 text-end extra-info">15 min</div></div>
                                <div class="module-sub-item p-3 row justify-content-between"><div class="col-9">3.2 Estudio de casos</div><div class="col-3 text-end extra-info">Extra info</div></div>
                                <div class="module-sub-item p-3 row justify-content-between"><div class="col-9">3.3 Evaluación final</div><div class="col-3 text-end extra-info">1 examen</div></div>
                            </div>
                        </div>
                    </div>
                    <div class="module-item card">
                        <div class="module-header card-header" id="module-heading-4">
                            <h3 class="h6 mb-0">
                                <a class="module-toggle" href="#module-4" data-bs-toggle="collapse" data-bs-target="#module-4" aria-expanded="false" aria-controls="module-4">
                                    <i class="bi bi-plus-lg"></i><i class="bi bi-dash-lg"></i>
                                    Módulo 4 &ndash; Proyecto final
                                </a>
                            </h3>
                        </div>
                        <div id="module-4" class="collapse" aria-labelledby="module-heading-4" data-bs-parent="#moduleAccordion">
                            <div class="card-body p-0">
                                <div class="module-sub-item p-3 row justify-content-between"><div class="col-9">4.1 Preparación del proyecto</div><div class="col-3 text-end extra-info">10 min</div></div>
                                <div class="module-sub-item p-3 row justify-content-between"><div class="col-9">4.2 Entrega y revisión</div><div class="col-3 text-end extra-info">Recursos</div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Reseñas --}}
            <section class="section" id="reviews">
                <h2 class="section-title text-center">Opiniones de los estudiantes</h2>
                <div class="row justify-content-center g-4">
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="review-item p-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img class="profile-image" src="https://3rdwavemedia.com/demo-images/users/user-1.png" alt="Adam Doe" />
                                <div>
                                    <div class="name">Adam Doe</div>
                                    <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                                </div>
                            </div>
                            <p class="mb-0 text-muted">¡Un curso excelente! El contenido está muy bien explicado y los recursos son muy útiles.</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="review-item p-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img class="profile-image" src="https://3rdwavemedia.com/demo-images/users/user-2.png" alt="Emily Sanders" />
                                <div>
                                    <div class="name">Emily Sanders</div>
                                    <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                                </div>
                            </div>
                            <p class="mb-0 text-muted">Muy recomendable. Aprendí mucho y pude aplicar los conocimientos de inmediato.</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="review-item p-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img class="profile-image" src="https://3rdwavemedia.com/demo-images/users/user-3.png" alt="Luke Smith" />
                                <div>
                                    <div class="name">Luke Smith</div>
                                    <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
                                </div>
                            </div>
                            <p class="mb-0 text-muted">El tutor respondió todas mis dudas. Una experiencia de aprendizaje muy completa.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Planes --}}
            <section class="section" id="pricing">
                <h2 class="section-title text-center">Únete a este curso</h2>
                <div class="row justify-content-center g-4">
                    <div class="col-12 col-lg-4">
                        <div class="plan-item">
                            <h3 class="plan-heading">Gratis</h3>
                            <div class="p-4">
                                <div class="text-center mb-4">
                                    <div class="plan-price">$0</div>
                                    <div class="plan-price-desc">Acceso limitado</div>
                                </div>
                                <div class="px-3">
                                    <div class="plan-content-intro">Incluye:</div>
                                    <ul class="plan-content-list">
                                        <li><i class="bi bi-check-lg"></i> Acceso a los módulos básicos</li>
                                        <li><i class="bi bi-check-lg"></i> 3 recursos adicionales</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="text-center px-4 pb-4"><a class="btn btn-lumo-primary w-100" href="#">Unirme gratis</a></div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="plan-item">
                            <h3 class="plan-heading">Estándar</h3>
                            <div class="p-4">
                                <div class="text-center mb-4">
                                    <div class="plan-price">$199</div>
                                    <div class="plan-price-desc">Acceso básico</div>
                                </div>
                                <div class="px-3">
                                    <div class="plan-content-intro">Incluye:</div>
                                    <ul class="plan-content-list">
                                        <li><i class="bi bi-check-lg"></i> Acceso a todos los módulos</li>
                                        <li><i class="bi bi-check-lg"></i> Más de 40 recursos</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="text-center px-4 pb-4"><a class="btn btn-lumo-primary w-100" href="#">Inscribirme</a></div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="plan-item">
                            <h3 class="plan-heading">Avanzado</h3>
                            <div class="p-4">
                                <div class="text-center mb-4">
                                    <div class="plan-price">$299</div>
                                    <div class="plan-price-desc">Acceso ilimitado</div>
                                </div>
                                <div class="px-3">
                                    <div class="plan-content-intro">Incluye:</div>
                                    <ul class="plan-content-list">
                                        <li><i class="bi bi-check-lg"></i> Acceso a todos los módulos</li>
                                        <li><i class="bi bi-check-lg"></i> Más de 80 recursos</li>
                                        <li><i class="bi bi-check-lg"></i> Soporte del curso</li>
                                        <li><i class="bi bi-check-lg"></i> Actualizaciones gratuitas</li>
                                        <li><i class="bi bi-check-lg"></i> Certificado digital</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="text-center px-4 pb-4"><a class="btn btn-lumo-primary w-100" href="#">Inscribirme</a></div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- FAQ --}}
            <section class="content-card" id="faq">
                <div class="row">
                    <div class="col-12 col-lg-3">
                        <h2 class="section-title text-start">FAQ</h2>
                        <p class="text-muted">¿No encuentras la respuesta que buscas? <a href="#" class="link-primary">Contáctanos</a>.</p>
                    </div>
                    <div class="col-12 col-lg-9">
                        <div class="faq-item">
                            <h3 class="faq-q"><i class="bi bi-question-circle"></i> ¿Qué lorem ipsum dolor sit amet?</h3>
                            <p class="text-muted mb-0">Sed venenatis porta ante, nec accumsan leo suscipit ac. Praesent ultricies tortor nisi, eu convallis ex lacinia ac.</p>
                        </div>
                        <div class="faq-item">
                            <h3 class="faq-q"><i class="bi bi-question-circle"></i> ¿Cómo lorem ipsum dolor sit amet?</h3>
                            <p class="text-muted mb-0">Donec tincidunt porttitor dictum. Cras laoreet ipsum vitae massa suscipit, at pretium justo molestie.</p>
                        </div>
                        <div class="faq-item">
                            <h3 class="faq-q"><i class="bi bi-question-circle"></i> ¿Cuándo lorem ipsum dolor sit amet?</h3>
                            <p class="text-muted mb-0">Suspendisse gravida gravida orci ut egestas. In in libero faucibus tortor blandit iaculis.</p>
                        </div>
                        <div class="faq-item">
                            <h3 class="faq-q"><i class="bi bi-question-circle"></i> ¿Puedo lorem ipsum dolor sit amet?</h3>
                            <p class="text-muted mb-0">Nam feugiat quam nec ex consectetur volutpat. Phasellus urna diam, finibus non enim id.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Requisitos --}}
            <section class="content-card" id="requirements">
                <h2 class="section-title text-center">Requisitos del curso</h2>
                <p class="section-intro text-center mb-4">Para garantizar una experiencia de aprendizaje exitosa, revisa los siguientes requisitos:</p>
                <ul class="section-list">
                    <li><strong>Conexión a internet fiable:</strong> lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li><strong>Navegador actualizado:</strong> lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li><strong>Capacidad de audio y vídeo:</strong> lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li><strong>Dedicación de tiempo:</strong> lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li><strong>Software requerido:</strong> lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                    <li><strong>Conocimientos de idioma:</strong> lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                </ul>
            </section>

            {{-- Tutor --}}
            <section class="content-card" id="tutor">
                <div class="row align-items-center">
                    <div class="col-12 col-lg-3 text-center">
                        <img class="tutor-profile" src="https://3rdwavemedia.com/demo-images/teachers/tutor-1.png" alt="Sarah Doe" />
                    </div>
                    <div class="col-12 col-lg-9">
                        <h2 class="section-title text-center text-lg-start">Tutor del curso</h2>
                        <p class="text-muted">
                            ¡Prepárate para aprender de los mejores! Conoce a Sarah, tu tutora dedicada, con pasión por la enseñanza y por empoderar estudiantes como tú.
                        </p>
                        <p class="text-muted">
                            Con años de experiencia, Sarah aporta una gran cantidad de conocimientos y perspectivas prácticas que te guiarán durante todo el curso.
                        </p>
                        <ul class="social-list">
                            <li><a href="#"><i class="bi bi-linkedin"></i></a></li>
                            <li><a href="#"><i class="bi bi-twitter-x"></i></a></li>
                            <li><a href="#"><i class="bi bi-youtube"></i></a></li>
                            <li><a href="#"><i class="bi bi-medium"></i></a></li>
                        </ul>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-3">
            <div>&copy; {{ date('Y') }} New Login v1. Todos los derechos reservados.</div>
            <div class="d-flex gap-3">
                <a href="#">Acerca de</a>
                <a href="#">Privacidad</a>
                <a href="#">Términos</a>
                <a href="#">Contacto</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
