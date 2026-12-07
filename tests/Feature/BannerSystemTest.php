<?php

namespace Tests\Feature;

use App\Livewire\Admin\AboutSettings;
use App\Livewire\Admin\HomeSettings;
use App\Models\HeroSlide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BannerSystemTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        Role::firstOrCreate(['name' => 'Super Admin']);
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole('Super Admin');
        $this->actingAs($admin);

        return $admin;
    }

    public function test_admin_can_create_home_hero_slide_and_it_renders_clickable_on_home(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $file = UploadedFile::fake()->image('hero-banner.jpg', 1200, 600);

        Livewire::test(HomeSettings::class)
            ->call('createSlide')
            ->set('slide_new_image', $file)
            ->set('slide_link', '/books')
            ->set('slide_sort_order', 1)
            ->set('slide_status', true)
            ->call('storeSlide')
            ->assertHasNoErrors();

        $slide = HeroSlide::where('page', 'home')->firstOrFail();
        Storage::disk('public')->assertExists($slide->image);

        $this->assertDatabaseHas('media', ['path' => $slide->image]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(asset('storage/'.$slide->image))
            ->assertSee('href="/books"', false);
    }

    public function test_new_hero_slide_requires_an_image(): void
    {
        $this->actingAsAdmin();

        Livewire::test(HomeSettings::class)
            ->call('createSlide')
            ->set('slide_link', '/books')
            ->call('storeSlide')
            ->assertHasErrors('slide_new_image');

        $this->assertDatabaseCount('hero_slides', 0);
    }

    public function test_admin_can_upload_branding_boxes_and_display_on_home(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $boxImage = UploadedFile::fake()->image('promo.jpg', 600, 400);

        Livewire::test(HomeSettings::class)
            ->set('boxes.1.title', 'Book Fair Offer')
            ->set('boxes.1.link', '/book-fair')
            ->set('boxes.1.image', $boxImage)
            ->call('save')
            ->assertHasNoErrors();

        $path = setting('branding_box_1_image');
        $this->assertNotEmpty($path);
        Storage::disk('public')->assertExists($path);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(asset('storage/'.$path))
            ->assertSee('href="/book-fair"', false);
    }

    public function test_about_settings_saves_mission_heading_and_about_slides(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $file = UploadedFile::fake()->image('about-slide.jpg', 1200, 450);

        Livewire::test(AboutSettings::class)
            ->set('about_mission_heading', 'আমাদের লক্ষ্য')
            ->set('about_mission', '<p>Mission details</p>')
            ->call('save')
            ->assertHasNoErrors();

        Livewire::test(AboutSettings::class)
            ->call('createSlide')
            ->set('slide_new_image', $file)
            ->set('slide_link', '/books')
            ->call('storeSlide')
            ->assertHasNoErrors();

        $slide = HeroSlide::where('page', 'about')->firstOrFail();

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('আমাদের লক্ষ্য')
            ->assertSee(asset('storage/'.$slide->image));
    }

    public function test_imageless_slide_does_not_render_broken_storage_img(): void
    {
        HeroSlide::create([
            'title' => 'Text Only Slide',
            'image' => null,
            'status' => true,
            'sort_order' => 0,
            'page' => 'home',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Text Only Slide')
            ->assertDontSee(asset('storage/').'"', false);
    }

    public function test_home_about_background_image_renders_even_without_bangla_text(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $bg = UploadedFile::fake()->image('hero-bg.jpg', 1920, 800);

        Livewire::test(HomeSettings::class)
            ->set('home_section_title', 'অনার্য পাবলিকেশন্স লি.')
            ->set('home_about_bangla', '')
            ->set('home_about_image', $bg)
            ->call('save')
            ->assertHasNoErrors();

        $path = setting('home_about_image');
        $this->assertNotEmpty($path);
        Storage::disk('public')->assertExists($path);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(asset('storage/'.$path))
            ->assertSee('অনার্য পাবলিকেশন্স লি.');
    }
}
