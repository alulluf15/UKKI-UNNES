@include('layouts.header')

<!-- Header Banner Halaman -->
<div class="pgh">
    <div class="wrap">
        <nav aria-label="Breadcrumb" style="display:flex;align-items:center;gap:8px;font-size:12.5px;color:rgba(255,255,255,0.75);margin-bottom:12px;">
            <a href="/beranda" style="color:inherit;">Beranda</a>
            <span aria-hidden="true">›</span>
            <span>Program &amp; Layanan</span>
            <span aria-hidden="true">›</span>
            <span style="color:#f6d65a;">Kegiatan &amp; Agenda</span>
        </nav>
        <h1>Kegiatan &amp; Agenda UKKI</h1>
        <p>Rangkaian agenda dakwah, pembinaan kader, sinergi kelembagaan, dan program keumatan Kabinet Satu Simfoni UKKI UNNES.</p>
    </div>
</div>

<section class="s" style="padding-top:36px;padding-bottom:70px;" aria-label="Daftar Kegiatan dan Agenda UKKI">
    <div class="wrap">
        <section class="event-list-section" aria-labelledby="event-list-heading">
            <div class="event-section-heading">
                <div>
                    <h2 id="event-list-heading">Agenda UKKI</h2>
                    <p>Informasi kegiatan terbaru dari seluruh departemen dan biro.</p>
                </div>
            </div>
            @if($events->isNotEmpty())
                <div class="event-card-grid">
                    @foreach($events as $event)
                        <article class="event-card">
                            <a class="event-card-poster-link" href="{{ route('kegiatan.detail', $event) }}" aria-label="Lihat detail {{ $event->title }}">
                                <img class="event-card-poster" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($event->poster_path) }}" alt="Poster {{ $event->title }}" loading="lazy">
                            </a>
                            <div class="event-card-content">
                                <span class="event-department">{{ $event->department }}</span>
                                <h3><a href="{{ route('kegiatan.detail', $event) }}">{{ $event->title }}</a></h3>
                                <p class="event-card-meta">
                                    <time datetime="{{ $event->scheduled_at->toIso8601String() }}">{{ $event->scheduled_at->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y · H:i') }} WIB</time>
                                    <span>{{ $event->location }}</span>
                                </p>
                                <p class="event-status">
                                    @if($event->scheduled_at->isPast())
                                        Telah berlalu
                                    @elseif($event->scheduled_at->isBefore(now()->addDays(7)))
                                        <span role="timer" aria-label="Waktu tersisa sebelum kegiatan dimulai" data-countdown="{{ $event->scheduled_at->toIso8601String() }}">Menghitung waktu kegiatan…</span>
                                    @else
                                        Akan datang
                                    @endif
                                </p>
                                <a class="btn event-card-link" href="{{ route('kegiatan.detail', $event) }}">Lihat detail <span aria-hidden="true">→</span></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="event-empty-state">Belum ada agenda yang dipublikasikan.</p>
            @endif
        </section>
    </div>
</section>

@include('layouts.footer')
