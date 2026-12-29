{{-- Site-wide motion: fade-in on scroll and smooth wheel scrolling (desktop). Both switch off for reduced motion. --}}
<style>
    .nx-rv { opacity: 0; transform: translateY(26px);
             transition: opacity .8s cubic-bezier(.2,.7,.2,1), transform .8s cubic-bezier(.2,.7,.2,1) !important;
             transition-delay: var(--nx-d, 0ms) !important; }
    .nx-rv.nx-in { opacity: 1; transform: none; }
</style>
<script>
(function () {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    /* ── Fade-in on scroll ── */
    if ('IntersectionObserver' in window) {
        var main = document.getElementById('main');
        var targets = [];
        if (main) {
            var heroSkipped = false;
            Array.prototype.forEach.call(main.children, function (section) {
                if (section.tagName !== 'SECTION' || section.classList.contains('nx-tech') || section.hasAttribute('data-no-reveal')) return;
                if (!heroSkipped) { heroSkipped = true; return; } // the page's opening hero never fades
                var box = section.querySelector(':scope > .container-site') || section;
                Array.prototype.forEach.call(box.children, function (el) {
                    if (/\bgrid\b/.test(el.className) || el.classList.contains('nx-sc-grid')) {
                        Array.prototype.forEach.call(el.children, function (child, k) { targets.push([child, Math.min(k, 5) * 90]); });
                    } else {
                        targets.push([el, 0]);
                    }
                });
            });
        }
        var fold = window.innerHeight;
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) return;
                var el = e.target;
                io.unobserve(el);
                el.classList.add('nx-in');
                // Hand the element back to its own hover/transition styles once it has arrived.
                setTimeout(function () { el.classList.remove('nx-rv', 'nx-in'); el.style.removeProperty('--nx-d'); }, 900 + (parseInt(el.style.getPropertyValue('--nx-d'), 10) || 0));
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
        targets.forEach(function (t) {
            var el = t[0];
            if (el.getBoundingClientRect().top < fold) return; // already on screen: leave it alone
            if (t[1]) el.style.setProperty('--nx-d', t[1] + 'ms');
            el.classList.add('nx-rv');
            io.observe(el);
        });
    }

    /* ── Smooth wheel scrolling (mouse and trackpad on desktop only) ── */
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
    var root = document.documentElement, target = 0, current = 0, raf = null;
    function maxScroll() { return root.scrollHeight - window.innerHeight; }
    function locked() {
        return getComputedStyle(document.body).overflowY === 'hidden' || getComputedStyle(root).overflowY === 'hidden';
    }
    function scrollsInside(el, dy) {
        while (el && el !== document.body && el !== root) {
            var oy = getComputedStyle(el).overflowY;
            if ((oy === 'auto' || oy === 'scroll') && el.scrollHeight > el.clientHeight + 1) {
                if (dy > 0 ? el.scrollTop + el.clientHeight < el.scrollHeight - 1 : el.scrollTop > 0) return true;
            }
            el = el.parentElement;
        }
        return false;
    }
    function step() {
        current += (target - current) * 0.11;
        if (Math.abs(target - current) < 0.5) current = target;
        window.scrollTo({ top: current, behavior: 'instant' });
        raf = current === target ? null : requestAnimationFrame(step);
    }
    window.addEventListener('wheel', function (e) {
        if (e.ctrlKey || e.defaultPrevented || Math.abs(e.deltaX) > Math.abs(e.deltaY)) return;
        if (locked() || scrollsInside(e.target, e.deltaY)) return;
        var dy = e.deltaY * (e.deltaMode === 1 ? 40 : e.deltaMode === 2 ? window.innerHeight : 1);
        e.preventDefault();
        if (!raf) { current = target = window.scrollY; }
        target = Math.max(0, Math.min(maxScroll(), target + dy));
        if (!raf) raf = requestAnimationFrame(step);
    }, { passive: false });
    // Keyboard, scrollbar or link jumps take over from any glide in progress.
    ['keydown', 'mousedown'].forEach(function (ev) {
        window.addEventListener(ev, function () { if (raf) { cancelAnimationFrame(raf); raf = null; } }, { passive: true });
    });
})();
</script>
