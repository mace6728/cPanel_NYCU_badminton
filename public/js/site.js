// The site's only script. No libraries.
(function () {
    'use strict';

    // ---- The school's proxy randomly fails about 1 request in 50 (error 421): ask again. ----
    var retry = function (el) {
        var attribute = el.tagName === 'LINK' ? 'href' : 'src';
        if (!el[attribute]) return;
        var url = new URL(el[attribute]);
        var tries = Number(url.searchParams.get('try'));
        if (url.origin !== location.origin || tries >= 4) return;
        url.searchParams.set('try', tries + 1);
        el[attribute] = url.href;
    };
    document.addEventListener('error', function (e) {
        if (e.target.matches && e.target.matches('img, link[rel=stylesheet]')) retry(e.target);
    }, true);
    // Those that failed before this script ran.
    document.querySelectorAll('img').forEach(function (img) {
        if (img.complete && !img.naturalWidth) retry(img);
    });
    document.querySelectorAll('link[rel=stylesheet]').forEach(function (link) {
        if (!link.sheet) retry(link);
    });

    // ---- Menu: phone toggle, dropdowns, hide-on-scroll ----
    var navbar = document.getElementById('navbar');
    var toggle = navbar.querySelector('.nav-toggle');
    var groups = navbar.querySelectorAll('.has-menu');

    toggle.addEventListener('click', function () {
        var open = navbar.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', open);
    });

    groups.forEach(function (group) {
        var button = group.querySelector('button');
        button.addEventListener('click', function (e) {
            e.stopPropagation();
            var open = !group.classList.contains('is-open');
            groups.forEach(function (g) {
                g.classList.remove('is-open');
                g.querySelector('button').setAttribute('aria-expanded', 'false');
            });
            group.classList.toggle('is-open', open);
            button.setAttribute('aria-expanded', open);
        });
    });
    var closeMenus = function () {
        groups.forEach(function (g) {
            g.classList.remove('is-open');
            g.querySelector('button').setAttribute('aria-expanded', 'false');
        });
    };
    document.addEventListener('click', closeMenus);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMenus(); });

    // Wide screens: hide the bar while scrolling down, show it as a light bar when scrolling up.
    var lastTop = 0;
    window.addEventListener('scroll', function () {
        if (window.innerWidth <= 1000) return;
        closeMenus();
        var top = window.scrollY;
        if (top < lastTop) {
            if (top > 0 && navbar.classList.contains('is-fixed')) {
                navbar.classList.add('is-visible');
            } else {
                navbar.classList.remove('is-visible', 'is-fixed');
            }
        } else if (top > navbar.offsetHeight) {
            navbar.classList.remove('is-visible');
            navbar.classList.add('is-fixed');
        }
        lastTop = top;
    }, { passive: true });

    // ---- Tabs: .tabs > .tab-list > button[data-tab]; panels by id ----
    document.querySelectorAll('.tabs').forEach(function (tabs) {
        var buttons = tabs.querySelectorAll('.tab-list button');
        var show = function (id) {
            buttons.forEach(function (b) {
                var on = b.dataset.tab === id;
                b.setAttribute('aria-selected', on);
                document.getElementById(b.dataset.tab).hidden = !on;
            });
        };
        buttons.forEach(function (b) {
            b.addEventListener('click', function () { show(b.dataset.tab); });
        });
        show(buttons[0].dataset.tab);
    });

    // ---- Lightbox for .photos links (album pages) ----
    var photos = Array.prototype.slice.call(document.querySelectorAll('.photos a'));
    if (photos.length) {
        var box = document.createElement('div');
        box.className = 'lightbox';
        box.hidden = true;
        box.innerHTML = '<img alt=""><button class="prev" aria-label="上一張">‹</button>'
            + '<button class="next" aria-label="下一張">›</button><button class="close" aria-label="關閉">×</button>';
        document.body.appendChild(box);
        var img = box.querySelector('img');
        var current = 0;

        var open = function (i) {
            current = (i + photos.length) % photos.length;
            img.src = photos[current].href;
            box.hidden = false;
        };
        var close = function () { box.hidden = true; img.removeAttribute('src'); };

        photos.forEach(function (a, i) {
            a.addEventListener('click', function (e) { e.preventDefault(); open(i); });
        });
        box.querySelector('.prev').addEventListener('click', function (e) { e.stopPropagation(); open(current - 1); });
        box.querySelector('.next').addEventListener('click', function (e) { e.stopPropagation(); open(current + 1); });
        box.querySelector('.close').addEventListener('click', close);
        box.addEventListener('click', function (e) { if (e.target === box) close(); });
        document.addEventListener('keydown', function (e) {
            if (box.hidden) return;
            if (e.key === 'Escape') close();
            if (e.key === 'ArrowLeft') open(current - 1);
            if (e.key === 'ArrowRight') open(current + 1);
        });
    }
})();
