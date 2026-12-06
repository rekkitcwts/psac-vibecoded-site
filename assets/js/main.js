/* Proteger Security Agency Corporation — mobile nav toggle (vanilla JS) */

(function () {
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.querySelector('.primary-nav');

    if (!toggle || !nav) {
        return;
    }

    toggle.addEventListener('click', function () {
        var expanded = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!expanded));
        nav.classList.toggle('nav-open');
    });

    // Close menu when a nav link is clicked
    var links = nav.querySelectorAll('a');
    for (var i = 0; i < links.length; i++) {
        links[i].addEventListener('click', function () {
            toggle.setAttribute('aria-expanded', 'false');
            nav.classList.remove('nav-open');
        });
    }
})();