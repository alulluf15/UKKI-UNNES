@include('layouts.header')

<!-- Page Header Hero Banner -->
<div class="pgh">
    <div class="wrap">
        <nav aria-label="Breadcrumb" style="font-size:13px;opacity:0.8;margin-bottom:12px;">
            <a href="/beranda" style="text-decoration:underline;">Beranda</a> &rsaquo; <span>Donasi Dakwah</span>
        </nav>
        <h1>Donasi Dakwah UKKI UNNES</h1>
        <p>Dukung operasional syiar Islam, pembinaan mahasiswa muslim, dan kegiatan sosial keumatan di lingkungan Universitas Negeri Semarang.</p>
    </div>
</div>

<!-- Main Content Section -->
<section class="s" style="padding-top: 36px; padding-bottom: 70px;" aria-label="Saluran Donasi UKKI UNNES">
    <div class="wrap">
        <div class="dns-channels-grid">

            <!-- Kartu 1: Bank Rakyat Indonesia (BRI) -->
            <article class="dns-channel-card" aria-label="Donasi melalui Bank BRI">
                <div class="dns-logo-box">
                    <img src="/assets/img/donasi/logo-bri.svg"
                         alt="Logo Bank Rakyat Indonesia (BRI)"
                         width="265"
                         height="100"
                         fetchpriority="high"
                         class="dns-logo-img">
                </div>

                <div class="dns-spec-columns">
                    <div class="dns-spec-col">
                        <span class="dns-spec-label">No Rekening:</span>
                        <div class="dns-spec-value-row">
                            <span class="dns-spec-value" id="bri-acc-num">7214568901</span>
                            <span class="dns-copy-wrap">
                                <button type="button"
                                        class="dns-btn-pill-copy"
                                        command="--copy"
                                        commandfor="bri-acc-num"
                                        aria-label="Salin nomor rekening BRI">
                                    <svg class="dns-icon-copy" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                    <svg class="dns-icon-check" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                    <span>Salin</span>
                                </button>
                                <span class="dns-copy-tip" role="status"></span>
                            </span>
                        </div>
                    </div>

                    <div class="dns-spec-col">
                        <span class="dns-spec-label">Atas Nama:</span>
                        <span class="dns-spec-value">UKKI UNNES</span>
                    </div>
                </div>
            </article>

            <!-- Kartu 2: QRIS -->
            <article class="dns-channel-card" aria-label="Donasi melalui QRIS">
                <div class="dns-logo-box">
                    <img src="/assets/img/donasi/logo-qris.svg"
                         alt="Logo QRIS (Quick Response Code Indonesian Standard)"
                         width="264"
                         height="100"
                         fetchpriority="high"
                         class="dns-logo-img">
                </div>

                <div class="dns-spec-columns">
                    <div class="dns-spec-col">
                        <span class="dns-spec-label">No Rekening:</span>
                        <div class="dns-spec-value-row">
                            <span class="dns-spec-value" id="qris-nmid-num">ID1024356789012</span>
                            <span class="dns-copy-wrap">
                                <button type="button"
                                        class="dns-btn-pill-copy"
                                        command="--copy"
                                        commandfor="qris-nmid-num"
                                        aria-label="Salin nomor rekening QRIS">
                                    <svg class="dns-icon-copy" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                    <svg class="dns-icon-check" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                    <span>Salin</span>
                                </button>
                                <span class="dns-copy-tip" role="status"></span>
                            </span>
                        </div>
                    </div>

                    <div class="dns-spec-col">
                        <span class="dns-spec-label">Atas Nama:</span>
                        <span class="dns-spec-value">UKKI UNNES</span>
                    </div>
                </div>
            </article>

        </div>
    </div>
</section>

<script>
(function () {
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
