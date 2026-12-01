<?php

namespace Tests\Feature;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventAgendaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_an_agenda(): void
    {
        Storage::fake('public');
        $admin = $this->withSession(['is_admin' => true]);
        $scheduledAt = now()->addDays(3)->format('Y-m-d\TH:i');

        $admin->post(route('admin.events.store'), [
            'title' => 'Kajian Kampus',
            'poster' => UploadedFile::fake()->createWithContent(
                'kajian.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/r7sAAAAASUVORK5CYII=')
            ),
            'broadcast' => 'Mari hadir bersama.',
            'scheduled_at' => $scheduledAt,
            'location' => 'Masjid Ulul Albab',
            'department' => 'Syiar',
        ])->assertRedirect(route('admin'));

        $event = Event::firstOrFail();
        $this->assertSame('Kajian Kampus', $event->title);
        $this->assertSame('Syiar', $event->department);
        $this->assertSame(
            Carbon::createFromFormat('Y-m-d\TH:i', $scheduledAt, 'Asia/Jakarta')->utc()->format('Y-m-d H:i:s'),
            $event->scheduled_at->format('Y-m-d H:i:s')
        );
        Storage::disk('public')->assertExists($event->poster_path);

        $admin->put(route('admin.events.update', $event), [
            'title' => 'Kajian Kampus Terbaru',
            'broadcast' => 'Informasi terbaru.',
            'scheduled_at' => now()->addDays(4)->format('Y-m-d\TH:i'),
            'location' => 'Aula',
            'department' => 'Kaderisasi',
        ])->assertRedirect(route('admin'));

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Kajian Kampus Terbaru',
            'department' => 'Kaderisasi',
        ]);

        $admin->delete(route('admin.events.destroy', $event))
            ->assertRedirect(route('admin'));
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
        Storage::disk('public')->assertMissing($event->poster_path);
    }

    public function test_event_department_and_poster_are_validated(): void
    {
        Storage::fake('public');

        $this->withSession(['is_admin' => true])
            ->post(route('admin.events.store'), [
                'title' => 'Agenda tidak valid',
                'poster' => UploadedFile::fake()->create('poster.txt', 10, 'text/plain'),
                'broadcast' => 'Broadcast',
                'scheduled_at' => now()->addDay()->format('Y-m-d\TH:i'),
                'location' => 'UNNES',
                'department' => 'Departemen Tidak Terdaftar',
            ])
            ->assertSessionHasErrors(['poster', 'department']);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_event_management_requires_admin_authentication(): void
    {
        $this->post(route('admin.events.store'), [])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('events', 0);
    }

    public function test_homepage_shows_only_the_two_nearest_upcoming_events(): void
    {
        $this->makeEvent('Agenda Terlama', now()->addDays(5));
        $this->makeEvent('Agenda Terdekat', now()->addDay());
        $this->makeEvent('Agenda Kedua', now()->addDays(2));
        $this->makeEvent('Agenda Lampau', now()->subDay());

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Agenda Terdekat', 'Agenda Kedua'])
            ->assertSee('role="timer"', false)
            ->assertDontSee('Agenda Terlama')
            ->assertDontSee('Agenda Lampau');
    }

    public function test_public_agenda_lists_events_and_detail_escapes_broadcast_content(): void
    {
        $past = $this->makeEvent('Agenda lampau', now()->subDay(), '<script>alert(1)</script>');
        $future = $this->makeEvent('Agenda berikutnya', now()->addDay());

        $this->get('/kegiatan')
            ->assertOk()
            ->assertSeeInOrder(['Agenda berikutnya', 'Agenda lampau'])
            ->assertSee('Telah berlalu')
            ->assertDontSee('Info Kebaikan Bulan April')
            ->assertDontSee('Info Kebaikan Bulan September')
            ->assertDontSee('Event Spesial')
            ->assertDontSee('Publikasi Kegiatan')
            ->assertDontSee('Lampiran');

        $this->get(route('kegiatan.detail', $past))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('Masjid Ulul Albab');

        $this->get(route('kegiatan.detail', $future))->assertOk();
    }

    private function makeEvent(string $title, $scheduledAt, string $broadcast = 'Informasi kegiatan'): Event
    {
        return Event::create([
            'title' => $title,
            'poster_path' => 'events/poster.jpg',
            'broadcast' => $broadcast,
            'scheduled_at' => $scheduledAt,
            'location' => 'Masjid Ulul Albab',
            'department' => 'Syiar',
        ]);
    }
}
