<?php

namespace Tests\Feature;

use App\Livewire\Admin\BlogCategories;
use App\Livewire\Admin\BlogForm;
use App\Livewire\Admin\Blogs;
use App\Livewire\Admin\BlogTags;
use App\Livewire\Admin\EventForm;
use App\Livewire\Admin\Events;
use App\Livewire\BlogComments;
use App\Livewire\BlogLike;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\Comment;
use App\Models\Event;
use App\Models\Like;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AdminBlogsAndEventsCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
        Permission::firstOrCreate(['name' => 'manage-blogs']);
        Permission::firstOrCreate(['name' => 'manage-events']);
        $role = Role::firstOrCreate(['name' => 'Super Admin']);
        $role->givePermissionTo(['manage-blogs', 'manage-events']);

        $this->admin = User::factory()->create(['email_verified_at' => now()]);
        $this->admin->assignRole('Super Admin');
    }

    public function test_blog_categories_and_tags_crud_with_bengali_and_duplicate_names(): void
    {
        Livewire::actingAs($this->admin)
            ->test(BlogCategories::class)
            ->call('create')
            ->set('name', 'সাহিত্য')
            ->set('description', '')
            ->call('store')
            ->assertHasNoErrors()
            ->call('create')
            ->set('name', 'সাহিত্য')
            ->call('store')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('blog_categories', 2);
        $category = BlogCategory::firstOrFail();
        $this->assertNotEmpty($category->slug);
        $this->assertNull($category->description);

        Livewire::actingAs($this->admin)
            ->test(BlogTags::class)
            ->call('create')
            ->set('name', 'কবিতা')
            ->call('store')
            ->assertHasNoErrors()
            ->call('create')
            ->set('name', 'কবিতা')
            ->call('store')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('blog_tags', 2);
        $tag = BlogTag::firstOrFail();
        $this->assertNotEmpty($tag->slug);

        // Cannot delete category/tag while attached to a blog
        $blog = Blog::create([
            'title' => 'Attached Post',
            'slug' => 'attached-post',
            'blog_category_id' => $category->id,
            'status' => 'published',
        ]);
        $blog->tags()->sync([$tag->id]);

        Livewire::actingAs($this->admin)
            ->test(BlogCategories::class)
            ->call('delete', $category->id)
            ->assertHasNoErrors();
        $this->assertDatabaseHas('blog_categories', ['id' => $category->id]);

        Livewire::actingAs($this->admin)
            ->test(BlogTags::class)
            ->call('delete', $tag->id)
            ->assertHasNoErrors();
        $this->assertDatabaseHas('blog_tags', ['id' => $tag->id]);

        // Detach and delete cleanly
        $blog->delete();

        Livewire::actingAs($this->admin)
            ->test(BlogCategories::class)
            ->call('delete', $category->id)
            ->call('delete', $category->id)
            ->assertHasNoErrors();
        $this->assertDatabaseMissing('blog_categories', ['id' => $category->id]);

        Livewire::actingAs($this->admin)
            ->test(BlogTags::class)
            ->call('delete', $tag->id)
            ->call('delete', $tag->id)
            ->assertHasNoErrors();
        $this->assertDatabaseMissing('blog_tags', ['id' => $tag->id]);
    }

    public function test_blog_create_upload_edit_remove_image_frontend_and_delete_cleans_comments_and_likes(): void
    {
        $category = BlogCategory::create(['name' => 'প্রবন্ধ', 'slug' => 'probondho']);
        $tag = BlogTag::create(['name' => 'বই', 'slug' => 'boi']);

        $featured1 = UploadedFile::fake()->image('blog1.jpg', 800, 450);

        Livewire::actingAs($this->admin)
            ->test(BlogForm::class)
            ->set('title', 'বাংলা নতুন ব্লগ')
            ->set('content', '<p>বিস্তারিত <strong>কনটেন্ট</strong></p>')
            ->set('blog_category_id', (string) $category->id)
            ->set('tags', [(string) $tag->id])
            ->set('author', '')
            ->set('meta_title', '')
            ->set('meta_description', '')
            ->set('status', 'published')
            ->set('featured_image', $featured1)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.blogs'));

        // Duplicate Bengali title should also create a distinct slug without error
        Livewire::actingAs($this->admin)
            ->test(BlogForm::class)
            ->set('title', 'বাংলা নতুন ব্লগ')
            ->set('status', 'draft')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('blogs', 2);

        $blog = Blog::orderBy('id')->firstOrFail();
        $originalSlug = $blog->slug;
        $this->assertNotEmpty($originalSlug);
        $this->assertEquals($this->admin->name, $blog->author);
        $this->assertNotNull($blog->published_at);
        $this->assertNotNull($blog->featured_image);
        Storage::disk('public')->assertExists($blog->featured_image);

        // Frontend blog index, category filter, tag filter, and show page all render
        $this->get(route('blog.index'))->assertStatus(200)->assertSee('বাংলা নতুন ব্লগ');
        $this->get(route('blog.index', ['category' => $category->slug]))->assertStatus(200);
        $this->get(route('blog.index', ['tag' => $tag->slug]))->assertStatus(200);
        $this->get(route('blog.show', $blog->slug))->assertStatus(200)->assertSee('বাংলা নতুন ব্লগ');

        // User can like and comment on the blog
        Livewire::actingAs($this->admin)
            ->test(BlogLike::class, ['blogId' => $blog->id])
            ->call('toggle')
            ->assertSet('liked', true);

        Livewire::actingAs($this->admin)
            ->test(BlogComments::class, ['blogId' => $blog->id])
            ->set('body', 'দারুণ লেখা!')
            ->call('addComment')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('likes', 1);
        $this->assertDatabaseCount('comments', 1);

        // Edit blog: preserve slug when title unchanged, and remove featured image
        Livewire::actingAs($this->admin)
            ->test(BlogForm::class, ['blog' => $blog->id])
            ->call('removeFeaturedImage')
            ->set('content', '<p>আপডেটেড কনটেন্ট</p>')
            ->call('save')
            ->assertHasNoErrors();

        $blog->refresh();
        $this->assertEquals($originalSlug, $blog->slug);
        $this->assertNull($blog->featured_image);

        // Deleting blog removes polymorphic comments & likes too
        Livewire::actingAs($this->admin)
            ->test(Blogs::class)
            ->call('delete', $blog->id)
            ->call('delete', $blog->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
        $this->assertEquals(0, Comment::where('commentable_type', Blog::class)->where('commentable_id', $blog->id)->count());
        $this->assertEquals(0, Like::where('likeable_type', Blog::class)->where('likeable_id', $blog->id)->count());
    }

    public function test_quill_inline_image_upload_endpoint(): void
    {
        $img = UploadedFile::fake()->image('inline.png', 600, 400);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.upload.image'), ['image' => $img]);

        $response->assertStatus(200)->assertJsonStructure(['location']);
        $this->assertDatabaseCount('media', 1);

        $bad = UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf');
        $this->actingAs($this->admin)
            ->postJson(route('admin.upload.image'), ['image' => $bad])
            ->assertStatus(422);
    }

    public function test_event_create_upload_edit_toggle_major_frontend_and_delete(): void
    {
        $eventImg1 = UploadedFile::fake()->image('event1.jpg', 1200, 600);

        // Create event with Bengali title and empty nullable date/venue
        Livewire::actingAs($this->admin)
            ->test(EventForm::class)
            ->set('title', 'একুশে বইমেলা অনুষ্ঠান')
            ->set('date', '')
            ->set('venue', '')
            ->set('description', '<p>অনুষ্ঠানের <strong>বিস্তারিত</strong> তথ্য</p>')
            ->set('status', 'published')
            ->set('is_major', true)
            ->set('image', $eventImg1)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.events'));

        // Duplicate Bengali title succeeds cleanly
        Livewire::actingAs($this->admin)
            ->test(EventForm::class)
            ->set('title', 'একুশে বইমেলা অনুষ্ঠান')
            ->set('date', '2026-02-21')
            ->set('venue', 'বাংলা একাডেমি')
            ->set('status', 'draft')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('events', 2);

        $event = Event::orderBy('id')->firstOrFail();
        $originalSlug = $event->slug;
        $this->assertNotEmpty($originalSlug);
        $this->assertNull($event->date);
        $this->assertNull($event->venue);
        $this->assertTrue($event->is_major);
        $this->assertNotNull($event->image);
        Storage::disk('public')->assertExists($event->image);

        // Admin edit page (uses slug route key) renders 200
        $this->actingAs($this->admin)
            ->get(route('admin.events.edit', $event))
            ->assertStatus(200);

        // Frontend index and show render cleanly, and meta description strips HTML tags
        $this->get(route('events.index'))->assertStatus(200)->assertSee('একুশে বইমেলা অনুষ্ঠান');
        $showResponse = $this->get(route('events.show', $event->slug))->assertStatus(200);
        $showResponse->assertDontSee('<strong>বিস্তারিত</strong>"');

        // Edit event: preserve slug when title unchanged, remove image, set date
        Livewire::actingAs($this->admin)
            ->test(EventForm::class, ['event' => $event->slug])
            ->call('removeImage')
            ->set('date', '2026-03-15')
            ->set('venue', 'ঢাকা')
            ->call('save')
            ->assertHasNoErrors();

        $event->refresh();
        $this->assertEquals($originalSlug, $event->slug);
        $this->assertNull($event->image);
        $this->assertEquals('2026-03-15', $event->date?->format('Y-m-d'));
        $this->assertEquals('ঢাকা', $event->venue);

        // Toggle major & delete
        Livewire::actingAs($this->admin)
            ->test(Events::class)
            ->call('toggleMajor', $event->id)
            ->assertHasNoErrors();

        $this->assertFalse($event->fresh()->is_major);

        Livewire::actingAs($this->admin)
            ->test(Events::class)
            ->call('delete', $event->id)
            ->call('delete', $event->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }
}
