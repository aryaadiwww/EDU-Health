document.addEventListener('DOMContentLoaded', function () {
    // Cleanup: remove legacy edu_* keys from localStorage (if any)
    try {
        Object.keys(localStorage).forEach(k => {
            if (/^edu_(laki|perempuan)_/.test(k)) {
                localStorage.removeItem(k);
            }
        });
    } catch (e) {
        // ignore (e.g., localStorage not available)
    }

    // Prevent legacy page scripts from writing edu_* keys to localStorage by no-op-ing setItem for those keys.
    (function(){
        try {
            const _origSetItem = Storage.prototype.setItem;
            Storage.prototype.setItem = function(key, value) {
                try {
                    if (typeof key === 'string' && /^edu_(laki|perempuan)_/.test(key)) {
                        // ignore writes to legacy edu_ keys (they are migrated to CSV via save_answers.php)
                        return;
                    }
                } catch (err) {
                    // fall through to original
                }
                return _origSetItem.apply(this, arguments);
            };
        } catch (err) {
            // Storage not available or prototype locked — ignore
        }
    })();
    // find forms with id quizForm and attach handler
    const form = document.getElementById('quizForm');
    if (!form) return;

    // create (but don't attach) a function to show a global loading overlay
    function createLoadingOverlay() {
        const overlay = document.createElement('div');
        overlay.className = 'loading-overlay';
        overlay.id = 'globalLoadingOverlay';

        const card = document.createElement('div');
        card.className = 'loading-card';

        const spinner = document.createElement('div');
        spinner.className = 'loading-spinner';

        const txtWrap = document.createElement('div');
        const msg = document.createElement('div');
        msg.className = 'loading-msg';
        msg.textContent = 'Menyimpan jawaban...';
        const sub = document.createElement('div');
        sub.className = 'loading-submsg';
        sub.textContent = 'Mohon tunggu — pembahasan akan muncul setelah ini.';

        txtWrap.appendChild(msg);
        txtWrap.appendChild(sub);
        card.appendChild(spinner);
        card.appendChild(txtWrap);
        overlay.appendChild(card);

        return overlay;
    }

    function showLoadingOverlay() {
        if (document.getElementById('globalLoadingOverlay')) return;
        const ov = createLoadingOverlay();
        document.body.appendChild(ov);
        // assistive attribute
        ov.setAttribute('aria-busy', 'true');
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';
        }

        // determine whether to show the global overlay: only for tema1 kartu 1A-1D
        const path = window.location.pathname.split('/').filter(Boolean);
        let page = path[path.length-1] || '';
        let tema = '';
        if (path.length >= 2) tema = path[path.length-2];
        const showOverlay = (tema === 'tema1' || tema === 'tema1/') && /^1[ABCD]\.php$/i.test(page);
        if (showOverlay) {
            try { showLoadingOverlay(); } catch (err) { /* ignore overlay failures */ }
        }

        // collect all inputs/textareas/selects inside the form
        const elements = form.querySelectorAll('input, textarea, select');
        const answers = {};
        elements.forEach(el => {
            if (!el.name) return;
            if (el.type === 'checkbox') {
                answers[el.name] = el.checked;
            } else if (el.type === 'radio') {
                if (el.checked) answers[el.name] = el.value;
            } else {
                answers[el.name] = el.value;
            }
        });

        // (page and tema were parsed above and reused here)
        const payload = {
            user_id: getCookie('edu_user_id') || '',
            name: getCookie('edu_user_name') || '',
            kelas: getCookie('edu_user_kelas') || '',
            gender: getCookie('edu_user_gender') || '',
            tema: tema,
            page: page,
            answers: answers,
            timestamp: Date.now()
        };

        fetch('/includes/save_answers.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        }).then(r => r.json()).then(resp => {
            // proceed to next page even if saving fails (to keep UX smooth)
            const next = form.dataset.next || '../';
            window.location.href = next;
        }).catch(err => {
            console.warn('Save failed', err);
            const next = form.dataset.next || '../';
            window.location.href = next;
        });
    });

    function getCookie(name) {
        const v = document.cookie.match('(^|;)\\s*' + name + '\\s*=\\s*([^;]+)');
        return v ? decodeURIComponent(v.pop()) : '';
    }
});
