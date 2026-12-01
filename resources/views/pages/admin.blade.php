@include('layouts.header')
<div class="pgh"><div class="wrap"><h1>Dasbor Admin</h1><p>Kelola konten beranda serta agenda kegiatan UKKI.</p></div></div>
<section class="s"><div class="wrap admin-dashboard">
    @if(isset($_GET['success']))
        <p class="admin-notice" role="status">Perubahan beranda berhasil disimpan.</p>
    @endif
    @if(session('event_success'))
        <p class="admin-notice" role="status">{{ session('event_success') }}</p>
    @endif
    @if($errors->any())
        <div class="admin-errors" role="alert">
            <p>Periksa kembali data agenda:</p>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="card admin-content-card" aria-labelledby="admin-content-heading">
        <h2 id="admin-content-heading">Konten Beranda</h2>
        <form method="POST" action="{{ route('admin.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="admin-field">
                <label for="hero-title">Judul Utama</label>
                <input id="hero-title" type="text" name="hero_title" value="{{ $content['hero_title'] }}">
            </div>
            <div class="admin-field">
                <label for="hero-subtitle">Subjudul (Kabinet)</label>
                <input id="hero-subtitle" type="text" name="hero_subtitle" value="{{ $content['hero_subtitle'] }}">
            </div>
            <div class="admin-field">
                <label for="hero-desc">Deskripsi Singkat</label>
                <textarea id="hero-desc" name="hero_desc" rows="4">{{ $content['hero_desc'] }}</textarea>
            </div>
            <button type="submit" class="btn">Simpan Perubahan</button>
        </form>
    </section>

    <section class="admin-events" aria-labelledby="admin-events-heading">
        <div class="admin-events-heading">
            <div>
                <h2 id="admin-events-heading">Agenda Kegiatan</h2>
                <p>Tambahkan, perbarui, atau hapus agenda yang ditampilkan kepada publik.</p>
            </div>
            <details class="admin-event-create">
                <summary class="btn admin-add-event"><span aria-hidden="true">＋</span> Tambah agenda</summary>
                <form class="card admin-event-form" method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
                    @csrf
                    <h3>Agenda baru</h3>
                    <div class="admin-field">
                        <label for="new-title">Nama kegiatan</label>
                        <input id="new-title" name="title" value="{{ old('title') }}" required maxlength="255">
                    </div>
                    <div class="admin-field">
                        <label for="new-poster">Poster kegiatan</label>
                        <input id="new-poster" type="file" name="poster" accept="image/jpeg,image/png,image/webp" required>
                        <small>JPG, PNG, atau WebP; ukuran maksimal 5 MB.</small>
                    </div>
                    <div class="admin-field">
                        <label for="new-broadcast">Broadcast kegiatan</label>
                        <textarea id="new-broadcast" name="broadcast" rows="6" required>{{ old('broadcast') }}</textarea>
                    </div>
                    <div class="admin-form-columns">
                        <div class="admin-field">
                            <label for="new-scheduled-at">Waktu pelaksanaan</label>
                            <input id="new-scheduled-at" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" required>
                        </div>
                        <div class="admin-field">
                            <label for="new-location">Tempat pelaksanaan</label>
                            <input id="new-location" name="location" value="{{ old('location') }}" required maxlength="255">
                        </div>
                    </div>
                    <div class="admin-field">
                        <label for="new-department">Departemen / biro</label>
                        <select id="new-department" name="department" required>
                            <option value="">Pilih departemen</option>
                            @foreach($departments as $department)
                                <option value="{{ $department }}" @selected(old('department') === $department)>{{ $department }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn" type="submit">Publikasikan agenda</button>
                </form>
            </details>
        </div>

        @if($events->isNotEmpty())
            <div class="admin-event-list">
                @foreach($events as $event)
                    <details class="card admin-event-item">
                        <summary>
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($event->poster_path) }}" alt="" loading="lazy">
                            <span><strong>{{ $event->title }}</strong><small>{{ $event->scheduled_at->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y · H:i') }} WIB · {{ $event->department }}</small></span>
                            <span class="admin-edit-label">Ubah</span>
                        </summary>
                        <form class="admin-event-form" method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="admin-field">
                                <label for="event-{{ $event->id }}-title">Nama kegiatan</label>
                                <input id="event-{{ $event->id }}-title" name="title" value="{{ $event->title }}" required maxlength="255">
                            </div>
                            <div class="admin-field">
                                <label for="event-{{ $event->id }}-poster">Ganti poster (opsional)</label>
                                <input id="event-{{ $event->id }}-poster" type="file" name="poster" accept="image/jpeg,image/png,image/webp">
                            </div>
                            <div class="admin-field">
                                <label for="event-{{ $event->id }}-broadcast">Broadcast kegiatan</label>
                                <textarea id="event-{{ $event->id }}-broadcast" name="broadcast" rows="6" required>{{ $event->broadcast }}</textarea>
                            </div>
                            <div class="admin-form-columns">
                                <div class="admin-field">
                                    <label for="event-{{ $event->id }}-scheduled-at">Waktu pelaksanaan</label>
                                    <input id="event-{{ $event->id }}-scheduled-at" type="datetime-local" name="scheduled_at" value="{{ $event->scheduled_at->copy()->timezone('Asia/Jakarta')->format('Y-m-d\TH:i') }}" required>
                                </div>
                                <div class="admin-field">
                                    <label for="event-{{ $event->id }}-location">Tempat pelaksanaan</label>
                                    <input id="event-{{ $event->id }}-location" name="location" value="{{ $event->location }}" required maxlength="255">
                                </div>
                            </div>
                            <div class="admin-field">
                                <label for="event-{{ $event->id }}-department">Departemen / biro</label>
                                <select id="event-{{ $event->id }}-department" name="department" required>
                                    @foreach($departments as $department)
                                        <option value="{{ $department }}" @selected($event->department === $department)>{{ $department }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button class="btn" type="submit">Simpan perubahan</button>
                        </form>
                        <form class="admin-event-delete" method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Hapus agenda ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn admin-delete-button" type="submit">Hapus agenda</button>
                        </form>
                    </details>
                @endforeach
            </div>
        @else
            <p class="event-empty-state">Belum ada agenda. Gunakan tombol “Tambah agenda” untuk membuat yang pertama.</p>
        @endif
    </section>
</div></section>
@include('layouts.footer')
