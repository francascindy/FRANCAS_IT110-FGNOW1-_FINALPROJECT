<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_see_saved_projects_with_the_newest_first()
    {
        Project::factory()->create(['title' => 'Older project']);
        Project::factory()->create(['title' => 'Newer project']);

        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio', false)
            ->has('projects', 2)
            ->where('projects.0.title', 'Newer project')
        );
    }
}
