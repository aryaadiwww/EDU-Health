// voice-autoplay.js
// Attempts to autoplay voice audio; if blocked, shows a small unobtrusive UI and
// listens for the first user interaction (click) or the music play button to start playback.

document.addEventListener('DOMContentLoaded', function() {
    var a = document.getElementById('voiceAudio') || document.getElementById('narasiVoice');
    if (!a) return;

    function attachFallback() {
        // create hint button only if not already present
        if (document.getElementById('voice-unlock-btn')) return;
        var hint = document.createElement('div');
        hint.id = 'voice-unlock';
        hint.innerHTML = '<button id="voice-unlock-btn" class="btn">Putar Narasi</button>';
        // minimal inline style so it's visible and unobtrusive
        hint.style.position = 'fixed';
        hint.style.left = '50%';
        hint.style.transform = 'translateX(-50%)';
        hint.style.bottom = '22px';
        hint.style.zIndex = 1200;
        hint.style.background = 'transparent';

        document.body.appendChild(hint);

        function start() {
            a.play().catch(function(){});
            if (hint && hint.parentNode) hint.parentNode.removeChild(hint);
            document.removeEventListener('click', start);
        }

        // start on any click (first user gesture) or on the button click
        document.addEventListener('click', start, { once: true });
        var btn = document.getElementById('voice-unlock-btn');
        if (btn) btn.addEventListener('click', function(e){ e.stopPropagation(); start(); });

        // also listen to the global music play button to unlock voice if user presses it
        var playMusicBtn = document.getElementById('playMusicBtn');
        if (playMusicBtn) {
            playMusicBtn.addEventListener('click', function(){
                a.play().catch(function(){});
                if (hint && hint.parentNode) hint.parentNode.removeChild(hint);
            });
        }
    }

    // Try to play immediately; if it fails, attach fallback
    var p = a.play();
    if (p && typeof p.then === 'function') {
        p.then(function(){
            // played
        }).catch(function(){
            attachFallback();
        });
    }
});
