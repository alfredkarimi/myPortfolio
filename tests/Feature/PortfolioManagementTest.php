<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_does_not_create_projects_or_blog_content(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, Project::query()->withTrashed()->count());
        $this->assertSame(0, Post::query()->withTrashed()->count());
        $this->assertSame(0, Category::query()->count());
        $this->assertSame(0, PostCategory::query()->count());
        $this->assertSame(0, Tag::query()->count());
        $this->assertDatabaseCount('post_tag', 0);
    }

    public function test_admin_can_add_a_project_without_technologies(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'title' => 'My Manual Project',
            'short_description' => 'A project added by hand.',
            'description' => 'Detailed notes about the project.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.projects.index'));

        $project = Project::query()->where('title', 'My Manual Project')->firstOrFail();

        $this->assertNull($project->technologies);
        $this->assertSame([], $project->techList());

        $this->get(route('projects.index'))->assertOk()->assertSee('My Manual Project');
        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee('My Manual Project')
            ->assertDontSee('Technology');
    }

    public function test_admin_can_add_a_blog_post(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'My Manual Article',
            'content' => '<p>Written by hand.</p>',
            'is_published' => '1',
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('title', 'My Manual Article')->firstOrFail();

        $this->get(route('blog.index'))->assertOk()->assertSee('My Manual Article');
        $this->get(route('blog.show', $post))->assertOk()->assertSee('My Manual Article');
    }
}
