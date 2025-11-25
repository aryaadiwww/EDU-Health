// script.js - JavaScript untuk EDU-Health

document.addEventListener('DOMContentLoaded', function() {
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

            // number of drops based on viewport width (keeps performance reasonable)
            const count = Math.max(18, Math.min(80, Math.floor(window.innerWidth / 24)));

            for (let i = 0; i < count; i++) {
                const drop = document.createElement('div');
                drop.className = 'health-drop';

                const icon = document.createElement('i');
                icon.className = `fas ${iconClasses[Math.floor(Math.random() * iconClasses.length)]}`;
                icon.classList.add('icon');

                // randomize parameters (smaller sizes & subtler opacity)
                const left = Math.random() * 100; // percent
                const size = 10 + Math.random() * 18; // px (10-28)
                const fallDuration = 6 + Math.random() * 10; // seconds
                const swayDuration = 2 + Math.random() * 3; // seconds
                const delay = -Math.random() * fallDuration; // negative so drops start at different positions
                // make drops more transparent overall (range 0.2 - 0.65)
                const opacity = 0.2 + Math.random() * 0.45;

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
                // slightly reduce icon opacity too (so color alpha + opacity combine)
                icon.style.opacity = 0.95;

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