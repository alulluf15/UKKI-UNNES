<?php

namespace App\Http\Controllers;

use App\Models\Auth;
use App\Models\Content;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $content = Content::get();
        return view('pages.admin', [
            'content' => $content,
            'events' => Event::orderBy('scheduled_at')->get(),
            'departments' => Event::DEPARTMENTS,
            'pageTitle' => 'Dasbor Admin - UKKI UNNES',
            'activePage' => 'admin'
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $heroTitle = $request->input('hero_title');
        $heroSubtitle = $request->input('hero_subtitle');
        $heroDesc = $request->input('hero_desc');

        Content::update([
            'hero_title' => $heroTitle,
            'hero_subtitle' => $heroSubtitle,
            'hero_desc' => $heroDesc
        ]);

        if ($request->hasFile('hero_bg') && $request->file('hero_bg')->isValid()) {
            $uploadDir = public_path('assets/img');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $request->file('hero_bg')->move($uploadDir, 'hero-bg.jpg');
        }

        return redirect()->route('admin', ['success' => 1]);
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'poster' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'broadcast' => ['required', 'string', 'max:10000'],
            'scheduled_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'location' => ['required', 'string', 'max:255'],
            'department' => ['required', Rule::in(Event::DEPARTMENTS)],
        ]);

        $validated['poster_path'] = $request->file('poster')->store('events', 'public');
        $validated['scheduled_at'] = Carbon::createFromFormat('Y-m-d\TH:i', $validated['scheduled_at'], 'Asia/Jakarta')->utc();
        unset($validated['poster']);
        Event::create($validated);

        return redirect()->route('admin')->with('event_success', 'Agenda berhasil ditambahkan.');
    }

    public function updateEvent(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'broadcast' => ['required', 'string', 'max:10000'],
            'scheduled_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'location' => ['required', 'string', 'max:255'],
            'department' => ['required', Rule::in(Event::DEPARTMENTS)],
        ]);

        if ($request->hasFile('poster')) {
            Storage::disk('public')->delete($event->poster_path);
            $validated['poster_path'] = $request->file('poster')->store('events', 'public');
        }
        $validated['scheduled_at'] = Carbon::createFromFormat('Y-m-d\TH:i', $validated['scheduled_at'], 'Asia/Jakarta')->utc();
        unset($validated['poster']);
        $event->update($validated);

        return redirect()->route('admin')->with('event_success', 'Agenda berhasil diperbarui.');
    }

    public function destroyEvent(Event $event): RedirectResponse
    {
        Storage::disk('public')->delete($event->poster_path);
        $event->delete();

        return redirect()->route('admin')->with('event_success', 'Agenda berhasil dihapus.');
    }
}
