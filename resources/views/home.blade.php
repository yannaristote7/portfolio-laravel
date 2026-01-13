@extends('layouts.app')

@section('title', 'Accueil - Aristote BAKALA')

@section('content')

<section class="hero-section d-flex align-items-center">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">

                <!-- Card centrale avec glassmorphism -->
                <div class="glass-card p-4" data-aos="fade-up" data-aos-duration="1200">

                    <!-- Image du profil -->
                    <div class="profile-img mb-3" data-aos="zoom-in" data-aos-delay="200">
                        <img src="{{ asset('storage/profile/Aris.jpeg') }}" 
                             alt="Aristote BAKALA" 
                             class="img-fluid rounded-circle shadow-lg" 
                             style="width: 180px; height: 180px; object-fit: cover;">
                    </div>

                    <!-- Nom -->
                    <h2 class="gradient-text fw-bold mb-2" data-aos="fade-up" data-aos-delay="400">
                        Aristote BAKALA
                    </h2>

                    <!-- Description courte -->
                    <p class="text-dark mb-4" data-aos="fade-up" data-aos-delay="600">
                        Développeur web & expert réseaux. Spécialisé en <strong>Laravel</strong>, <strong>Vue.js</strong>, <strong>Bootstrap</strong> et infrastructures réseau sécurisées.
                    </p>

                    <!-- Réseaux sociaux -->
                    <div class="d-flex justify-content-center gap-4 mt-3" data-aos="fade-up" data-aos-delay="800">
                        <a href="https://instagram.com/Yann_Aristote" target="_blank" class="social-icon instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://facebook.com/Yann_Aristote" target="_blank" class="social-icon facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://github.com/yannaristote7" target="_blank" class="social-icon github">
                            <i class="bi bi-github"></i>
                        </a>
                        <a href="https://wa.me/24162865165" target="_blank" class="social-icon whatsapp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="https://linkedin.com/in/Yann_Aristote" target="_blank" class="social-icon linkedin">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>
<!-- ================= PARCOURS ================= -->
<section class="parcours-section">
    <div class="container">

        <h2 class="text-center fw-bold mb-5" data-aos="fade-down">
            🎓Mon parcours
        </h2>

        <div class="row justify-content-center">

            <div class="col-md-10">

                <!-- Carte parcours -->
                <div class="card border-0 shadow-sm rounded-4 p-4" data-aos="fade-up">

                    <!-- Étape 1 -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="me-3 text-primary fs-3">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Licence 3 – Informatique de Gestion</h5>
                            <p class="text-muted mb-0">
                                Formation axée sur le développement d’applications, les bases de données,
                                les systèmes d’information et les réseaux informatiques.
                            </p>
                        </div>
                    </div>

                    <!-- Étape 2 -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="me-3 text-primary fs-3">
                            <i class="bi bi-code-slash"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Développement Web</h5>
                            <p class="text-muted mb-0">
                                Spécialisation en <strong>Laravel</strong>, <strong>Vue.js</strong> et <strong>Bootstrap</strong>.
                                Réalisation de projets concrets comme des systèmes de tickets,
                                plateformes de gestion documentaire et portfolios professionnels.
                            </p>
                        </div>
                    </div>

                    <!-- Étape 3 -->
                    <div class="d-flex align-items-start mb-4">
                        <div class="me-3 text-primary fs-3">
                            <i class="bi bi-diagram-3-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Réseaux & Systèmes</h5>
                            <p class="text-muted mb-0">
                                Compétences en réseaux informatiques, sécurité,
                                configuration de services, compréhension des infrastructures
                                et bonnes pratiques de protection des systèmes.
                            </p>
                        </div>
                    </div>

                    <!-- Étape 4 -->
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-primary fs-3">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Objectifs professionnels</h5>
                            <p class="text-muted mb-0">
                                Évolution vers un profil expert en <strong>développement logiciel</strong>,
                                <strong>réseaux</strong>, <strong>cloud</strong> et <strong>cybersécurité</strong>,
                                avec une forte orientation projets réels et solutions professionnelles.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>
<!-- ================= FIN PARCOURS ================= -->

@endsection
