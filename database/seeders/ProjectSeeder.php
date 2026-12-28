<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Add the three projects from the original HTML and CSS portfolio.
     * The newest record is shown first, so the last one here leads the page.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'VehicleGuard',
                'description' => 'A mobile app that sends alerts to nearby registered users to help track or locate a stolen vehicle faster.',
                'category' => 'Mobile App',
                'technologies' => 'Flutter, Dart',
                'image' => '/images/project-vehicleguard.jpg',
            ],
            [
                'title' => 'Mini Store Web System',
                'description' => 'A web system that stores and manages products like soap, milk, instant noodles, and shampoo.',
                'category' => 'Web System',
                'technologies' => 'HTML, CSS, JavaScript',
                'image' => '/images/project-ministore.jpg',
            ],
            [
                'title' => 'Furniture Web System',
                'description' => 'A web system that displays a list of furniture items along with their purposes.',
                'category' => 'Web System',
                'technologies' => 'JavaScript, React, HTML, CSS',
                'image' => '/images/project-furniture.png',
            ],
        ];

        foreach ($projects as $project) {
            Project::firstOrCreate(['title' => $project['title']], $project);
        }
    }
}
