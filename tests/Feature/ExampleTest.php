<?php

namespace Tests\Feature;

use App\Http\Controllers\HomeController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_return_successful_response(): void
    {
        $routes = [
            '/',
            '/beranda',
            '/kegiatan',
            '/berita',
            '/informasi',
            '/profil',
            '/kabinet',
            '/departemen',
            '/lembaga',
            '/store-ukki',
            '/donasi',
            '/lainnya',
            '/admin/login',
            '/admin/masuk',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    public function test_admin_requires_authentication(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');

        $dashboardResponse = $this->get('/admin/dashboard');
        $dashboardResponse->assertRedirect('/admin/login');
    }

    public function test_homepage_opens_profile_video_in_a_centered_dialog(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="profileVideoDialog"', false)
            ->assertSee('<dialog', false)
            ->assertSee('data-open-profile-video', false)
            ->assertSee('Tonton Video Profil')
            ->assertSee('data-profile-video', false)
            ->assertSee('muted', false)
            ->assertSee('playsinline', false)
            ->assertSee('/assets/video/profil-ukki.mp4', false)
            ->assertSee('/assets/img/profil-video-poster.jpg', false);
    }

    public function test_department_covers_and_member_photos_follow_filename_convention(): void
    {
        $departments = app(HomeController::class)->getDepartmentsData();
        $ph = collect($departments)->firstWhere('slug', 'ph');
        $dna = collect($departments)->firstWhere('slug', 'dna');

        $this->assertContains('/assets/img/departemen/masul-cover-1.jpg', $ph['structure']['masul']['cover_images']);
        $this->assertContains('/assets/img/departemen/dna-cover-1.jpg', $dna['cover_images']);
        $this->assertContains('/assets/img/departemen/dna-anggota-1.jpg', array_column($dna['members_images'], 'src'));

        $response = $this->get('/departemen');
        $response->assertOk()
            ->assertSee('Pengurus Harian (PH)')
            ->assertSee("Wamas'ul")
            ->assertSee('Sampul sebelumnya')
            ->assertSee('Departemen', false);

        $detailHtml = app(HomeController::class)->departemenDetail('dna')->render();
        $this->assertStringContainsString('/assets/img/departemen/dna-anggota-1.jpg', $detailHtml);
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $response = $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'ukkiunnes2026',
        ]);

        $response->assertRedirect('/admin');

        $adminResponse = $this->withSession(['is_admin' => true])->get('/admin');
        $adminResponse->assertStatus(200);

        $customDashboardResponse = $this->withSession(['is_admin' => true])->get('/admin/dashboard');
        $customDashboardResponse->assertStatus(200);
    }
}
