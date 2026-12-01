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

        <div class="kg-acc-group">

            <!-- 1. Info Kebaikan Bulan April -->
            <details class="kg-acc-item" open>
                <summary class="kg-acc-trigger">Info Kebaikan Bulan April</summary>
                <div class="kg-acc-body">
                    <div class="kg-april-cards">
                        <article class="kg-april-card">
                            <h2 class="kg-april-title">PKMIT 1 Akbar</h2>
                            <p class="kg-april-desc">kegiatan pelatihan kepemimpinan mahasiswa Islam tingkat 1 yang dilaksanakan serentak melibatkan LDJ, LDF, dan LDK se-UNNES Raya</p>
                        </article>
                        <article class="kg-april-card">
                            <h2 class="kg-april-title">Sarasehan 1</h2>
                            <p class="kg-april-desc">Kegiatan Sarasehan Lembaga Dakwah Kampus se- Unnes Raya</p>
                        </article>
                        <article class="kg-april-card">
                            <h2 class="kg-april-title">Grand Opening Toseba X Growth Class</h2>
                            <p class="kg-april-desc">Kajian klasikal sekaligus pembukaan Toseba dan kelas menthoring Lembaga dakwah se-Unnes Raya</p>
                        </article>
                        <article class="kg-april-card">
                            <h2 class="kg-april-title">Traning Kaderisasi</h2>
                            <p class="kg-april-desc">pelatihan untuk membentuk, mendidik, dan mengembangkan anggota organisasi menjadi kader yang kompeten, loyal, dan militan.</p>
                        </article>
                        <article class="kg-april-card">
                            <h2 class="kg-april-title">Lokakarya kaderisasi</h2>
                            <p class="kg-april-desc">pertemuan yang bertujuan merumuskan, mengevaluasi, dan menyepakati sistem kaderisasi kedepannya.</p>
                        </article>
                        <article class="kg-april-card">
                            <h2 class="kg-april-title">Up grading dan halal bihalal 1</h2>
                            <p class="kg-april-desc">up grading internal fungsionaris UKKI sekaligus halal bihalal fungsionaris</p>
                        </article>
                    </div>
                </div>
            </details>

            <!-- 2. Info Kebaikan Bulan September -->
            <details class="kg-acc-item">
                <summary class="kg-acc-trigger">Info Kebaikan Bulan September</summary>
                <div class="kg-acc-body">
                    <div class="kg-sept-box">
                        <span class="kg-sept-badge">soon !!</span>
                    </div>
                </div>
            </details>

            <!-- 3. Event Spesial -->
            <details class="kg-acc-item">
                <summary class="kg-acc-trigger">Event Spesial</summary>
                <div class="kg-acc-body">
                    <div class="kg-sp-wrap">
                        <p class="kg-sp-intro">Event Spesial UKKI merupakan program unggulan yang diselenggarakan oleh UKKI Universitas Negeri Semarang sebagai bentuk kontribusi dakwah, edukasi, dan pelayanan umat dalam skala yang lebih luas dan berdampak. Kegiatan ini dirancang secara kreatif dan kolaboratif untuk menyatukan semangat keislaman, kepedulian sosial, dan kebersamaan sivitas akademika maupun masyarakat umum.</p>
                        <p class="kg-sp-subtitle">✨ Rangkaian Event Spesial UKKI dapat meliputi:</p>
                        <ul class="kg-sp-list">
                            <li>
                                <svg class="kg-sp-list-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>GRADIKA (Gema Ramadan di Kampus)</span>
                            </li>
                            <li>
                                <svg class="kg-sp-list-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>UNIFAW: lomba, bazar, dan pentas seni Islami, serta kajian akbar kepalestinaan</span>
                            </li>
                            <li>
                                <svg class="kg-sp-list-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Talksow Kemuslimaan dan Lomba lomba</span>
                            </li>
                            <li>
                                <svg class="kg-sp-list-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Kajian Akbar bersama narasumber inspiratif</span>
                            </li>
                            <li>
                                <svg class="kg-sp-list-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Aksi Sosial &amp; Pelayanan Umat: Donor darah, santunan, berbagi</span>
                            </li>
                            <li>
                                <svg class="kg-sp-list-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Peluncuran Program &amp; Gerakan Dakwah Kreatif</span>
                            </li>
                        </ul>
                        <blockquote class="kg-sp-quote">“Dakwah bukan hanya tentang bicara, tapi tentang gerak, karya, dan keteladanan.”</blockquote>
                        <p class="kg-sp-closing">Mari jadi bagian dari momen spesial ini. Gabung dan tebarkan kebermanfaatan bersama UKKI!</p>
                    </div>
                </div>
            </details>

            <!-- 4. Publikasi Kegiatan -->
            <details class="kg-acc-item">
                <summary class="kg-acc-trigger">Publikasi Kegiatan</summary>
                <div class="kg-acc-body">
                    <ol class="kg-pub-simple-list">
                        <li>Pelantikan dan rapat kerja</li>
                        <li>Temu perdana</li>
                        <li>Gradika (Gema Ramdhan di Kampus)</li>
                        <li>Pesantren kilat</li>
                        <li>Aksi kepalestinaan</li>
                        <li>Temu Mentor</li>
                        <li>Pkmit 1 Akbar</li>
                    </ol>
                </div>
            </details>

        </div>

        <!-- Lampiran Gambar (1 Kolom Lurus ke Bawah) -->
        <section class="kg-lampiran-section" aria-labelledby="kg-lampiran-heading">
            <h2 id="kg-lampiran-heading" class="kg-lampiran-heading">Lampiran</h2>
            <div class="kg-lampiran-stack">

                <article class="kg-lampiran-row">
                    <div class="kg-lampiran-photo-frame">
                        <img src="/assets/img/kegiatan/lampiran-sarasehan-1447.jpg"
                             alt="Sarasehan 1447/1448 H"
                             width="1024"
                             height="575"
                             loading="lazy"
                             class="kg-lampiran-thumb-img">
                    </div>
                    <div class="kg-lampiran-row-body">
                        <h3 class="kg-lampiran-row-title">Sarasehan 1447/1448 H</h3>
                    </div>
                </article>

                <article class="kg-lampiran-row">
                    <div class="kg-lampiran-logo-frame">
                        <img src="/assets/img/kegiatan/lampiran-muslimah-academy.png"
                             alt="Grand Opening Muslimah Accademi"
                             width="1024"
                             height="575"
                             loading="lazy"
                             class="kg-lampiran-logo-img">
                    </div>
                    <div class="kg-lampiran-row-body">
                        <h3 class="kg-lampiran-row-title">Grand Opening Muslimah Accademi</h3>
                    </div>
                </article>

                <article class="kg-lampiran-row">
                    <div class="kg-lampiran-logo-frame">
                        <img src="/assets/img/kegiatan/lampiran-toseba-growth-class.png"
                             alt="Grand Opening TOSEBA x Growth Class"
                             width="1024"
                             height="575"
                             loading="lazy"
                             class="kg-lampiran-logo-img">
                    </div>
                    <div class="kg-lampiran-row-body">
                        <h3 class="kg-lampiran-row-title">Grand Opening TOSEBA x Growth Class</h3>
                    </div>
                </article>

            </div>
        </section>

    </div>
</section>

@include('layouts.footer')
