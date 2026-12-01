function toast(m){
    var t = document.getElementById('toast');
    if(!t) return;
    t.textContent = m;
    t.style.display = 'block';
    clearTimeout(t._t);
    t._t = setTimeout(function(){ t.style.display = 'none'; }, 2600);
}

document.addEventListener('DOMContentLoaded', function(){
    const htmlEl = document.documentElement;
    const manifestLink = document.querySelector('link[rel="manifest"]');

    if ('serviceWorker' in navigator && manifestLink) {
        navigator.serviceWorker.register(new URL('sw.js', manifestLink.href)).catch(function(error) {
            console.error('Service worker registration failed:', error);
        });
    }

    const countdowns = Array.from(document.querySelectorAll('[data-countdown]'));
    if (countdowns.length) {
        let countdownTimer;
        function updateEventCountdowns() {
            const now = Date.now();
            let hasUpcomingEvents = false;
            countdowns.forEach(function(countdown) {
                if (!countdown.hasAttribute('data-countdown')) return;
                const scheduledAt = new Date(countdown.dataset.countdown).getTime();
                const remaining = scheduledAt - now;
                if (!Number.isFinite(scheduledAt) || remaining <= 0) {
                    countdown.textContent = 'Telah berlalu';
                    countdown.removeAttribute('data-countdown');
                    return;
                }
                hasUpcomingEvents = true;

                const totalSeconds = Math.floor(remaining / 1000);
                const days = Math.floor(totalSeconds / 86400);
                const hours = Math.floor((totalSeconds % 86400) / 3600);
                const minutes = Math.floor((totalSeconds % 3600) / 60);
                const seconds = totalSeconds % 60;
                countdown.textContent = (days ? days + ' hari ' : '')
                    + String(hours).padStart(2, '0') + ' jam '
                    + String(minutes).padStart(2, '0') + ' menit '
                    + String(seconds).padStart(2, '0') + ' detik lagi';
            });
            if (!hasUpcomingEvents && countdownTimer) window.clearInterval(countdownTimer);
            return hasUpcomingEvents;
        }

        if (updateEventCountdowns()) countdownTimer = window.setInterval(updateEventCountdowns, 1000);
    }

    const profileVideoDialog = document.getElementById('profileVideoDialog');
    const profileVideo = profileVideoDialog && profileVideoDialog.querySelector('[data-profile-video]');
    const profileVideoStatus = profileVideoDialog && profileVideoDialog.querySelector('[data-profile-video-status]');

    if (profileVideoDialog && profileVideo && profileVideoStatus) {
        document.querySelectorAll('[data-open-profile-video]').forEach(function(button) {
            button.addEventListener('click', function() {
                if (typeof profileVideoDialog.showModal !== 'function') {
                    profileVideoStatus.textContent = 'Dialog video tidak didukung browser ini. Silakan gunakan browser yang lebih baru.';
                    return;
                }

                profileVideoDialog.showModal();
                const playback = profileVideo.play();
                if (playback && typeof playback.catch === 'function') {
                    playback.catch(function() {
                        profileVideoStatus.textContent = 'Video tidak dapat diputar otomatis. Tekan tombol putar pada pemutar.';
                    });
                }
            });
        });

        profileVideoDialog.addEventListener('close', function() {
            profileVideo.pause();
            profileVideo.currentTime = 0;
        });

        profileVideoDialog.addEventListener('click', function(event) {
            if (event.target === profileVideoDialog) profileVideoDialog.close();
        });

        profileVideo.addEventListener('error', function() {
            profileVideoStatus.textContent = 'Video tidak dapat dimuat. Silakan coba muat ulang halaman.';
        });
    }

    // =========================================================================
    // 1. Theme Management (Footer & Mobile Drawer Switcher)
    // =========================================================================
    function applyTheme(theme) {
        htmlEl.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);

        document.querySelectorAll('[data-theme-logo]').forEach(function(logo) {
            logo.src = theme === 'dark' ? logo.dataset.logoDark : logo.dataset.logoLight;
        });

        const themeText = document.getElementById('themeToggleText');
        const themeIcon = document.getElementById('themeBtnIcon');

        if(themeText) {
            themeText.textContent = theme === 'dark' ? 'Mode Gelap' : 'Mode Terang';
        }
        if(themeIcon) {
            themeIcon.textContent = theme === 'dark' ? '🌙' : '☀️';
        }
    }

    const savedTheme = localStorage.getItem('theme') || 'light';
    applyTheme(savedTheme);

    function toggleTheme() {
        const currentTheme = htmlEl.getAttribute('data-theme') || 'light';
        const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
        applyTheme(nextTheme);
    }

    const footerThemeBtn = document.getElementById('footerThemeToggle');
    if(footerThemeBtn){
        footerThemeBtn.addEventListener('click', toggleTheme);
    }

    const mobileThemeBtn = document.getElementById('mobileThemeToggle');
    if(mobileThemeBtn){
        mobileThemeBtn.addEventListener('click', function(){
            toggleTheme();
            toast('Tema berhasil diubah');
        });
    }

    // =========================================================================
    // 2. Realistic Dynamic Prayer Time System & Live Clock (Semarang / WIB)
    // =========================================================================
    const FIVE_PRAYERS = [
        { name: 'Subuh', time: '04:15', minutes: 255 },
        { name: 'Dzuhur', time: '11:45', minutes: 705 },
        { name: 'Ashar', time: '15:05', minutes: 905 },
        { name: 'Maghrib', time: '17:55', minutes: 1075 },
        { name: 'Isya', time: '19:05', minutes: 1145 }
    ];

    function calculateNextPrayer() {
        const now = new Date();
        const nowMinutes = now.getHours() * 60 + now.getMinutes();

        let next = FIVE_PRAYERS[0]; // default Subuh esok hari
        for (let i = 0; i < FIVE_PRAYERS.length; i++) {
            if (nowMinutes <= FIVE_PRAYERS[i].minutes) {
                next = FIVE_PRAYERS[i];
                break;
            }
        }
        return next;
    }

    function padZero(num) {
        return num < 10 ? '0' + num : num;
    }

    // Live Digital Clock (HH : MM : SS)
    function tickDigitalClock() {
        const now = new Date();
        const h = padZero(now.getHours());
        const m = padZero(now.getMinutes());
        const s = padZero(now.getSeconds());

        const clockEl = document.getElementById('prayerLiveClock');
        if (clockEl) {
            clockEl.textContent = `${h} : ${m} : ${s}`;
        }
    }

    // Dynamic Indonesian Date Formatter
    function updateIndonesianDate() {
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const now = new Date();
        const str = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;

        const dateEl = document.getElementById('prayerModalDate');
        if (dateEl) {
            dateEl.textContent = str;
        }
    }

    function refreshPrayerUI() {
        const next = calculateNextPrayer();
        const prayerNameEl = document.getElementById('prayerName');
        const prayerTimeEl = document.getElementById('prayerTime');

        if (prayerNameEl) prayerNameEl.textContent = next.name;
        if (prayerTimeEl) prayerTimeEl.textContent = next.time;

        // Highlight next prayer card row with "Berikutnya" badge
        document.querySelectorAll('.prayer-card-row').forEach(function(row){
            if (row.getAttribute('data-name') === next.name) {
                row.classList.add('is-next');
            } else {
                row.classList.remove('is-next');
            }
        });
    }

    // Initialize prayer UI & clock
    refreshPrayerUI();
    tickDigitalClock();
    updateIndonesianDate();

    // Intervals
    setInterval(tickDigitalClock, 1000);
    setInterval(refreshPrayerUI, 30000);

    // =========================================================================
    // 3. Prayer Modal Dialog Open & Close Controls
    // =========================================================================
    const prayerModal = document.getElementById('prayerModal');
    const openPrayerBtn = document.getElementById('pr');
    const closePrayerBtn = document.getElementById('closePrayerModal');

    function openPrayerModal() {
        if (prayerModal) {
            prayerModal.classList.add('active');
            document.body.style.overflow = 'hidden';
            tickDigitalClock();
            refreshPrayerUI();
        }
    }

    function closePrayerModal() {
        if (prayerModal) {
            prayerModal.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    if (openPrayerBtn) {
        openPrayerBtn.addEventListener('click', function(e){
            e.preventDefault();
            e.stopPropagation();
            openPrayerModal();
        });
    }

    if (closePrayerBtn) {
        closePrayerBtn.addEventListener('click', function(e){
            e.stopPropagation();
            closePrayerModal();
        });
    }

    if (prayerModal) {
        prayerModal.addEventListener('click', function(e){
            if (e.target === prayerModal) {
                closePrayerModal();
            }
        });
    }

    // =========================================================================
    // 4. Mobile Navigation Drawer Toggle
    // =========================================================================
    const burgerBtn = document.getElementById('bg');
    const mobileDrawer = document.getElementById('mobileDrawer');
    const closeDrawerBtn = document.getElementById('closeDrawer');

    if(burgerBtn && mobileDrawer){
        burgerBtn.addEventListener('click', function(e){
            e.stopPropagation();
            mobileDrawer.classList.toggle('active');
        });

        if(closeDrawerBtn){
            closeDrawerBtn.addEventListener('click', function(){
                mobileDrawer.classList.remove('active');
            });
        }

        // Close when clicking outside content (on backdrop)
        mobileDrawer.addEventListener('click', function(e){
            if(e.target === mobileDrawer){
                mobileDrawer.classList.remove('active');
            }
        });
    }

    // =========================================================================
    // 5. Desktop NavigationMenu Trigger Click Toggle
    // =========================================================================
    const triggers = document.querySelectorAll('.nav-trigger');
    triggers.forEach(function(trigger){
        trigger.addEventListener('click', function(e){
            e.preventDefault();
            e.stopPropagation();
            const parentItem = trigger.closest('.nav-menu-item');
            const isOpen = parentItem.classList.contains('is-open');

            // Close all nav popovers
            document.querySelectorAll('.nav-menu-item').forEach(function(item){
                item.classList.remove('is-open');
            });

            // Toggle current item
            if(!isOpen){
                parentItem.classList.add('is-open');
            }
        });
    });

    // Close any open popovers when clicking outside
    document.addEventListener('click', function(e){
        if(!e.target.closest('.nav-menu-item')){
            document.querySelectorAll('.nav-menu-item').forEach(function(item){
                item.classList.remove('is-open');
            });
        }
    });

    // Close on Escape key
    document.addEventListener('keydown', function(e){
        if(e.key === 'Escape'){
            closePrayerModal();
            if(mobileDrawer) mobileDrawer.classList.remove('active');
            document.querySelectorAll('.nav-menu-item').forEach(function(item){
                item.classList.remove('is-open');
            });
        }
    });

    // =========================================================================
    // 6. Accessible Division Poster Tabs (Sekum & Bendum)
    // =========================================================================
    document.querySelectorAll('[data-cover-carousel]').forEach(function(carousel) {
        const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
        const status = carousel.querySelector('[data-slide-status]');
        if (slides.length < 2 || !status) return;

        let currentIndex = 0;
        const controls = Array.from(carousel.querySelectorAll('[data-slide-change]'));
        controls.forEach(function(button) {
            button.addEventListener('click', function() {
                const direction = Number(button.getAttribute('data-slide-change'));
                currentIndex = (currentIndex + direction + slides.length) % slides.length;
                slides.forEach(function(slide, index) {
                    slide.hidden = index !== currentIndex;
                });
                status.textContent = (currentIndex + 1) + ' dari ' + slides.length;
            });
        });
    });

    document.querySelectorAll('[data-dept-tabs]').forEach(function(container) {
        const tabs = Array.from(container.querySelectorAll('[role="tab"]'));
        const panels = Array.from(container.querySelectorAll('[role="tabpanel"]'));
        if (!tabs.length || !panels.length) return;

        function activateTab(targetTab, moveFocus) {
            tabs.forEach(function(tab) {
                const isSelected = tab === targetTab;
                tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                tab.setAttribute('tabindex', isSelected ? '0' : '-1');
            });

            panels.forEach(function(panel) {
                const isMatch = panel.getAttribute('aria-labelledby') === targetTab.id;
                if (isMatch) {
                    panel.removeAttribute('hidden');
                    panel.setAttribute('tabindex', '0');
                } else {
                    panel.hidden = 'until-found';
                    panel.removeAttribute('tabindex');
                }
            });

            targetTab.scrollIntoView({ block: 'nearest', inline: 'nearest' });
            if (moveFocus) {
                targetTab.focus();
            }
        }

        tabs.forEach(function(tab, index) {
            tab.addEventListener('click', function() {
                activateTab(tab, false);
            });

            tab.addEventListener('keydown', function(e) {
                let nextIndex = null;
                if (e.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
                else if (e.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
                else if (e.key === 'Home') nextIndex = 0;
                else if (e.key === 'End') nextIndex = tabs.length - 1;

                if (nextIndex !== null) {
                    e.preventDefault();
                    activateTab(tabs[nextIndex], true);
                }
            });
        });

        container.addEventListener('beforematch', function(e) {
            const matchedPanel = e.target.closest('[role="tabpanel"]');
            if (!matchedPanel) return;
            const labelId = matchedPanel.getAttribute('aria-labelledby');
            const matchingTab = tabs.find(function(tab) { return tab.id === labelId; });
            if (matchingTab) {
                activateTab(matchingTab, false);
            }
        });
    });
});
