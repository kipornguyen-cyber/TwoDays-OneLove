/* =========================================================================
   Undangan — interaksi (cover, countdown, reveal, galeri, share)
   Vanilla JS, gak butuh build step.
   ========================================================================= */

(function () {
    'use strict';

    const CFG = window.INVITATION || {};

    /* ------------------------------------------------------ util timezone */
    function offsetAt(timestamp, timeZone) {
        const parts = new Intl.DateTimeFormat('en-US', {
            timeZone: timeZone,
            hour12: false,
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
        }).formatToParts(new Date(timestamp)).reduce((acc, p) => {
            acc[p.type] = p.value;
            return acc;
        }, {});

        const asUtc = Date.UTC(
            Number(parts.year),
            Number(parts.month) - 1,
            Number(parts.day),
            parts.hour === '24' ? 0 : Number(parts.hour),
            Number(parts.minute),
            Number(parts.second)
        );

        return asUtc - timestamp;
    }

    /** "2026-12-24 19:00:00" + "Asia/Jakarta"  ->  epoch (ms) */
    function toEpoch(dateTime, timeZone) {
        const [datePart, timePart = '00:00:00'] = String(dateTime).trim().split(/\s+/);
        const [y, m, d] = datePart.split('-').map(Number);
        const [hh = 0, mm = 0, ss = 0] = timePart.split(':').map(Number);

        let guess = Date.UTC(y, m - 1, d, hh, mm, ss);
        guess -= offsetAt(guess, timeZone);
        guess -= offsetAt(guess, timeZone); // 2x biar aman saat DST

        return guess;
    }

    function pad(n) {
        return String(Math.max(0, n)).padStart(2, '0');
    }

    /* --------------------------------------------------------- countdown  */
    function initCountdowns() {
        const nodes = document.querySelectorAll('[data-countdown]');
        if (!nodes.length) return;

        const targets = Array.from(nodes).map((el) => ({
            el: el,
            end: toEpoch(el.dataset.countdown, el.dataset.timezone || CFG.timezone || 'Asia/Jakarta'),
            done: el.parentElement.querySelector('[data-done]'),
            units: {
                days: el.querySelector('[data-unit="days"]'),
                hours: el.querySelector('[data-unit="hours"]'),
                minutes: el.querySelector('[data-unit="minutes"]'),
                seconds: el.querySelector('[data-unit="seconds"]'),
            },
        }));

        function render() {
            const now = Date.now();

            targets.forEach((t) => {
                let diff = t.end - now;

                if (diff <= 0) {
                    diff = 0;
                    if (t.done) t.done.hidden = false;
                }

                const days = Math.floor(diff / 86400000);
                const hours = Math.floor(diff / 3600000) % 24;
                const minutes = Math.floor(diff / 60000) % 60;
                const seconds = Math.floor(diff / 1000) % 60;

                if (t.units.days) t.units.days.textContent = pad(days);
                if (t.units.hours) t.units.hours.textContent = pad(hours);
                if (t.units.minutes) t.units.minutes.textContent = pad(minutes);
                if (t.units.seconds) t.units.seconds.textContent = pad(seconds);
            });
        }

        render();
        setInterval(render, 1000);
    }

    /* ------------------------------------------------------------- cover  */
    function initCover() {
        const cover = document.getElementById('cover');
        const trigger = document.getElementById('openInvitation');
        if (!cover || !trigger) return;

        trigger.addEventListener('click', () => {
            cover.classList.add('is-open');
            document.body.classList.remove('is-locked');

            setTimeout(() => {
                cover.setAttribute('hidden', '');
                const hero = document.getElementById('hero');
                if (hero) hero.scrollIntoView({ behavior: 'instant', block: 'start' });
            }, 1100);
        });
    }

    /* ----------------------------------------------------------- reveal   */
    function initReveal() {
        const items = document.querySelectorAll('.reveal');
        if (!items.length) return;

        if (!('IntersectionObserver' in window)) {
            items.forEach((el) => el.classList.add('is-visible'));
            return;
        }

        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.14, rootMargin: '0px 0px -40px 0px' });

        items.forEach((el) => io.observe(el));
    }

    /* ---------------------------------------------------------- lightbox   */
    function initLightbox() {
        const box = document.getElementById('lightbox');
        if (!box) return;

        const img = box.querySelector('img');
        const close = () => { box.hidden = true; document.body.style.overflow = ''; };

        document.querySelectorAll('[data-zoom]').forEach((item) => {
            item.addEventListener('click', () => {
                const source = item.querySelector('img');
                if (!source) return;
                img.src = source.dataset.full || source.src;
                img.alt = source.alt || '';
                box.hidden = false;
                document.body.style.overflow = 'hidden';
            });
        });

        box.addEventListener('click', (e) => { if (e.target !== img) close(); });
        box.querySelector('.lightbox__close').addEventListener('click', close);
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !box.hidden) close(); });
    }

    /* ------------------------------------------------------------ share    */
    function initShare() {
        const url = window.location.href.split('#')[0];
        const message = ((CFG.share && CFG.share.message) || 'Undangan: ') + url;

        const wa = document.getElementById('shareBtn');
        if (wa) {
            wa.addEventListener('click', () => {
                window.open('https://wa.me/?text=' + encodeURIComponent(message), '_blank');
            });
        }

        const copy = document.getElementById('copyBtn');
        const note = document.getElementById('ctaNote');
        if (copy) {
            copy.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(url);
                    if (note) {
                        note.hidden = false;
                        setTimeout(() => { note.hidden = true; }, 2600);
                    }
                } catch (err) {
                    window.prompt('Salin link ini:', url);
                }
            });
        }
    }

    /* ------------------------------------------------------------ music   */
    function initMusic() {
        const audio = document.getElementById('bgm');
        const button = document.getElementById('musicBtn');
        if (!audio || !button) return;

        const volume = (CFG.music && typeof CFG.music.volume === 'number') ? CFG.music.volume : 0.55;
        let frame = null;

        const sync = () => button.classList.toggle('is-playing', !audio.paused && !audio.ended);

        const fadeTo = (target) => {
            cancelAnimationFrame(frame);
            const from = audio.volume;
            const started = performance.now();
            const duration = 1600;

            const step = (now) => {
                const progress = Math.min(1, (now - started) / duration);
                audio.volume = from + (target - from) * progress;
                if (progress < 1) frame = requestAnimationFrame(step);
            };

            frame = requestAnimationFrame(step);
        };

        const play = () => {
            audio.volume = 0;
            const attempt = audio.play();
            if (attempt && typeof attempt.then === 'function') {
                attempt.then(() => fadeTo(volume)).catch(sync);
            } else {
                fadeTo(volume);
            }
        };

        audio.addEventListener('play', sync);
        audio.addEventListener('pause', sync);
        audio.addEventListener('ended', sync);

        button.addEventListener('click', () => {
            if (audio.paused) play();
            else audio.pause();
        });

        const opener = document.getElementById('openInvitation');
        if (opener) {
            opener.addEventListener('click', () => { if (audio.paused) play(); });
        }

        sync();
    }

    document.addEventListener('DOMContentLoaded', () => {
        initCover();
        initMusic();
        initCountdowns();
        initReveal();
        initLightbox();
        initShare();
    });
})();
