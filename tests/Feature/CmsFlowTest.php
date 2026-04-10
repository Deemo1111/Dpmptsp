<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\News;
use App\Models\Page;
use App\Models\PopupSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('DPMPTSP Kabupaten Kediri');
    }

    public function test_homepage_popup_slideshow_is_rendered_for_active_popup_items_in_manual_order(): void
    {
        PopupSetting::create([
            'title' => 'Popup Kedua',
            'image_path' => 'popup-settings/popup-2.jpg',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        PopupSetting::create([
            'title' => 'Popup Pertama',
            'image_path' => 'popup-settings/popup-1.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        PopupSetting::create([
            'title' => 'Popup Tanpa Gambar',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('welcome-popup', false)
            ->assertSee('data-popup-session-key', false)
            ->assertSee('data-popup-slides', false)
            ->assertSee('data-popup-prev', false)
            ->assertSee('data-popup-next', false)
            ->assertSee('setInterval', false)
            ->assertSeeInOrder(['Popup Pertama', 'Popup Kedua'])
            ->assertDontSee('Popup Tanpa Gambar');
    }

    public function test_homepage_popup_is_hidden_when_no_valid_active_popup_exists(): void
    {
        PopupSetting::create([
            'title' => 'Popup Nonaktif',
            'image_path' => 'popup-settings/popup.jpg',
            'sort_order' => 1,
            'is_active' => false,
        ]);

        PopupSetting::create([
            'title' => 'Popup Tanpa Gambar',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-popup-session-key', false)
            ->assertDontSee('data-popup-slides', false)
            ->assertDontSee('Popup Nonaktif')
            ->assertDontSee('Popup Tanpa Gambar');
    }

    public function test_admin_must_login_to_access_popup_settings(): void
    {
        $this->get('/admin/popup-settings')->assertRedirect('/admin/login');
    }

    public function test_admin_can_create_popup_settings(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/admin/popup-settings', [
                'title' => 'Popup Baru',
                'image' => UploadedFile::fake()->image('popup.jpg', 1200, 900),
                'sort_order' => 3,
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/popup-settings')
            ->assertSessionHas('status');

        $setting = PopupSetting::query()->first();

        $this->assertNotNull($setting);
        $this->assertSame('Popup Baru', $setting->title);
        $this->assertSame(3, $setting->sort_order);
        $this->assertTrue($setting->is_active);
        $this->assertNotNull($setting->image_path);
        Storage::disk('public')->assertExists($setting->image_path);
    }

    public function test_admin_can_update_and_delete_popup_settings(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $setting = PopupSetting::create([
            'title' => 'Popup Lama',
            'image_path' => UploadedFile::fake()->image('old.jpg')->store('popup-settings', 'public'),
            'sort_order' => 5,
            'is_active' => false,
        ]);

        $oldImage = $setting->image_path;

        $this->actingAs($user)
            ->put('/admin/popup-settings/'.$setting->id, [
                'title' => 'Popup Update',
                'image' => UploadedFile::fake()->image('new.jpg', 1200, 900),
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/popup-settings');

        $setting->refresh();

        $this->assertSame('Popup Update', $setting->title);
        $this->assertSame(1, $setting->sort_order);
        $this->assertTrue($setting->is_active);
        $this->assertNotSame($oldImage, $setting->image_path);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($setting->image_path);

        $currentImage = $setting->image_path;

        $this->actingAs($user)
            ->delete('/admin/popup-settings/'.$setting->id)
            ->assertRedirect('/admin/popup-settings')
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('popup_settings', ['id' => $setting->id]);
        Storage::disk('public')->assertMissing($currentImage);
    }

    public function test_admin_must_login_to_access_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_open_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
        $this->actingAs($user)->get('/admin')->assertOk();
    }

    public function test_admin_login_is_locked_for_fifteen_minutes_after_five_failed_attempts(): void
    {
        Log::shouldReceive('warning')
            ->once()
            ->withArgs(function (string $message, array $context): bool {
                return $message === 'Admin login locked out after too many failed attempts.'
                    && $context['email'] === 'admin@example.com'
                    && $context['ip'] === '127.0.0.1';
            });

        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        foreach (range(1, 5) as $attempt) {
            $response = $this->post('/admin/login', [
                'email' => 'admin@example.com',
                'password' => 'wrong-password',
            ]);

            $response->assertSessionHasErrors('email');
        }

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }

    public function test_admin_login_lockout_does_not_extend_when_retried_during_cooldown(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        foreach (range(1, 5) as $attempt) {
            $this->post('/admin/login', [
                'email' => 'admin@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $rateLimiterKey = 'admin@example.com|127.0.0.1';
        $availableBeforeRetry = RateLimiter::availableIn($rateLimiterKey);

        $this->travel(5)->seconds();

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $availableAfterRetry = RateLimiter::availableIn($rateLimiterKey);

        $this->assertLessThanOrEqual($availableBeforeRetry - 4, $availableAfterRetry);

        $this->travel(15)->minutes();

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect('/admin');
    }

    public function test_lockout_countdown_is_still_visible_when_login_page_is_refreshed(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        foreach (range(1, 5) as $attempt) {
            $this->post('/admin/login', [
                'email' => 'admin@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('data-lockout-alert', false)
            ->assertSee('data-lockout-seconds', false);
    }

    public function test_successful_admin_login_clears_failed_attempt_counter(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        foreach (range(1, 2) as $attempt) {
            $this->post('/admin/login', [
                'email' => 'admin@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->assertSame(0, RateLimiter::attempts('admin@example.com|127.0.0.1'));
    }

    public function test_only_published_page_is_available_publicly(): void
    {
        $published = Page::create([
            'title' => 'Profil',
            'slug' => 'profil',
            'excerpt' => 'Ringkasan',
            'content' => '<p>Konten</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        Page::create([
            'title' => 'Draft',
            'slug' => 'draft',
            'excerpt' => 'Ringkasan',
            'content' => '<p>Konten draft</p>',
            'status' => 'draft',
        ]);

        $this->get('/halaman/'.$published->slug)->assertOk();
        $this->get('/halaman/draft')->assertNotFound();
    }

    public function test_news_listing_only_shows_published_items(): void
    {
        $published = News::create([
            'title' => 'Berita Publish',
            'slug' => 'berita-publish',
            'excerpt' => 'Excerpt publish',
            'content' => '<p>Konten publish</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        News::create([
            'title' => 'Berita Draft',
            'slug' => 'berita-draft',
            'excerpt' => 'Excerpt draft',
            'content' => '<p>Konten draft</p>',
            'status' => 'draft',
        ]);

        $this->get('/berita')
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee('Berita Draft');

        $this->get('/berita/'.$published->slug)->assertOk();
        $this->get('/berita/berita-draft')->assertNotFound();
    }

    public function test_menu_cannot_create_third_level_structure(): void
    {
        $user = User::factory()->create();
        $page = Page::create([
            'title' => 'Profil',
            'slug' => 'profil',
            'excerpt' => 'Ringkasan',
            'content' => '<p>Konten</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $root = Menu::create([
            'title' => 'Root',
            'slug' => 'root',
            'type' => 'page',
            'page_id' => $page->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $child = Menu::create([
            'title' => 'Child',
            'slug' => 'child',
            'parent_id' => $root->id,
            'type' => 'page',
            'page_id' => $page->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post('/admin/menus', [
                'title' => 'Grandchild',
                'slug' => 'grandchild',
                'parent_id' => $child->id,
                'type' => 'page',
                'page_id' => $page->id,
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertSessionHasErrors('parent_id');
    }

    public function test_menu_custom_url_accepts_only_safe_urls(): void
    {
        $user = User::factory()->create();

        foreach ([
            'https://example.com',
            'http://example.com',
            '/layanan',
            '?tab=profil',
            '#bagian',
        ] as $url) {
            $this->actingAs($user)
                ->post('/admin/menus', [
                    'title' => 'Link '.md5($url),
                    'slug' => 'link-'.substr(md5($url), 0, 10),
                    'type' => 'custom_url',
                    'custom_url' => $url,
                    'sort_order' => 1,
                    'is_active' => 1,
                ])
                ->assertSessionDoesntHaveErrors('custom_url');
        }

        foreach ([
            'javascript:alert(1)',
            'data:text/html,<script>alert(1)</script>',
            'ftp://example.com',
            'berita',
        ] as $url) {
            $this->actingAs($user)
                ->post('/admin/menus', [
                    'title' => 'Blocked '.md5($url),
                    'slug' => 'blocked-'.substr(md5($url), 0, 10),
                    'type' => 'custom_url',
                    'custom_url' => $url,
                    'sort_order' => 1,
                    'is_active' => 1,
                ])
                ->assertSessionHasErrors('custom_url');
        }
    }
}
