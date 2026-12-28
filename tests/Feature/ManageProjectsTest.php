<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ManageProjectsTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_owner_can_open_manage_projects()
    {
        $this->actingAsOwner()->get('/manage/projects')->assertOk();
    }

    public function test_the_owner_can_add_a_project()
    {
        $this->actingAsOwner()->post('/manage/projects', $this->projectData())->assertRedirect('/manage/projects');

        $this->assertDatabaseHas('projects', ['title' => 'Campus Map']);
    }

    public function test_the_owner_can_edit_a_project()
    {
        $project = Project::factory()->create();

        $this->actingAsOwner()
            ->put("/manage/projects/{$project->id}", $this->projectData(['title' => 'New title']))
            ->assertRedirect('/manage/projects');

        $this->assertSame('New title', $project->fresh()->title);
    }

    public function test_the_owner_can_delete_a_project()
    {
        $project = Project::factory()->create();

        $this->actingAsOwner()->delete("/manage/projects/{$project->id}")->assertRedirect('/manage/projects');

        $this->assertModelMissing($project);
    }

    #[DataProvider('invalidProjects')]
    public function test_an_invalid_project_shows_an_error_and_is_not_saved(array $changes, string $field)
    {
        $this->actingAsOwner()
            ->post('/manage/projects', $this->projectData($changes))
            ->assertSessionHasErrors($field);

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_an_invalid_edit_keeps_the_saved_project()
    {
        $project = Project::factory()->create(['title' => 'Keep me']);

        $this->actingAsOwner()
            ->put("/manage/projects/{$project->id}", $this->projectData(['title' => '']))
            ->assertSessionHasErrors('title');

        $this->assertSame('Keep me', $project->fresh()->title);
    }

    #[DataProvider('managementRequests')]
    public function test_signed_out_visitors_are_sent_to_sign_in(string $method, string $url)
    {
        Project::factory()->create();

        $this->call($method, $url, $this->projectData())->assertRedirect('/login');

        $this->assertDatabaseCount('projects', 1);
    }

    #[DataProvider('managementRequests')]
    public function test_signed_in_non_owners_are_denied(string $method, string $url)
    {
        Project::factory()->create();

        $this->actingAs(User::factory()->create())
            ->call($method, $url, $this->projectData())
            ->assertForbidden();

        $this->assertDatabaseCount('projects', 1);
        $this->assertDatabaseMissing('projects', ['title' => 'Campus Map']);
    }

    public static function invalidProjects(): array
    {
        return [
            'no title' => [['title' => ''], 'title'],
            'unsafe link' => [['project_url' => 'javascript:alert(1)'], 'project_url'],
            'bad image' => [['image' => 'photo.png'], 'image'],
        ];
    }

    public static function managementRequests(): array
    {
        return [
            'open page' => ['GET', '/manage/projects'],
            'add' => ['POST', '/manage/projects'],
            'edit' => ['PUT', '/manage/projects/1'],
            'delete' => ['DELETE', '/manage/projects/1'],
        ];
    }

    private function actingAsOwner(): static
    {
        return $this->actingAs(User::factory()->owner()->create());
    }

    private function projectData(array $changes = []): array
    {
        return [
            'title' => 'Campus Map',
            'description' => 'Helps students find rooms.',
            'category' => 'Web System',
            'technologies' => 'Laravel, Vue',
            'project_url' => 'https://example.com',
            'image' => null,
            ...$changes,
        ];
    }
}
