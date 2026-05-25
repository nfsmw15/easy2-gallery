/**
 * Gallery Lightbox — vanilla JS, BS3/BS4/BS5 compatible
 * Copyright (C) 2026 Andreas P. <https://nfsmw15.de>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
document.addEventListener('DOMContentLoaded', function () {
    var imgs = [], cur = 0;
    var lightbox  = document.getElementById('gal-lightbox');
    var lbImg     = document.getElementById('gal-lb-img');
    var lbTitle   = document.getElementById('gal-lb-title');
    var lbCounter = document.getElementById('gal-lb-counter');
    var lbPrev    = document.getElementById('gal-lb-prev');
    var lbNext    = document.getElementById('gal-lb-next');
    if (!lightbox) return;

    document.querySelectorAll('a[rel^="lightbox"]').forEach(function (a) {
        imgs.push({ src: a.getAttribute('href'), title: a.getAttribute('title') || '' });
    });

    function show(i) {
        cur = i;
        lbImg.src = imgs[i].src;
        lbTitle.textContent = imgs[i].title;
        lbCounter.textContent = (i + 1) + ' / ' + imgs.length;
        lbPrev.disabled = i === 0;
        lbNext.disabled = i === imgs.length - 1;
    }

    function modalShow() {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(lightbox).show();
        } else if (typeof $ !== 'undefined') {
            $(lightbox).modal('show');
        }
    }

    function modalHide() {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var m = bootstrap.Modal.getInstance(lightbox);
            if (m) m.hide();
        } else if (typeof $ !== 'undefined') {
            $(lightbox).modal('hide');
        }
    }

    function modalIsOpen() {
        return lightbox.classList.contains('show') || lightbox.classList.contains('in');
    }

    document.querySelectorAll('a[rel^="lightbox"]:not(.hidden)').forEach(function (a) {
        a.addEventListener('click', function (e) {
            e.preventDefault();
            var src = a.getAttribute('href');
            var idx = imgs.findIndex(function (x) { return x.src === src; });
            show(idx < 0 ? 0 : idx);
            modalShow();
        });
    });

    var lbClose = document.getElementById('gal-lb-close');
    if (lbClose) lbClose.addEventListener('click', function () { modalHide(); });

    lbPrev.addEventListener('click', function () { if (cur > 0) show(cur - 1); });
    lbNext.addEventListener('click', function () { if (cur < imgs.length - 1) show(cur + 1); });

    document.addEventListener('keydown', function (e) {
        if (!modalIsOpen()) return;
        if (e.key === 'ArrowLeft')  lbPrev.click();
        if (e.key === 'ArrowRight') lbNext.click();
        if (e.key === 'Escape')     modalHide();
    });
});
