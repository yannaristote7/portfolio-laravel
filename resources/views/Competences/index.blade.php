@extends('layouts.app')

@section('title', 'Compétences - Aristote BAKALA')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Mes Compétences Techniques</h1>

    <div class="row">
        <!-- Laravel -->
        <div class="col-md-6 mb-4" data-aos="fade-right">
            <h5>
                <i class="bi bi-layers-fill text-danger me-2"></i> Laravel
                <span class="badge bg-danger ms-2">Avancé</span>
            </h5>
            <div class="progress">
                <div class="progress-bar bg-danger" style="width: 90%">90%</div>
            </div>
        </div>

        <!-- Vue.js -->
        <div class="col-md-6 mb-4" data-aos="fade-left">
            <h5>
                <i class="bi bi-lightning-charge-fill text-success me-2"></i> Vue.js
                <span class="badge bg-success ms-2">Avancé</span>
            </h5>
            <div class="progress">
                <div class="progress-bar bg-success" style="width: 85%">85%</div>
            </div>
        </div>

        <!-- PHP / MySQL -->
        <div class="col-md-6 mb-4" data-aos="fade-right">
            <h5>
                <i class="bi bi-code-slash text-primary me-2"></i> PHP / MySQL
                <span class="badge bg-primary ms-2">Confirmé</span>
            </h5>
            <div class="progress">
                <div class="progress-bar bg-primary" style="width: 90%">90%</div>
            </div>
        </div>

        <!-- HTML / CSS / Bootstrap -->
        <div class="col-md-6 mb-4" data-aos="fade-left">
            <h5>
                <i class="bi bi-filetype-html text-info me-2"></i> HTML / CSS / Bootstrap
                <span class="badge bg-info ms-2 text-dark">Expert</span>
            </h5>
            <div class="progress">
                <div class="progress-bar bg-info text-dark" style="width: 95%">95%</div>
            </div>
        </div>

        <!-- Git / GitHub -->
        <div class="col-md-6 mb-4" data-aos="fade-right">
            <h5>
                <i class="bi bi-git text-dark me-2"></i> Git / GitHub
                <span class="badge bg-dark ms-2">Confirmé</span>
            </h5>
            <div class="progress">
                <div class="progress-bar bg-dark" style="width: 80%">80%</div>
            </div>
        </div>

        <!-- API REST -->
        <div class="col-md-6 mb-4" data-aos="fade-left">
            <h5>
                <i class="bi bi-plug-fill text-warning me-2"></i> API REST / JSON
                <span class="badge bg-warning text-dark ms-2">Intermédiaire</span>
            </h5>
            <div class="progress">
                <div class="progress-bar bg-warning text-dark" style="width: 75%">75%</div>
            </div>
        </div>
    </div>

    <!-- Encadré Soft Skills -->
    <div class="mt-5" data-aos="fade-up">
        <h2 class="text-center mb-4">Soft Skills</h2>
        <div class="alert alert-light shadow-sm border rounded-3">
            <ul class="mb-0">
                <li><strong>Communication claire</strong> avec les équipes techniques et non techniques</li>
                <li><strong>Autonomie</strong> dans la gestion de projet</li>
                <li><strong>Esprit d’analyse</strong> et résolution de problèmes</li>
                <li><strong>Adaptabilité</strong> aux nouvelles technologies</li>
                <li><strong>Travail en équipe</strong> avec méthode Agile</li>
            </ul>
        </div>
    </div>
</div>
@endsection
