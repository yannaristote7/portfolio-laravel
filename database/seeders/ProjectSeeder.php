<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'YamsDrive',
                'description' => 'Application web de gestion et partage sécurisé de documents pour les entreprises.',
                'url' => 'https://example.com/yamsdrive',
                'image_path' => 'projects/yamsdrive.svg',
            ],
            [
                'title' => 'YamsSupport',
                'description' => 'Système professionnel de gestion de tickets clients avec Laravel et Vue.js.',
                'url' => 'https://example.com/yamssupport',
                'image_path' => 'projects/yamssupport.svg',
            ],
            [
                'title' => 'Portfolio Personnel',
                'description' => 'Portfolio moderne développé avec Laravel, Bootstrap 5 et animations AOS pour présenter mes compétences et projets.',
                'url' => 'https://example.com/portfolio',
                'image_path' => 'projects/Aris.jpeg',
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['title' => $project['title']], // évite les doublons
                $project
            );
        }
    }
}
