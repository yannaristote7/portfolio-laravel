@extends('layouts.app')

@section('title', 'Mes Projets')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Mes Projets</h1>

    <div class="row">
        @foreach($projects as $index => $project)
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
            <div class="card shadow-sm h-100 border-0 rounded-4 overflow-hidden" style="transition: transform 0.3s ease;">
                @if($project->image_path)
                <img src="{{ asset('storage/' . $project->image_path) }}" class="card-img-top" alt="{{ $project->title }}" style="object-fit: cover; height: 200px;">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">{{ $project->title }}</h5>
                    <p class="card-text text-muted flex-grow-1">{{ Str::limit($project->description, 120) }}</p>
                    @if($project->url)
                    <a href="{{ $project->url }}" target="_blank" class="btn btn-primary mt-auto align-self-start shadow-sm">
                        Voir le projet
                        <i class="bi bi-box-arrow-up-right ms-2"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- CSS pour l'effet hover -->
<style>
.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}
</style>
@endsection
