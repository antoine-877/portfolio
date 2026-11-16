<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        // Récupère les 3 premiers projets publiés,
        // classés selon leur position.
        $projects = Project::published()
            ->orderBy('position')
            ->take(3)
            ->get()

            // Sélectionne les informations nécessaires
            // pour les transmettre à la page Vue.
            ->map(fn(Project $project) => [
                'title' => $project->title,
                'slug' => $project->slug,
                'summary' => $project->summary,
                'cover_url' => $project->cover_url,
            ]);

        // Affiche la page Home.vue avec ses données.
        return Inertia::render('Home', [
            'author' => 'Antoine Mertens',
            'projects' => $projects,
        ]);
    }
}
