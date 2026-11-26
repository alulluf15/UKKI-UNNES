@include('layouts.header')

<div class="pgh">
    <div class="wrap">
        <h1>Informasi UKKI</h1>
        <p>Pendataan dan pengumuman penting.</p>
    </div>
</div>

<section class="s" aria-label="Daftar Informasi UKKI">
    <div class="wrap">
        <div class="inf-stack">

            <!-- Informasi 1: Pendataan Mahasiswa Baru SNBP Muslim UNNES 2026 -->
            <article class="inf-card" aria-labelledby="inf-snbp-title">
                <div class="inf-media-col">
                    <button type="button"
                            class="inf-pamflet-trigger"
                            onclick="openPamfletModal()"
                            aria-label="Perbesar pamflet Pendataan Mahasiswa Baru SNBP Muslim UNNES 2026">
                        <img src="/assets/img/informasi/pendataan-maba-snbp-2026.jpg"
                             alt="Pamflet Pendataan Mahasiswa Baru Muslim UNNES 2026 Jalur SNBP"
                             width="576"
                             height="1024"
                             fetchpriority="high"
                             class="inf-pamflet-img">
                        <span class="inf-pamflet-bar">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                <line x1="11" y1="8" x2="11" y2="14"></line>
                                <line x1="8" y1="11" x2="14" y2="11"></line>
                            </svg>
                            <span>Perbesar Pamflet</span>
                        </span>
                    </button>
                </div>

                <div class="inf-content-col">
                    <div class="inf-header">
                        <span class="inf-badge">SNBP 2026</span>
                        <h2 id="inf-snbp-title" class="inf-title">Pendataan Mahasiswa Baru SNBP Muslim UNNES 2026</h2>
                    </div>

                    <div class="inf-prose">
                        <p class="inf-greeting">Assalamualaikum Warahmatullah Wabarakatuh</p>
                        <p>Haalloo teman-teman Mahasiswa Baru Muslim Universitas Negeri Semarang 2026🤗👋🏻</p>
                        <p>Selamat datang di Universitas Negeri Semarang. Kami dari UKM Unit Kegiatan Kerohanian Islam (UKKI) melakukan pendataan untuk seluruh Mahasiswa Baru Muslim UNNES 2026. Jangan lupa ajak teman-teman kamu untuk mengisi pendataan juga ya😉</p>
                    </div>

                    <div class="inf-steps-box">
                        <h3 class="inf-steps-title">Alur Verifikasi Mahasiswa Baru Muslim UNNES 2026</h3>
                        <ol class="inf-steps">
                            <li>
                                <div class="inf-step-body">
                                    <span>Klik linktr dibawah ini, lalu pilih sesuai fakultas</span>
                                    <a href="https://s.id/PendataanMabaMuslimUNNES2026"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inf-cta-link">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                                        </svg>
                                        <span>PendataanMabaMuslimUNNES2026</span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                            <polyline points="15 3 21 3 21 9"></polyline>
                                            <line x1="10" y1="14" x2="21" y2="3"></line>
                                        </svg>
                                    </a>
                                </div>
                            </li>
                            <li>
                                <div class="inf-step-body">
                                    <span>Mengisi Google Formulir yang telah dipilih sesuai fakultas</span>
                                </div>
                            </li>
                            <li>
                                <div class="inf-step-body">
                                    <span>Konfirmasi ke narahubung fakultas dengan format</span>
                                    <div class="inf-format-row">
                                        <code id="formatKonfirmasiText" class="inf-format-code">{Nama Lengkap_Program Studi_Jalur Masuk}</code>
                                        <span class="inf-copy-wrap">
                                            <button type="button"
                                                    class="inf-copy-btn"
                                                    command="--copy"
                                                    commandfor="formatKonfirmasiText"
                                                    aria-label="Salin format konfirmasi">
                                                <svg class="inf-icon-copy" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                                </svg>
                                                <svg class="inf-icon-check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                                <span>Salin</span>
                                            </button>
                                            <span class="inf-copy-tip" role="status"></span>
                                        </span>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="inf-step-body">
                                    <span>Masuk ke dalam saluran MABA MUSLIM UNNES 2026</span>
                                </div>
                            </li>
                        </ol>
                    </div>

                    <div class="inf-contact-box">
                        <div class="inf-contact-meta">
                            <span class="inf-section-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                                Narahubung
                            </span>
                            <a href="https://wa.me/62895351815952"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inf-contact-link">
                                <span id="narahubungNumber">0895351815952</span>
                                <span>(Shabrina)</span>
                            </a>
                        </div>

                        <span class="inf-copy-wrap">
                            <button type="button"
                                    class="inf-copy-btn"
                                    command="--copy"
                                    commandfor="narahubungNumber"
                                    aria-label="Salin nomor narahubung Shabrina">
                                <svg class="inf-icon-copy" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                </svg>
                                <svg class="inf-icon-check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Salin Nomor</span>
                            </button>
                            <span class="inf-copy-tip" role="status"></span>
                        </span>
                    </div>

                    <div class="inf-prose">
                        <p>Atas partisipasinya, kami ucapkan terima kasih banyak.</p>
                        <p>Sampai bertemu di Kampus Konservasi🍃</p>
                        <p>Jazakumullah Khairan Katsiran🙏🏻</p>
                    </div>

                    <div class="inf-socials-box">
                        <span class="inf-section-label">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m3 11 18-5v12L3 13v-2z"></path>
                                <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path>
                            </svg>
                            Official Account
                        </span>
                        <div class="inf-social-list">
                            <a href="https://instagram.com/ukki_unnes"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inf-social-pill">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                </svg>
                                <span>Instagram: instagram.com/ukki_unnes</span>
                            </a>
                            <span class="inf-social-pill">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path>
                                    <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon>
                                </svg>
                                <span>YouTube: UKKI UNNES Official</span>
                            </span>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Informasi 2: Survei dan Serapaspirasi UKKI -->
            <article class="inf-next-card" aria-labelledby="inf-survei-title">
                <div class="inf-next-media">
                    <img src="/assets/img/informasi/survei-serap-aspirasi-logo.png"
                         alt="Logo UKKI UNNES"
                         width="1024"
                         height="576"
                         loading="lazy"
                         class="inf-next-logo">
                </div>
                <div class="inf-next-body">
                    <span class="inf-next-badge">Segera Hadir</span>
                    <h2 id="inf-survei-title" class="inf-next-title">Survei dan Serapaspirasi UKKI</h2>
                    <p class="inf-next-caption">NEXT PAMFLET AND CAPTION</p>
                </div>
            </article>

        </div>
    </div>
