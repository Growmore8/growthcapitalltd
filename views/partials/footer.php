</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col footer-col--brand">
                <a class="brand brand--footer" href="<?= url('/') ?>">
                    <span class="brand__mark"><img src="<?= logo_mark() ?>" alt="GrowCapital logo" width="36" height="36"></span>
                    <span class="brand__name">Grow<strong>Capital</strong></span>
                </a>
                <p class="footer-about">
                    GrowCapital provides access to global financial markets — Forex,
                    Metals, Indices and Cryptocurrencies — with competitive spreads and
                    professional trading platforms.
                </p>
                <?php
                $footOffices = config('contact.offices');
                if (!$footOffices) {
                    $footOffices = [
                        ['city' => 'Hampton', 'address' => '143 Station Road, Hampton, Middlesex, England, TW12 2AL'],
                        ['city' => 'Dubai', 'address' => "International Business Tower, Al A'amal Street, Business Bay, Dubai, UAE"],
                    ];
                }
                ?>
                <ul class="footer-contact">
                    <?php foreach ($footOffices as $fo): ?>
                    <li><i class="fa-solid fa-location-dot"></i> <strong><?= e($fo['city']) ?>:</strong>&nbsp;<?= e($fo['address']) ?></li>
                    <?php endforeach; ?>
                    <li><i class="fa-brands fa-whatsapp"></i> <a href="https://wa.me/<?= e(preg_replace('/\D/', '', (string) config('contact.whatsapp'))) ?>" target="_blank" rel="noopener"><?= e(config('contact.whatsapp')) ?></a></li>
                    <li><i class="fa-brands fa-telegram"></i> <a href="https://t.me/+<?= e(preg_replace('/\D/', '', (string) config('contact.telegram'))) ?>" target="_blank" rel="noopener"><?= e(config('contact.telegram')) ?></a></li>
                    <li><i class="fa-regular fa-envelope"></i> <a href="mailto:<?= e(config('contact.email')) ?>"><?= e(config('contact.email')) ?></a></li>
                </ul>
                <div class="footer-social" aria-label="Social media">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="Telegram"><i class="fa-brands fa-telegram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Company</h4>
                <ul>
                    <li><a href="<?= url('about') ?>">About Us</a></li>
                    <li><a href="<?= url('contact') ?>">Contact</a></li>
                    <li><a href="<?= url('accounts') ?>">Account Types</a></li>
                    <li><a href="<?= url('platforms') ?>">Platforms</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Markets</h4>
                <ul>
                    <li><a href="<?= url('markets') ?>">Forex</a></li>
                    <li><a href="<?= url('markets') ?>">Metals</a></li>
                    <li><a href="<?= url('markets') ?>">Indices</a></li>
                    <li><a href="<?= url('markets') ?>">Cryptocurrencies</a></li>
                    <li><a href="<?= url('mutual-funds') ?>">Mutual Funds</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Account</h4>
                <ul>
                    <li><a href="<?= url(config('links.login', '/login')) ?>" target="_blank" rel="noopener">Client Login</a></li>
                    <li><a href="<?= url(config('links.register', '/register')) ?>" target="_blank" rel="noopener">Open an Account</a></li>
                    <li><a href="<?= url(config('links.platform', '/platform')) ?>" target="_blank" rel="noopener">Platform Login</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-legal">
            <p class="footer-legal__warning">
                <strong>Risk Disclosure:</strong> Trading foreign exchange and CFDs on margin
                carries a high level of risk and may not be suitable for all investors. You
                could sustain a loss of some or all of your invested capital; do not invest
                money you cannot afford to lose.
            </p>
            <div class="footer-legal__bottom">
                <p>
                    &copy; <?= date('Y') ?> <strong><?= e(config('app.name', 'GrowCapital')) ?></strong>.
                    All rights reserved. &nbsp;|&nbsp;
                    License Number: <a class="license-link" href="https://find-and-update.company-information.service.gov.uk/company/<?= e(config('app.license', '09167133')) ?>" target="_blank" rel="noopener"><strong><?= e(config('app.license', '09167133')) ?></strong></a>
                </p>
                <ul class="footer-legal__links">
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms &amp; Conditions</a></li>
                    <li><a href="#">Legal Documents</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<?php /* Calculator widget only on pages that opt in (e.g. Mutual Funds). */ ?>
<?php if (!empty($showCalculator)) { require BASE_PATH . '/views/partials/calculator-widget.php'; } ?>

<?php if (is_christmas()): ?>
<!-- Christmas snowfall (light, non-blocking, off for reduced-motion users) -->
<canvas id="snowfall" aria-hidden="true" style="position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:60"></canvas>
<script>
(function () {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var c = document.getElementById('snowfall'), x = c.getContext('2d'), flakes = [], w, h, dpr, raf;
    function size() {
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        w = window.innerWidth; h = window.innerHeight;
        c.width = w * dpr; c.height = h * dpr; x.setTransform(dpr, 0, 0, dpr, 0, 0);
        var n = Math.min(110, Math.round(w / 14));
        while (flakes.length < n) flakes.push(make(true));
        flakes.length = n;
    }
    function make(anyY) {
        return { x: Math.random() * w, y: anyY ? Math.random() * h : -10, r: 1 + Math.random() * 2.6,
                 s: .35 + Math.random() * 1.1, d: Math.random() * 6.28, o: .45 + Math.random() * .5 };
    }
    function tick() {
        x.clearRect(0, 0, w, h);
        for (var i = 0; i < flakes.length; i++) {
            var f = flakes[i];
            f.y += f.s; f.d += .012; f.x += Math.sin(f.d) * .45;
            if (f.y > h + 8 || f.x < -8 || f.x > w + 8) { flakes[i] = make(false); continue; }
            x.beginPath(); x.arc(f.x, f.y, f.r, 0, 6.2832);
            x.fillStyle = 'rgba(255,255,255,' + f.o + ')'; x.fill();
            x.lineWidth = .6; x.strokeStyle = 'rgba(140,165,200,' + (f.o * .45) + ')'; x.stroke(); // visible on white sections too
        }
        raf = requestAnimationFrame(tick);
    }
    size(); tick();
    window.addEventListener('resize', size);
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) cancelAnimationFrame(raf); else tick();
    });
})();
</script>
<?php endif; ?>

<!-- AOS — Animate On Scroll -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<!-- GSAP + ScrollTrigger (cinematic motion) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="<?= asset_v('js/main.js') ?>" defer></script>
</body>
</html>
