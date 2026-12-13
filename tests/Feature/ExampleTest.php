<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Profile::flush();
        Setting::flush();

        Profile::query()->create([
            'name' => 'Mugo Alfred Karimi',
            'title' => 'Full-Stack Software Engineer',
            'tagline' => 'Transforming Ideas Into Innovative Digital Experiences.',
            'bio' => 'I design and build thoughtful digital products.',
            'about' => 'A longer introduction about my work and approach.',
            'email' => 'hello@mugoalfred.dev',
            'phone' => '+254 712 345 678',
            'location' => 'Nairobi, Kenya',
            'availability' => 'Available for select projects',
            'years_experience' => 6,
        ]);

        $category = Category::query()->create(['name' => 'Web Platforms']);

        Project::query()->create([
            'category_id' => $category->id,
            'title' => 'Test Project',
            'short_description' => 'A project used for automated testing.',
            'description' => 'A detailed description of the test project.',
            'technologies' => 'Laravel, PHP, MySQL',
            'is_published' => true,
            'is_featured' => true,
        ]);

        Post::query()->create([
            'post_category_id' => null,
            'user_id' => null,
            'title' => 'Test Article',
            'excerpt' => 'An article used for automated testing.',
            'content' => '<p>Testing the blog.</p>',
            'reading_time' => 3,
            'is_published' => true,
            'published_at' => now(),
        ]);
    }

    public function test_the_home_page_returns_a_successful_response(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Mugo Alfred Karimi')
            ->assertSee('Transforming Ideas Into Innovative Digital Experiences.');
    }

    public function test_project_pages_are_publicly_accessible(): void
    {
        $this->get('/projects')->assertOk()->assertSee('Test Project');
        $this->get('/projects/test-project')->assertOk()->assertSee('Test Project');
    }

    public function test_blog_pages_are_publicly_accessible(): void
    {
        $this->get('/blog')->assertOk()->assertSee('Test Article');
        $this->get('/blog/test-article')->assertOk()->assertSee('Test Article');
    }

    public function test_contact_form_stores_a_message(): void
    {
        $this->post('/contact', [
            'name' => 'Jane Client',
            'email' => 'jane@example.com',
            'phone' => '0700000000',
            'subject' => 'A new project',
            'message' => 'I would love to discuss a new Laravel project with you.',
        ])->assertRedirect(route('contact.show'));

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'jane@example.com',
            'subject' => 'A new project',
            'is_read' => false,
        ]);

        $this->assertSame(1, ContactMessage::query()->count());
    }

    public function test_the_contact_honeypot_rejects_spam(): void
    {
        $this->post('/contact', [
            'name' => 'Spam Bot',
            'email' => 'spam@example.com',
            'subject' => 'Cheap offers',
            'message' => 'This message is definitely long enough to pass validation.',
            'website' => 'https://spam.example.com',
        ])->assertSessionHasErrors('website');

        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_administrators_can_sign_in_and_access_the_dashboard(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
            'is_admin' => true,
        ]);

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();

        $this->get('/admin')->assertOk()->assertSee('Dashboard');
        $this->get('/admin/projects')->assertOk();
        $this->get('/admin/settings')->assertOk();
    }

    public function test_non_administrators_cannot_sign_in_to_the_admin_area(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password',
            'is_admin' => false,
        ]);

        $this->post('/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_non_administrators_are_forbidden_from_the_admin_area(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }
}
