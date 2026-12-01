@include('layouts.header')

<div class="pgh">
    <div class="wrap">
        <nav aria-label="Breadcrumb" class="event-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span aria-hidden="true">›</span>
            <a href="{{ route('kegiatan') }}">Kegiatan &amp; Agenda</a>
            <span aria-hidden="true">›</span>
            <span aria-current="page">{{ $event->title }}</span>
        </nav>
        <h1>{{ $event->title }}</h1>
    </div>
</div>

<section class="s event-detail-section">
    <article class="wrap event-detail">
        <h2 class="event-detail-heading">{{ $event->title }}</h2>
        <div class="event-detail-overview">
            <img class="event-detail-poster"
                 src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($event->poster_path) }}"
                 alt="Poster {{ $event->title }}">
            <section class="event-meta" aria-label="Informasi pelaksanaan kegiatan">
                <h3>Informasi Kegiatan</h3>
                <dl>
                    <div>
                        <dt>Waktu</dt>
                        <dd><time datetime="{{ $event->scheduled_at->toIso8601String() }}">{{ $event->scheduled_at->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y · H:i') }} WIB</time></dd>
                    </div>
                    <div>
                        <dt>Tempat</dt>
                        <dd>{{ $event->location }}</dd>
                    </div>
                    <div>
                        <dt>Departemen</dt>
                        <dd>{{ $event->department }}</dd>
                    </div>
                    <div>
                        <dt>Status</dt>
                        <dd>
                            @if($event->scheduled_at->isPast())
                                Telah berlalu
                            @elseif($event->scheduled_at->isBefore(now()->addDays(7)))
                                <span role="timer" aria-label="Waktu tersisa sebelum kegiatan dimulai" data-countdown="{{ $event->scheduled_at->toIso8601String() }}">Menghitung waktu kegiatan…</span>
                            @else
                                Akan datang
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>
        </div>
        <section class="event-broadcast" aria-labelledby="event-broadcast-heading">
            <h2 id="event-broadcast-heading">Broadcast Kegiatan</h2>
            <div class="event-broadcast-copy">{{ $event->broadcast }}</div>
        </section>
        <a class="btn event-back-link" href="{{ route('kegiatan') }}">← Kembali ke kegiatan</a>
    </article>
</section>

@include('layouts.footer')
