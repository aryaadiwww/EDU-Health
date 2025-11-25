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

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';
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

        // infer tema and page from URL if not provided
        const path = window.location.pathname.split('/').filter(Boolean);
        // expect something like /EDU-Health/laki-laki/tema1/1A.php
        let page = path[path.length-1] || '';
        let tema = '';
        if (path.length >= 2) tema = path[path.length-2];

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

        fetch('/EDU-Health/includes/save_answers.php', {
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
