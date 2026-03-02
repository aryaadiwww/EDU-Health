// Legacy shim: some deployments/pages request `/save_answers.js`
// Redirect that by dynamically loading the actual script under `/includes/`.
(function(){
    try {
        var s = document.createElement('script');
        s.src = '/includes/save_answers.js';
        s.defer = true;
        s.async = false;
        document.head.appendChild(s);
    } catch (e) {
        console && console.warn && console.warn('Failed to load /includes/save_answers.js via shim', e);
    }
})();
