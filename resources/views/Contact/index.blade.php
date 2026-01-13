@extends('layouts.app')

@section('title', 'Contact - Aristote BAKALA')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-4" data-aos="fade-down">Contactez-moi</h1>

    <div class="row justify-content-center">
        <div class="col-md-8" data-aos="fade-up" data-aos-delay="200">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('contact.send') }}" novalidate>
                @csrf

                <div class="mb-4">
                    <label for="nom" class="form-label">Nom complet</label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom') }}" placeholder="Votre nom complet">
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">Adresse email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="exemple@domaine.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="message" class="form-label">Votre message</label>
                    <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="6" placeholder="Écrivez votre message ici...">{{ old('message') }}</textarea>
                    @error('message')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="text-center mb-5">
                    <button type="submit" class="btn btn-primary btn-lg px-5 shadow">
                        Envoyer
                        <i class="bi bi-send ms-2"></i>
                    </button>
                </div>
            </form>

            <hr>

            <div class="text-center mt-4" data-aos="fade-up" data-aos-delay="400">
                <h5>Ou contactez-moi directement :</h5>
                <p class="mb-1">
                    <i class="bi bi-envelope-fill me-2"></i>
                    <a href="mailto:yannaristote7@gmail.com">yannaristote7@gmail.com</a>
                </p>
                <p>
                    <i class="bi bi-telephone-fill me-2"></i>
                    062865165
                </p>

                <!-- Réseaux sociaux -->
                <div class="d-flex justify-content-center gap-3 mt-3">
                    <a href="https://instagram.com/Yann Aristote" target="_blank" class="social-icon instagram">
                        <i class="bi bi-instagram fs-4"></i>
                    </a>
                    <a href="https://facebook.com/Yann Aristote" target="_blank" class="social-icon facebook">
                        <i class="bi bi-facebook fs-4"></i>
                    </a>
                    <a href="https://github.com/yannaristote7" target="_blank" class="social-icon github">
                        <i class="bi bi-github fs-4"></i>
                    </a>
                    <a href="https://wa.me/24162865165" target="_blank" class="social-icon whatsapp">
                        <i class="bi bi-whatsapp fs-4"></i>
                    </a>
                    <a href="https://linkedin.com/in/Yann Aristote" target="_blank" class="social-icon linkedin">
                        <i class="bi bi-linkedin fs-4"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
