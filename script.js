// script.js - JavaScript untuk EDU-Health

document.addEventListener('DOMContentLoaded', function() {
    // Terminologi UI: ganti "Tema" menjadi "Subtema" (tanpa mengubah path file seperti audio/image)
    (function replaceTemaWithSubtema() {
        const from = /\bTema\b/g;
        const to = 'Subtema';

        // Update judul tab/browser
        if (typeof document.title === 'string' && document.title.includes('Tema')) {
            document.title = document.title.replace(from, to);
        }

        // Update atribut yang biasanya tampil ke user (tooltip, aksesibilitas, dsb)
        const safeAttrs = ['title', 'alt', 'aria-label', 'placeholder'];
        const allEls = document.querySelectorAll('*');
        for (let i = 0; i < allEls.length; i++) {
            const el = allEls[i];
            for (let j = 0; j < safeAttrs.length; j++) {
                const attr = safeAttrs[j];
                const val = el.getAttribute(attr);
                if (!val || !val.includes('Tema')) continue;
                const next = val.replace(from, to);
                if (next !== val) el.setAttribute(attr, next);
            }
        }

        // Update teks yang muncul di halaman (tanpa menyentuh atribut seperti src/href)
        const nf = window.NodeFilter;
        const SHOW_TEXT = nf ? nf.SHOW_TEXT : 4;
        const FILTER_ACCEPT = nf ? nf.FILTER_ACCEPT : 1;
        const FILTER_REJECT = nf ? nf.FILTER_REJECT : 2;

        if (!document.body || !document.createTreeWalker) return;

        const walker = document.createTreeWalker(
            document.body,
            SHOW_TEXT,
            {
                acceptNode(node) {
                    if (!node || !node.nodeValue || !node.nodeValue.includes('Tema')) return FILTER_REJECT;
                    const parent = node.parentNode;
                    const tag = parent && parent.tagName ? parent.tagName : '';
                    if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'NOSCRIPT') return FILTER_REJECT;
                    return FILTER_ACCEPT;
                }
            }
        );

        let current;
        while ((current = walker.nextNode())) {
            current.nodeValue = current.nodeValue.replace(from, to);
        }
    })();

    // ========== MUSIK LATAR ==========
    const bgMusic = document.getElementById('bgMusic');
    const playMusicBtn = document.getElementById('playMusicBtn');
    const pauseMusicBtn = document.getElementById('pauseMusicBtn');

    // Fungsi untuk memulai musik
    function startMusic() {
        if (bgMusic) {
            // Reset current time jika diperlukan
            bgMusic.currentTime = parseFloat(sessionStorage.getItem('musicTime') || '0');
            
            bgMusic.play().then(function() {
                sessionStorage.setItem('musicPlaying', 'true');
                updateMusicButtonsUI();
            }).catch(function(err) {
                console.log('Auto-play musik gagal: ', err);
            });
        }
    }

    // Fungsi untuk menghentikan musik
    function stopMusic() {
        if (bgMusic) {
            bgMusic.pause();
            sessionStorage.setItem('musicPlaying', 'false');
            updateMusicButtonsUI();
        }
    }

    // Fungsi untuk update tampilan tombol sesuai status musik
    function updateMusicButtonsUI() {
        if (bgMusic && bgMusic.paused) {
            if (playMusicBtn) playMusicBtn.style.display = 'flex';
            if (pauseMusicBtn) pauseMusicBtn.style.display = 'none';
        } else {
            if (playMusicBtn) playMusicBtn.style.display = 'none';
            if (pauseMusicBtn) pauseMusicBtn.style.display = 'flex';
        }
    }

    // Cek apakah ini refresh atau navigasi baru
    const navigationTiming = window.performance.getEntriesByType('navigation')[0];
    const isPageRefresh = navigationTiming && (navigationTiming.type === 'reload' || navigationTiming.type === 'back_forward');
    
    // Cek status musik dari sessionStorage
    const isMusicPlaying = sessionStorage.getItem('musicPlaying') === 'true';
    const savedMusicTime = sessionStorage.getItem('musicTime');
    
    // Jika ini adalah refresh/reload halaman, reset musik ke awal
    if (isPageRefresh || navigationTiming.type === 'reload') {
        sessionStorage.removeItem('musicTime');
        sessionStorage.removeItem('musicPlaying');
    }
    
    // Setup audio element
    if (bgMusic) {
        // Tunggu sampai audio siap untuk diputar
        const setupAudio = function() {
            // Set volume ke default
            bgMusic.volume = 1.0;
            
            // Jika ada saved time dan musik seharusnya playing, restore
            if (!isPageRefresh && savedMusicTime && !isNaN(savedMusicTime)) {
                try {
                    bgMusic.currentTime = parseFloat(savedMusicTime);
                } catch(e) {
                    console.log('Tidak bisa set currentTime: ', e);
                }
            } else {
                // Reset ke awal jika refresh
                bgMusic.currentTime = 0;
            }
            
            // Jika musik sebelumnya playing, mainkan kembali
            if (isMusicPlaying && !isPageRefresh) {
                bgMusic.play().catch(function(err) {
                    console.log('Auto-play musik gagal: ', err);
                });
            }
        };

        // Cek apakah audio sudah siap
        if (bgMusic.readyState >= 2) {
            setupAudio();
        } else {
            // Tunggu sampai audio siap
            bgMusic.addEventListener('canplay', setupAudio, { once: true });
            bgMusic.addEventListener('loadedmetadata', setupAudio, { once: true });
        }
        
        // Simpan posisi musik secara real-time
        bgMusic.addEventListener('timeupdate', function() {
            if (!bgMusic.paused && bgMusic.currentTime) {
                sessionStorage.setItem('musicTime', bgMusic.currentTime.toString());
            }
        });

        // Simpan status sebelum navigasi
        window.addEventListener('beforeunload', function() {
            if (!bgMusic.paused) {
                sessionStorage.setItem('musicTime', bgMusic.currentTime.toString());
                sessionStorage.setItem('musicPlaying', 'true');
            }
        });
        
        // Simpan status saat klik link atau tombol
        document.addEventListener('click', function(e) {
            const target = e.target;
            // Cek jika ini adalah link atau button yang bukan music button
            if ((target.tagName === 'A' || target.tagName === 'BUTTON') && 
                !target.classList.contains('music-btn')) {
                
                if (!bgMusic.paused && bgMusic.currentTime) {
                    sessionStorage.setItem('musicTime', bgMusic.currentTime.toString());
                    sessionStorage.setItem('musicPlaying', 'true');
                }
            }
        });
    }

    // Update UI saat halaman dimulai
    setTimeout(function() {
        updateMusicButtonsUI();
    }, 200);

    // Control musik: Play
    if (playMusicBtn) {
        playMusicBtn.addEventListener('click', function(e) {
            e.preventDefault();
            startMusic();
        });
    }

    // Control musik: Pause
    if (pauseMusicBtn) {
        pauseMusicBtn.addEventListener('click', function(e) {
            e.preventDefault();
            stopMusic();
        });
    }

    // Event handler untuk link/tombol Cerita Belajarku
    const ceritaBtn = document.getElementById('cerita');
    if (ceritaBtn) {
        ceritaBtn.addEventListener('click', function(e) {
            // Jika ada musik, simpan status dan biarkan navigasi berlangsung
            if (bgMusic && !bgMusic.paused) {
                sessionStorage.setItem('musicTime', bgMusic.currentTime.toString());
                sessionStorage.setItem('musicPlaying', 'true');
            }
            // Tidak mencegah default: href akan menangani navigasi
        });
    }

    /* Full-screen health icon rain */
    (function initHealthRain() {
        const container = document.getElementById('health-rain');
        if (!container) return;

        const iconClasses = [
            'fa-heartbeat', 'fa-apple-alt', 'fa-user-md', 'fa-shield-alt', 'fa-hospital'
        ];
        // semi-transparent palette (alpha ~0.40) to keep icons subtle
        const colors = [
            'rgba(255,107,107,0.40)',
            'rgba(76,194,122,0.38)',
            'rgba(106,160,255,0.36)',
            'rgba(241,196,15,0.34)',
            'rgba(155,125,255,0.36)'
        ];

        let currentDrops = [];

        function createDrops() {
            // remove existing
            container.innerHTML = '';
            currentDrops = [];

            // number of drops based on viewport width (keeps performance reasonable).
            // On narrow screens use a smaller divisor so drops remain visible and
            // not too tiny; also reduce minimum count to save CPU on very small devices.
            const vw = window.innerWidth || document.documentElement.clientWidth;
            const isNarrow = vw <= 420;
            const count = Math.max(isNarrow ? 10 : 18, Math.min(80, Math.floor(vw / (isNarrow ? 14 : 24))));

            for (let i = 0; i < count; i++) {
                const drop = document.createElement('div');
                drop.className = 'health-drop';

                const icon = document.createElement('i');
                icon.className = `fas ${iconClasses[Math.floor(Math.random() * iconClasses.length)]}`;
                icon.classList.add('icon');

                // randomize parameters (smaller sizes & subtler opacity)
                const left = Math.random() * 100; // percent
                // increase minimum size on narrow screens so icons remain visible
                const size = (isNarrow ? 12 : 10) + Math.random() * (isNarrow ? 20 : 18); // px
                const fallDuration = 6 + Math.random() * 10; // seconds
                const swayDuration = 2 + Math.random() * 3; // seconds
                const delay = -Math.random() * fallDuration; // negative so drops start at different positions
                // make drops more visible on narrow screens (slightly higher opacity)
                const opacity = (isNarrow ? 0.35 : 0.2) + Math.random() * (isNarrow ? 0.45 : 0.45);

                drop.style.left = left + '%';
                drop.style.top = (-10 - Math.random() * 20) + 'vh';
                drop.style.setProperty('--dur', fallDuration + 's');
                drop.style.setProperty('--sway', swayDuration + 's');
                drop.style.setProperty('--size', size + 'px');
                drop.style.animationDuration = fallDuration + 's';
                drop.style.animationDelay = delay + 's';
                drop.style.opacity = opacity;

                // use semi-transparent colors so icons are less obtrusive
                icon.style.color = colors[Math.floor(Math.random() * colors.length)];
                icon.style.fontSize = size + 'px';
                icon.style.animationDuration = swayDuration + 's';
                // make icons fully slightly more opaque on mobile so they're visible
                icon.style.opacity = isNarrow ? 1 : 0.95;

                drop.appendChild(icon);
                container.appendChild(drop);
                currentDrops.push(drop);
            }
        }

        // initial create
        createDrops();

        // recreate on resize (debounced)
        let rt; window.addEventListener('resize', () => {
            clearTimeout(rt); rt = setTimeout(createDrops, 260);
        });
    })();
});