</section>

<!-- Native Lightbox Dialog untuk Pratinjau Pamflet -->
<dialog id="pamfletModal" class="inf-dialog" closedby="any" aria-labelledby="pamfletModalTitle">
    <div class="inf-dialog-header">
        <h3 id="pamfletModalTitle" class="inf-dialog-title">Pamflet Pendataan Maba Muslim UNNES 2026</h3>
        <button type="button" class="inf-dialog-close" onclick="closePamfletModal()" aria-label="Tutup pratinjau pamflet">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>
    <div class="inf-dialog-body">
        <img src="/assets/img/informasi/pendataan-maba-snbp-2026.jpg"
             alt="Pamflet Pendataan Mahasiswa Baru Muslim UNNES 2026 Jalur SNBP"
             width="576"
             height="1024"
             fetchpriority="low"
             loading="lazy"
             class="inf-dialog-img">
    </div>
</dialog>

<script>
(function () {
    const pamfletDialog = document.getElementById('pamfletModal');

    window.openPamfletModal = function () {
        if (pamfletDialog && typeof pamfletDialog.showModal === 'function') {
            pamfletDialog.showModal();
        }
    };

    window.closePamfletModal = function () {
        if (pamfletDialog && typeof pamfletDialog.close === 'function') {
            pamfletDialog.close();
        }
    };

    if (pamfletDialog && !('closedBy' in HTMLDialogElement.prototype)) {
        pamfletDialog.addEventListener('click', function (event) {
            if (event.target !== pamfletDialog) return;
            const rect = pamfletDialog.getBoundingClientRect();
            const isDialogContent = (
                rect.top <= event.clientY &&
                event.clientY <= rect.top + rect.height &&
                rect.left <= event.clientX &&
                event.clientX <= rect.left + rect.width
            );
            if (!isDialogContent) {
                pamfletDialog.close();
            }
        });
    }

    const timers = new WeakMap();
    let lastMessage = '';

    function reportCopy(button, ok) {
        const tip = button.nextElementSibling;
        clearTimeout(timers.get(button));
        button.removeAttribute('data-copied');
        button.removeAttribute('data-failed');

        let message = ok ? 'Tersalin' : 'Gagal menyalin';
        if (message === lastMessage) message += '\u00A0';
        lastMessage = message;

        if (tip) tip.textContent = '';
        void button.offsetWidth;
        button.setAttribute(ok ? 'data-copied' : 'data-failed', '');
        if (tip) {
            requestAnimationFrame(function () {
                tip.textContent = message;
            });
        }

        timers.set(button, setTimeout(function () {
            button.removeAttribute('data-copied');
            button.removeAttribute('data-failed');
            if (tip) tip.textContent = '';
        }, 2000));
    }

    function legacyCopy(text) {
        const previousFocus = document.activeElement;
        const field = Object.assign(document.createElement('textarea'), { value: text });
        field.setAttribute('readonly', '');
        field.style.cssText = 'position:fixed;inset-block-start:0;opacity:0';
        document.body.append(field);
        field.select();
        try {
            return document.execCommand('copy');
        } finally {
            field.remove();
            if (previousFocus && typeof previousFocus.focus === 'function') {
                previousFocus.focus({ preventScroll: true });
            }
        }
    }

    async function copyTarget(button, target) {
        if (!target) return;
        const text = target.matches('input, textarea') ? target.value : target.innerText.trim();
        if (!text) return;
        try {
            if (!navigator.clipboard) throw new Error('Clipboard unavailable');
            await navigator.clipboard.writeText(text);
            reportCopy(button, true);
        } catch {
            try {
                if (!legacyCopy(text)) throw new Error('Copy failed');
                reportCopy(button, true);
            } catch {
                reportCopy(button, false);
            }
        }
    }

    if ('CommandEvent' in window) {
        document.addEventListener('command', function (event) {
            if (event.command === '--copy') {
                copyTarget(event.source, event.target);
            }
        }, true);
    } else {
        document.addEventListener('click', function (event) {
            if (event.defaultPrevented) return;
            const button = event.target.closest('button[command="--copy"]');
            if (!button) return;
            const target = document.getElementById(button.getAttribute('commandfor'));
            if (target) copyTarget(button, target);
        });
    }
})();
</script>

@include('layouts.footer')
