<?php

namespace Tests\Feature;

use App\Models\Commodity;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_home_and_commodities_catalog_are_accessible(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Institut Pertanian Nusantara')
            ->assertSee('Katalog Komoditas Kebun Percobaan');

        $this->get('/komoditas')
            ->assertOk()
            ->assertSee('Padi Inpari Nusantara IPN-8')
            ->assertSee('Oryza sativa L.');

        $this->get('/komoditas/padi-inpari-nusantara-ipn-8')
            ->assertOk()
            ->assertSee('Petak A1')
            ->assertSee('Oryza sativa L.');
    }

    public function test_guest_is_redirected_to_login_and_admin_or_editor_can_authenticate(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $editor = User::where('email', 'editor@ipn.ac.id')->firstOrFail();

        $this->post('/login', [
            'email' => $editor->email,
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($editor);
    }

    public function test_editor_is_forbidden_from_user_management_and_master_modules(): void
    {
        $editor = User::where('email', 'editor@ipn.ac.id')->firstOrFail();

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/commodities')->assertOk();
        $this->actingAs($editor)->get('/admin/news')->assertOk();
        $this->actingAs($editor)->get('/admin/announcements')->assertOk();

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->post('/admin/users', [])->assertForbidden();
        $this->actingAs($editor)->get('/admin/study-programs')->assertForbidden();
        $this->actingAs($editor)->get('/admin/facilities')->assertForbidden();
    }

    public function test_admin_can_crud_users_and_study_programs(): void
    {
        $admin = User::where('email', 'admin@ipn.ac.id')->firstOrFail();

        $this->actingAs($admin)->get('/admin/users')->assertOk();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@ipn.ac.id',
            'role' => 'editor',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'email' => 'editor.baru@ipn.ac.id',
            'role' => 'editor',
        ]);

        $this->actingAs($admin)->post('/admin/study-programs', [
            'name' => 'Teknik Pertanian Presisi',
            'degree' => 'S1',
            'accreditation' => 'Unggul (A)',
            'description' => 'Program studi rekayasa alat dan sistem pertanian cerdas.',
        ])->assertRedirect('/admin/study-programs');

        $this->assertDatabaseHas('study_programs', [
            'slug' => 'teknik-pertanian-presisi',
        ]);
    }

    public function test_commodity_crud_validates_input_generates_unique_slug_and_renders_publicly(): void
    {
        $editor = User::where('email', 'editor@ipn.ac.id')->firstOrFail();

        // Validation error when required fields are empty
        $this->actingAs($editor)
            ->post('/admin/commodities', ['name' => ''])
            ->assertSessionHasErrors(['name', 'scientific_name', 'category', 'plot_location', 'harvest_season', 'status', 'description']);

        // Create commodity
        $payload = [
            'name' => 'Kedelai Hitam Nusantara',
            'scientific_name' => 'Glycine max (L.) Merr.',
            'category' => 'Pangan',
            'plot_location' => 'Petak A6',
            'harvest_season' => '85 HST',
            'status' => 'aktif',
            'description' => 'Varietas kedelai hitam tahan naungan untuk riset agroforestri.',
            'is_featured' => '1',
        ];

        $this->actingAs($editor)
            ->post('/admin/commodities', $payload)
            ->assertRedirect('/admin/commodities');

        // Duplicate name creates unique slug
        $this->actingAs($editor)
            ->post('/admin/commodities', $payload)
            ->assertRedirect('/admin/commodities');

        $this->assertDatabaseHas('commodities', ['slug' => 'kedelai-hitam-nusantara']);
        $this->assertDatabaseHas('commodities', ['slug' => 'kedelai-hitam-nusantara-2']);

        $created = Commodity::where('slug', 'kedelai-hitam-nusantara')->firstOrFail();

        $this->get('/komoditas/' . $created->slug)
            ->assertOk()
            ->assertSee('Kedelai Hitam Nusantara')
            ->assertSee('Glycine max (L.) Merr.');
    }

    public function test_commodity_image_upload_uses_configured_storage_disk(): void
    {
        Storage::fake('public');
        $editor = User::where('email', 'editor@ipn.ac.id')->firstOrFail();

        $file = UploadedFile::fake()->image('kacang-tanah.jpg', 600, 400);

        $this->actingAs($editor)->post('/admin/commodities', [
            'name' => 'Kacang Tanah IPN-2',
            'scientific_name' => 'Arachis hypogaea L.',
            'category' => 'Pangan',
            'plot_location' => 'Petak A7',
            'harvest_season' => '95 HST',
            'status' => 'aktif',
            'description' => 'Varietas kacang tanah unggul tahan bercak daun.',
            'image' => $file,
        ])->assertRedirect('/admin/commodities');

        $commodity = Commodity::where('slug', 'kacang-tanah-ipn-2')->firstOrFail();
        $this->assertNotNull($commodity->image_path);
        Storage::disk('public')->assertExists($commodity->image_path);
    }
}
